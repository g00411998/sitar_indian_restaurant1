<?php
session_start();
require_once "db_connect.php";
require_once "cart_functions.php";

$cartSummary = getCartSummary();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sitar Indian Restaurant – Menu</title>
    <link rel="stylesheet" href="css/styles.css">
    <script src="js/cart.js" defer></script>
    <script src="js/menu.js" defer></script>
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
    <div class="menu-wrapper">
        <h2>Menu</h2>

        <!-- toolbar row -->
        <div class="menu-toolbar">
            <div class="menu-categories">
                <button type="button" class="menu-category-button active" data-category="all">All</button>
                <button type="button" class="menu-category-button" data-category="starter">Starters</button>
                <button type="button" class="menu-category-button" data-category="main">Main Course</button>
                <button type="button" class="menu-category-button" data-category="dessert">Desserts</button>
                <button type="button" class="menu-category-button" data-category="drink">Drinks</button>
            </div>

            <div class="menu-search">
                <input type="text" id="menu-search" placeholder="Search dishes by name...">
            </div>
        </div>

        <div id="menu-results">
            <?php
            $_GET['category'] = 'all';
            include 'get_menu_items.php';
            ?>
        </div>
    </div>
</main>





</body>
</html>
