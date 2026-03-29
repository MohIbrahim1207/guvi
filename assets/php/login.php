<?php
// assets/php/login.php
header('Content-Type: application/json');
require_once 'db.php';
require_once 'redis.php';

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

if (!$username || !$password) {
    echo json_encode(['success' => false, 'message' => 'All fields are required.']);
    exit;
}

$stmt = $pdo->prepare('SELECT * FROM users WHERE username = ?');
$stmt->execute([$username]);
$user = $stmt->fetch();

if ($user && password_verify($password, $user['password'])) {
    $token = bin2hex(random_bytes(32));
    $redis->set('session:' . $token, $user['username']);
    $redis->expire('session:' . $token, 3600); // 1 hour expiry
    echo json_encode(['success' => true, 'token' => $token]);
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid credentials.']);
}
?>
