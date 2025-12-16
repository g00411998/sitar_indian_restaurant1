<?php
session_start();

header('Content-Type: application/json');

require_once 'db_connect.php';
require_once 'cart_functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

$menu_item_id = isset($_POST['menu_item_id']) ? (int)$_POST['menu_item_id'] : 0;

if ($menu_item_id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid menu item id']);
    exit;
}

// Get item details from DB
$stmt = $conn->prepare(
    "SELECT menu_item_id, name, price, image_path 
     FROM menu_items 
     WHERE menu_item_id = ? 
     LIMIT 1"
);
$stmt->bind_param('i', $menu_item_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode(['success' => false, 'message' => 'Menu item not found']);
    exit;
}

$row = $result->fetch_assoc();

$name       = $row['name'];
$price      = (float)$row['price'];
$image_path = $row['image_path'] ?? '';

addToCart($menu_item_id, $name, $price, $image_path);

$summary = getCartSummary();

echo json_encode([
    'success'    => true,
    'itemCount'  => $summary['item_count'],
    'totalPrice' => number_format($summary['total_price'], 2),
]);
