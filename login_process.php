<?php
session_start();
require_once 'db_connect.php';

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

if ($username === '' || $password === '') {
    $_SESSION['login_error'] = 'Please enter both username and password.';
    header('Location: login.php');
    exit;
}

// Get the user by username
$stmt = $conn->prepare("SELECT user_id, username, password_hash FROM users WHERE username = ? LIMIT 1");
$stmt->bind_param('s', $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    $_SESSION['login_error'] = 'Invalid username or password.';
    header('Location: login.php');
    exit;
}

$user = $result->fetch_assoc();

if (!password_verify($password, $user['password_hash'])) {
    $_SESSION['login_error'] = 'Invalid username or password.';
    header('Location: login.php');
    exit;
}

// Correct password – log user in
$_SESSION['user_id']  = (int)$user['user_id'];
$_SESSION['username'] = $user['username'];

$stmt->close();
$conn->close();

// Redirect to menu (or home)
header('Location: menu.php');
exit;
