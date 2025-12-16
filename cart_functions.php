<?php
// cart_functions.php
// Make sure the cart exists
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

/**
 * Add a menu item to the cart (or increase quantity).
 */
function addToCart(int $menu_item_id, string $name, float $price, string $image_path = ''): void
{
    // Ensure the cart array exists
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    if (isset($_SESSION['cart'][$menu_item_id])) {
        // Item already in cart → increase quantity
        $_SESSION['cart'][$menu_item_id]['quantity']++;
    } else {
        // New item
        $_SESSION['cart'][$menu_item_id] = [
            'menu_item_id' => $menu_item_id,
            'name'         => $name,
            'price'        => $price,
            'image_path'   => $image_path,
            'quantity'     => 1,
        ];
    }
}

/**
 * Get all items in the cart.
 */
function getCartItems(): array
{
    return $_SESSION['cart'] ?? [];
}

/**
 * Get total item count and total price.
 */
function getCartSummary(): array
{
    $items       = getCartItems();
    $item_count  = 0;
    $total_price = 0.0;

    foreach ($items as $item) {
        $qty = (int)$item['quantity'];
        $item_count  += $qty;
        $total_price += $item['price'] * $qty;
    }

    return [
        'item_count'  => $item_count,
        'total_price' => $total_price,
    ];
}
