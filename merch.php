<?php
session_start();

require_once "db_connect.php";
require_once "cart_functions.php";

$cartSummary = getCartSummary();

// Get all merch items
$sql = "SELECT merch_id, name, description, price, stock_quantity, image_path
        FROM merch
        ORDER BY name";
$result = $conn->query($sql);

$merchItems = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $merchItems[] = $row;
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sitar Indian Restaurant – Merchandise</title>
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
    <h2>Restaurant Merch</h2>

    <?php if (empty($merchItems)): ?>
        <p>No merchandise available.</p>
    <?php else: ?>
        <div class="merch-grid">
            <?php foreach ($merchItems as $item): ?>
                <div class="merch-card">
                    <?php if (!empty($item['image_path'])): ?>
                        <img src="<?php echo htmlspecialchars($item['image_path']); ?>"
                             alt="<?php echo htmlspecialchars($item['name']); ?>">
                    <?php endif; ?>

                    <h3><?php echo htmlspecialchars($item['name']); ?></h3>
                    <p class="merch-price">
                        €<?php echo number_format($item['price'], 2); ?>
                    </p>
                    <p class="merch-desc">
                        <?php echo htmlspecialchars($item['description']); ?>
                    </p>
                    <p class="merch-stock">
                        In stock: <?php echo (int)$item['stock_quantity']; ?>
                    </p>

                    <a href="merch_buy.php?merch_id=<?php echo (int)$item['merch_id']; ?>">
                        <button type="button">Buy now</button>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</main>
</body>
</html>
