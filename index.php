<?php
session_start();

require_once "db_connect.php";
require_once "cart_functions.php";

$cartSummary = getCartSummary();

// get 4 popular dishes (for now: first 4 items)
$sql = "SELECT menu_item_id, name, description, price, image_path
        FROM menu_items
        ORDER BY menu_item_id
        LIMIT 4";
$result = $conn->query($sql);

$popularItems = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $popularItems[] = $row;
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sitar Indian Restaurant – Home</title>
    <link rel="stylesheet" href="css/styles.css">
    <script src="js/cart.js" defer></script>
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

    <!-- HERO / BANNER SECTION -->
    <section class="hero">
        <div class="hero-text">
            <h2>AUTHENTIC<br>INDIAN CUISINE</h2>
            <p>Experience the rich and flavourful dishes of India.</p>
            <a class="hero-button" href="menu.php">ORDER NOW</a>
        </div>

        <div class="hero-image">
            <!-- Put your hero image here -->
            <img src="images/hero_dishes.jpg" alt="Selection of Indian dishes">
        </div>
    </section>

    <!-- POPULAR DISHES SECTION -->
    <section class="popular-section">
        <h2>Popular Dishes</h2>

        <?php if (empty($popularItems)): ?>
            <p>No dishes available yet.</p>
        <?php else: ?>
            <div class="popular-grid">
                <?php foreach ($popularItems as $item): ?>
                    <div class="popular-card">
                        <?php if (!empty($item['image_path'])): ?>
                            <img src="<?php echo htmlspecialchars($item['image_path']); ?>"
                                 alt="<?php echo htmlspecialchars($item['name']); ?>">
                        <?php endif; ?>

                        <h3><?php echo htmlspecialchars($item['name']); ?></h3>
                        <p class="popular-price">
                            €<?php echo number_format($item['price'], 2); ?>
                        </p>

                        <button type="button"
                                onclick="addToCart(<?php echo (int)$item['menu_item_id']; ?>)">
                            Add to Order
                        </button>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>
</main>

<footer>
    <p>
        Unit 6, Bridge Center, Retail Park, Clarinbridge, Ireland |
        Phone: (091) 776 172
    </p>
</footer>

</body>
</html>
