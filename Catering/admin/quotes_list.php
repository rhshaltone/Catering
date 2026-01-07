<?php
require_once 'config.php';
header('Content-Type: application/json');

$res = $mysqli->query("SELECT id, name, phone, email, event_type, 
    DATE_FORMAT(event_date, '%Y-%m-%d') as event_date, guests, message, 
    DATE_FORMAT(created_at, '%Y-%m-%d %H:%i') as created_at
    FROM quote_requests ORDER BY id DESC");

if (!$res) {
    json_response([], 500);
}

$rows = [];
while ($row = $res->fetch_assoc()) {
    $rows[] = $row;
}

echo json_encode($rows);
