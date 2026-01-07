<?php
// admin/config.php - central bootstrap: env config, secure sessions, DB, security headers, CSRF helpers

// Environment
$APP_ENV = getenv('APP_ENV') ?: 'production';

// Error reporting based on environment
if ($APP_ENV === 'production') {
    ini_set('display_errors', '0');
    ini_set('display_startup_errors', '0');
    error_reporting(E_ALL & ~E_NOTICE & ~E_DEPRECATED & ~E_STRICT);
} else {
    ini_set('display_errors', '1');
    ini_set('display_startup_errors', '1');
    error_reporting(E_ALL);
}

// Start secure session as early as possible
if (session_status() === PHP_SESSION_NONE) {
    // Strict and secure session cookie params
    $secure = ($APP_ENV === 'production'); // Secure cookies in production; dev environments may be HTTP
    $httponly = true;
    $samesite = 'Lax';

    // PHP < 7.3 compatibility fallback for SameSite handling if needed
    if (PHP_VERSION_ID >= 70300) {
        session_set_cookie_params([
            'lifetime' => 0,
            'path' => '/',
            'domain' => '',
            'secure' => $secure,
            'httponly' => $httponly,
            'samesite' => $samesite,
        ]);
    } else {
        ini_set('session.cookie_secure', $secure ? '1' : '0');
        ini_set('session.cookie_httponly', $httponly ? '1' : '0');
        ini_set('session.cookie_samesite', $samesite);
    }

    ini_set('session.use_only_cookies', '1');
    ini_set('session.use_strict_mode', '1');

    // Use a custom session name to avoid collisions
    session_name('EESESSID');
    session_start();
}

// Security headers for admin endpoints (kept tight; index.html is not affected)
if (!headers_sent()) {
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: DENY');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('Permissions-Policy: geolocation=(), microphone=(), camera=()');
    // A strict CSP appropriate for admin pages (self-contained, no external CDNs)
    header("Content-Security-Policy: default-src 'self'; img-src 'self' data:; style-src 'self' 'unsafe-inline'; script-src 'self' 'unsafe-inline'; frame-ancestors 'none'; base-uri 'self'; form-action 'self'");
}

// CSRF helpers
if (!function_exists('csrf_token')) {
    function csrf_token(): string {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }
}

if (!function_exists('verify_csrf')) {
    function verify_csrf(): bool {
        $sessionToken = $_SESSION['csrf_token'] ?? '';
        $token = $_POST['_csrf'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
        return is_string($token) && is_string($sessionToken) && hash_equals($sessionToken, $token);
    }
}

if (!function_exists('require_csrf_or_abort')) {
    function require_csrf_or_abort(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && !verify_csrf()) {
            http_response_code(403);
            header('Content-Type: application/json');
            echo json_encode(['ok' => false, 'error' => 'Invalid CSRF token']);
            exit;
        }
    }
}

// JSON response helper
if (!function_exists('json_response')) {
    function json_response(array $payload, int $status = 200): void {
        http_response_code($status);
        header('Content-Type: application/json');
        echo json_encode($payload);
        exit;
    }
}

// Database configuration via environment variables
$host = getenv('DB_HOST') ?: 'localhost';
$db   = getenv('DB_NAME') ?: 'eliteeventsdb';
$user = getenv('DB_USER') ?: 'root';
$pass = getenv('DB_PASS') ?: '';

// Fail closed for insecure DB config in production
if ($APP_ENV === 'production') {
    if ($user === 'root' || $pass === '') {
        http_response_code(500);
        exit('Server configuration error');
    }
}

// Create connection
$mysqli = @new mysqli($host, $user, $pass, $db);

if ($mysqli->connect_errno) {
    http_response_code(500);
    exit('Database connection failed');
}

// Set strict charset and SQL mode where possible
$mysqli->set_charset('utf8mb4');
@$mysqli->query("SET SESSION sql_mode='STRICT_ALL_TABLES,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION'");
