<?php
session_start();

$order_id    = isset($_GET['order_id']) ? (int)$_GET['order_id'] : 0;
$name        = $_SESSION['last_order_name']  ?? 'Guest';
$total       = $_SESSION['last_order_total'] ?? 0.0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Order Placed – Sitar Indian Restaurant</title>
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
</header>


<main>
    <h2>Thank you for your order, <?php echo htmlspecialchars($name); ?>!</h2>

    <?php if ($order_id > 0): ?>
        <p>Your order number is <strong>#<?php echo $order_id; ?></strong>.</p>
    <?php endif; ?>

    <p>Total amount: <strong>€<?php echo number_format((float)$total, 2); ?></strong></p>

    <p>We are processing your order now.</p>

    <p><a href="menu.php">Back to menu</a></p>
</main>
</body>
</html>
