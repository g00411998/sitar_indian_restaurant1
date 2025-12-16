<?php
session_start();

require_once 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    $_SESSION['review_error'] = 'You must be logged in to submit a review.';
    header('Location: reviews.php');
    exit;
}

$user_id     = (int)$_SESSION['user_id'];
$menu_item_id = isset($_POST['menu_item_id']) ? (int)$_POST['menu_item_id'] : 0;
$rating       = isset($_POST['rating']) ? (int)$_POST['rating'] : 0;
$review_text  = trim($_POST['review_text'] ?? '');

if ($menu_item_id <= 0 || $rating < 1 || $rating > 5 || $review_text === '') {
    $_SESSION['review_error'] = 'Please choose a dish, give a rating between 1 and 5, and write a review.';
    header('Location: reviews.php');
    exit;
}

// Check that dish exists (optional, but safe)
$stmtCheck = $conn->prepare("SELECT menu_item_id FROM menu_items WHERE menu_item_id = ? LIMIT 1");
$stmtCheck->bind_param('i', $menu_item_id);
$stmtCheck->execute();
$resultCheck = $stmtCheck->get_result();

if ($resultCheck->num_rows === 0) {
    $_SESSION['review_error'] = 'Selected dish does not exist.';
    $stmtCheck->close();
    header('Location: reviews.php');
    exit;
}
$stmtCheck->close();

// Insert review
$stmt = $conn->prepare(
    "INSERT INTO reviews (user_id, menu_item_id, rating, review_text)
     VALUES (?, ?, ?, ?)"
);
$stmt->bind_param('iiis', $user_id, $menu_item_id, $rating, $review_text);

if ($stmt->execute()) {
    $_SESSION['review_success'] = 'Thank you! Your review has been submitted.';
} else {
    $_SESSION['review_error'] = 'Could not save review: ' . $stmt->error;
}

$stmt->close();
$conn->close();

header('Location: reviews.php');
exit;
