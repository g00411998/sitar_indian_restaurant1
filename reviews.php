<?php
session_start();

require_once "db_connect.php";
require_once "cart_functions.php";

$cartSummary = getCartSummary();

// --- get recent reviews (join with users + menu_items) ---
$reviews = [];
$sqlReviews = "
    SELECT r.review_id,
           r.rating,
           r.review_text,
           r.created_at,
           u.username,
           m.name AS dish_name
    FROM reviews r
    JOIN users u ON r.user_id = u.user_id
    JOIN menu_items m ON r.menu_item_id = m.menu_item_id
    ORDER BY r.created_at DESC
    LIMIT 50
";
$resultReviews = $conn->query($sqlReviews);
if ($resultReviews && $resultReviews->num_rows > 0) {
    while ($row = $resultReviews->fetch_assoc()) {
        $reviews[] = $row;
    }
}

// --- get dishes for the dropdown ---
$menuItems = [];
$sqlMenu = "SELECT menu_item_id, name FROM menu_items ORDER BY name";
$resultMenu = $conn->query($sqlMenu);
if ($resultMenu && $resultMenu->num_rows > 0) {
    while ($row = $resultMenu->fetch_assoc()) {
        $menuItems[] = $row;
    }
}

$conn->close();

// messages from add_review.php
$review_error   = $_SESSION['review_error']   ?? '';
$review_success = $_SESSION['review_success'] ?? '';
unset($_SESSION['review_error'], $_SESSION['review_success']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Customer Reviews – Sitar Indian Restaurant</title>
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
    <h2>Customer Reviews</h2>

    <!-- messages -->
    <?php if ($review_error): ?>
        <p style="color:#ff8080;"><?php echo htmlspecialchars($review_error); ?></p>
    <?php endif; ?>

    <?php if ($review_success): ?>
        <p style="color:#80ff80;"><?php echo htmlspecialchars($review_success); ?></p>
    <?php endif; ?>

    <!-- reviews list -->
    <?php if (empty($reviews)): ?>
        <p>No reviews yet. Be the first to leave one!</p>
    <?php else: ?>
        <div class="reviews-list">
            <?php foreach ($reviews as $rev): ?>
                <article class="review-card">
                    <h3><?php echo htmlspecialchars($rev['dish_name']); ?></h3>
                    <p class="review-rating">
                        Rating:
                        <?php
                        // Simple stars display
                        $stars = (int)$rev['rating'];
                        echo str_repeat('★', $stars) . str_repeat('☆', 5 - $stars);
                        ?>
                    </p>
                    <p class="review-text">
                        <?php echo nl2br(htmlspecialchars($rev['review_text'])); ?>
                    </p>
                    <p class="review-meta">
                        by <?php echo htmlspecialchars($rev['username']); ?>
                        on <?php echo htmlspecialchars($rev['created_at']); ?>
                    </p>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <hr style="margin:40px 0;">

    <!-- add review form -->
    <h2>Leave a Review</h2>

    <?php if (!isset($_SESSION['user_id'])): ?>
        <p>You must be logged in to leave a review.
            <a href="login.php">Login or create an account</a>.
        </p>
    <?php else: ?>
        <form action="add_review.php" method="post" class="review-form">
            <label>
                Dish:<br>
                <select name="menu_item_id" required>
                    <option value="">-- Select a dish --</option>
                    <?php foreach ($menuItems as $dish): ?>
                        <option value="<?php echo (int)$dish['menu_item_id']; ?>">
                            <?php echo htmlspecialchars($dish['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label><br><br>

            <label>
                Rating (1–5):<br>
                <select name="rating" required>
                    <option value="">-- Choose rating --</option>
                    <?php for ($i = 1; $i <= 5; $i++): ?>
                        <option value="<?php echo $i; ?>"><?php echo $i; ?></option>
                    <?php endfor; ?>
                </select>
            </label><br><br>

            <label>
                Your review:<br>
                <textarea name="review_text" rows="4" cols="50" required></textarea>
            </label><br><br>

            <button type="submit">Submit Review</button>
        </form>
    <?php endif; ?>
</main>
</body>
</html>
