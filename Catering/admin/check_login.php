<?php
// admin/check_login.php
require_once 'config.php';

// Basic rate limiting per IP/session (simple backoff)
$now = time();
$failKey = 'login_failures';
$lockKey = 'login_lock_until';
$failures = $_SESSION[$failKey] ?? 0;
$lockUntil = $_SESSION[$lockKey] ?? 0;
if ($lockUntil && $now < $lockUntil) {
    $_SESSION['error'] = 'Too many attempts. Please wait and try again.';
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $_SESSION['error'] = 'Invalid request';
    header('Location: login.php');
    exit;
}

if (!verify_csrf()) {
    $_SESSION['error'] = 'Invalid request. Please try again.';
    header('Location: login.php');
    exit;
}

$username = trim($_POST['username'] ?? '');
$password = (string)($_POST['password'] ?? '');

if ($username === '' || $password === '') {
    $_SESSION['error'] = 'Invalid username or password';
    header('Location: login.php');
    exit;
}

$stmt = $mysqli->prepare('SELECT id, password_hash FROM admin_users WHERE username = ?');
if (!$stmt) {
    $_SESSION['error'] = 'Server error. Please try again.';
    header('Location: login.php');
    exit;
}

$stmt->bind_param('s', $username);
$stmt->execute();
$stmt->store_result();

$valid = false;
$id = null;
$password_hash = '';

if ($stmt->num_rows === 1) {
    $stmt->bind_result($id, $password_hash);
    $stmt->fetch();
    $valid = password_verify($password, $password_hash);
}

if ($valid) {
    session_regenerate_id(true);
    $_SESSION['admin_id'] = $id;
    $_SESSION['admin_username'] = $username;
    $_SESSION[$failKey] = 0;
    $_SESSION[$lockKey] = 0;
    header('Location: admin.php');
    exit;
}

$failures = ($failures + 1);
$_SESSION[$failKey] = $failures;
if ($failures >= 5) {
    $_SESSION[$lockKey] = $now + 300; // 5 minutes lockout
}

$_SESSION['error'] = 'Invalid username or password';
header('Location: login.php');
exit;
