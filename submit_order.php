<?php
session_start();

require_once 'db_connect.php';
require_once 'cart_functions.php';

$items   = getCartItems();
$summary = getCartSummary();

if (empty($items)) {
    // No items, nothing to save
    echo "<p>Your cart is empty. <a href='menu.php'>Go to menu</a></p>";
    exit;
}

// Get form values safely
$customer_name  = isset($_POST['customer_name'])  ? trim($_POST['customer_name'])  : '';
$customer_phone = isset($_POST['customer_phone']) ? trim($_POST['customer_phone']) : '';
$customer_email = isset($_POST['customer_email']) ? trim($_POST['customer_email']) : '';
$order_type     = isset($_POST['order_type'])     ? trim($_POST['order_type'])     : 'pickup';
$notes          = isset($_POST['notes'])          ? trim($_POST['notes'])          : '';

if ($customer_name === '' || $customer_phone === '' || $customer_email === '') {
    echo "<p>Missing details. Please go back and complete the form.</p>";
    exit;
}

// OPTIONAL: if you later add login, you can set user_id from $_SESSION
$user_id = null;

// --- 1. Insert into orders table ---
$total_amount = (float)$summary['total_price'];
$status       = 'pending';

$stmt = $conn->prepare(
    "INSERT INTO orders (user_id, total_amount, status)
     VALUES (?, ?, ?)"
);
$stmt->bind_param('ids', $user_id, $total_amount, $status);

if (!$stmt->execute()) {
    die("Error creating order: " . htmlspecialchars($stmt->error));
}

$order_id = $stmt->insert_id;
$stmt->close();

// --- 2. Insert each item into order_items table ---
$itemStmt = $conn->prepare(
    "INSERT INTO order_items (order_id, menu_item_id, quantity, price)
     VALUES (?, ?, ?, ?)"
);

foreach ($items as $item) {
    $menu_item_id = (int)$item['menu_item_id'];
    $qty          = (int)$item['quantity'];
    $price        = (float)$item['price'];

    $itemStmt->bind_param('iiid', $order_id, $menu_item_id, $qty, $price);

    if (!$itemStmt->execute()) {
        die("Error adding order item: " . htmlspecialchars($itemStmt->error));
    }
}

$itemStmt->close();

// --- 3. Clear the cart ---
$_SESSION['cart'] = [];

// --- 4. (Optional) store basic details in session just for confirmation page ---
$_SESSION['last_order_name']  = $customer_name;
$_SESSION['last_order_total'] = $total_amount;

// --- 5. Redirect to a confirmation page ---
header("Location: order_success.php?order_id=" . $order_id);
exit;
