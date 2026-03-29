<?php
// assets/php/register.php
header('Content-Type: application/json');
require_once 'db.php'; // Database connection

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';
$age = $_POST['age'] ?? '';
$dob = $_POST['dob'] ?? '';
$contact = $_POST['contact'] ?? '';

if (!$username || !$password || !$age || !$dob || !$contact) {
    echo json_encode(['success' => false, 'message' => 'All fields are required.']);
    exit;
}

// Hash password
$hashedPassword = password_hash($password, PASSWORD_BCRYPT);

try {
    $stmt = $pdo->prepare('INSERT INTO users (username, password, age, dob, contact) VALUES (?, ?, ?, ?, ?)');
    $stmt->execute([$username, $hashedPassword, $age, $dob, $contact]);
    echo json_encode(['success' => true, 'message' => 'Registration successful!']);
} catch (PDOException $e) {
    if ($e->getCode() == 23000) {
        echo json_encode(['success' => false, 'message' => 'Username already exists.']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Database error.']);
    }
}
?>
