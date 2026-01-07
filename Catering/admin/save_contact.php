<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(['ok' => false, 'error' => 'Method not allowed'], 405);
}

require_csrf_or_abort();

$name = trim((string)($_POST['name'] ?? ''));
$phone = preg_replace('/\D+/', '', (string)($_POST['phone'] ?? ''));
$email = trim((string)($_POST['email'] ?? ''));
$whatsapp = preg_replace('/\D+/', '', (string)($_POST['whatsapp'] ?? ''));
$event_type = trim((string)($_POST['event_type'] ?? ''));
$event_date = trim((string)($_POST['event_date'] ?? ''));
$guests = isset($_POST['guests']) && $_POST['guests'] !== '' ? (int)$_POST['guests'] : null;
$message = trim((string)($_POST['message'] ?? ''));
$status = 'Pending';

// Validation
if ($name === '' || $phone === '') {
    json_response(['ok' => false, 'error' => 'Name and phone are required'], 422);
}
if (strlen($name) > 255) {
    json_response(['ok' => false, 'error' => 'Name is too long'], 422);
}
if ($email !== '' && (strlen($email) > 255 || !filter_var($email, FILTER_VALIDATE_EMAIL))) {
    json_response(['ok' => false, 'error' => 'Invalid email'], 422);
}
if ($guests !== null && ($guests < 1 || $guests > 10000)) {
    json_response(['ok' => false, 'error' => 'Invalid guests'], 422);
}
if ($event_type !== '' && !in_array($event_type, ['Wedding','Corporate','Birthday','Other'], true)) {
    json_response(['ok' => false, 'error' => 'Invalid event type'], 422);
}
if ($event_date !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $event_date)) {
    json_response(['ok' => false, 'error' => 'Invalid event date'], 422);
}

$stmt = $mysqli->prepare("INSERT INTO clients (name, email, phone, whatsapp, event_type, event_date, guests, message, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
if (!$stmt) {
    json_response(['ok' => false, 'error' => 'Server error'], 500);
}
$stmt->bind_param('ssssssiss', $name, $email, $phone, $whatsapp, $event_type, $event_date, $guests, $message, $status);

if ($stmt->execute()) {
    json_response(['ok' => true, 'id' => $stmt->insert_id]);
}

json_response(['ok' => false, 'error' => 'Failed to save record'], 500);