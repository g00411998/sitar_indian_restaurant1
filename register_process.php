<?php
session_start();
require_once 'db_connect.php';

$username = trim($_POST['username'] ?? '');
$email    = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if ($username === '' || $email === '' || $password === '') {
    $_SESSION['register_error'] = 'All fields are required.';
    header('Location: login.php');
    exit;
}

// Check if username or email already exists
$stmt = $conn->prepare("SELECT user_id FROM users WHERE username = ? OR email = ? LIMIT 1");
$stmt->bind_param('ss', $username, $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $_SESSION['register_error'] = 'Username or email already in use.';
    header('Location: login.php');
    exit;
}

$stmt->close();

// Hash the password
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Insert the new user
$stmt = $conn->prepare("INSERT INTO users (username, email, password_hash) VALUES (?, ?, ?)");
$stmt->bind_param('sss', $username, $email, $hashed_password);

if ($stmt->execute()) {
    $_SESSION['register_ok'] = 'Account created successfully. You can now log in.';
} else {
    $_SESSION['register_error'] = 'Error creating user: ' . $stmt->error;
}

$stmt->close();
$conn->close();

header('Location: login.php');
exit;
