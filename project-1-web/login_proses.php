<?php
require_once __DIR__ . '/includes/auth.php';
header('Content-Type: application/json; charset=utf-8');

$email = trim($_POST['email'] ?? '');
if ($email === '') {
    http_response_code(422);
    echo json_encode(['status' => false, 'pesan' => 'Email wajib diisi.']);
    exit;
}

session_regenerate_id(true);
$_SESSION['login'] = true;
$_SESSION['email'] = $email;

echo json_encode(['status' => true]);
