<?php
session_start();

require_once "cart_functions.php";

// items for the table
$items   = getCartItems();
$summary = getCartSummary();   // summary for totals
$cartSummary = $summary;       // used in the header "Cart: ..."
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sitar Indian Restaurant – Your Order</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
<header>
    <h1>Sitar Indian Restaurant</h1>
    <nav>
        <a href="index.php">Home</a>
        <a href="menu.php">Menu</a>
        <a href="order.php">Order</a>
        <a href="merch.php">Merchandise</a>
        <a href="reviews.php">Reviews</a>
    </nav>

    <div style="display:flex; gap:20px; align-items:center;">
        <span id="cart-summary">
            Cart: <?php echo $cartSummary['item_count']; ?> item(s) |
            €<?php echo number_format($cartSummary['total_price'], 2); ?>
        </span>

        <span>
            <?php if (isset($_SESSION['username'])): ?>
                Hello, <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong>
                (<a href="logout.php">Logout</a>)
            <?php else: ?>
                <a href="login.php">Login</a>
            <?php endif; ?>
        </span>
    </div>
</header>



<main>
    <h2>Your Order</h2>

    <?php if (empty($items)): ?>
        <p>Your cart is empty.</p>
    <?php else: ?>
        <table class="order-table">
            <thead>
            <tr>
                <th>Item</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Subtotal</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($items as $item): ?>
                <tr>
                    <td><?php echo htmlspecialchars($item['name']); ?></td>
                    <td>€<?php echo number_format($item['price'], 2); ?></td>
                    <td><?php echo (int)$item['quantity']; ?></td>
                    <td>€<?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
            <tfoot>
            <tr>
                <td colspan="3" style="text-align:right;">Total:</td>
                <td>€<?php echo number_format($summary['total_price'], 2); ?></td>
            </tr>
            </tfoot>
        </table>

        <h3 style="margin-top: 30px;">Checkout details</h3>

        <form action="submit_order.php" method="post" class="checkout-form">
            <label>
                Name:<br>
                <input type="text" name="customer_name" required>
            </label><br><br>

            <label>
                Phone:<br>
                <input type="text" name="customer_phone" required>
            </label><br><br>

            <label>
                Email:<br>
                <input type="email" name="customer_email" required>
            </label><br><br>

            <label>
                Order type:<br>
                <select name="order_type">
                    <option value="pickup">Pickup</option>
                    <option value="delivery">Delivery</option>
                </select>
            </label><br><br>

            <label>
                Notes / Special requests (optional):<br>
                <textarea name="notes" rows="3" cols="40"></textarea>
            </label><br><br>

            <button type="submit">Place Order</button>
        </form>
    <?php endif; ?>
</main>

</body>
</html>
