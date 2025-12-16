<?php
session_start();

require_once "db_connect.php";

$merch_id = isset($_GET['merch_id']) ? (int)$_GET['merch_id'] : 0;

if ($merch_id <= 0) {
    echo "<p>Invalid merchandise selected.</p>";
    exit;
}

// Get merch info
$stmt = $conn->prepare(
    "SELECT merch_id, name, description, price, stock_quantity, image_path
     FROM merch
     WHERE merch_id = ?
     LIMIT 1"
);
$stmt->bind_param('i', $merch_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "<p>Merch item not found.</p>";
    exit;
}

$merch = $result->fetch_assoc();

$stmt->close();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;
    if ($quantity < 1) {
        $quantity = 1;
    }

    // Optional: check stock
    if ($quantity > $merch['stock_quantity']) {
        $quantity = $merch['stock_quantity'];
    }

    $price    = (float)$merch['price'];
    $user_id  = $_SESSION['user_id'] ?? null;

    $stmt2 = $conn->prepare(
        "INSERT INTO merch_orders (user_id, merch_id, quantity, price)
         VALUES (?, ?, ?, ?)"
    );
    // user_id can be null, so use 'iiid' but bind null using i with value null
    $stmt2->bind_param('iiid', $user_id, $merch_id, $quantity, $price);

    if ($stmt2->execute()) {
        // Optional: reduce stock
        $newStock = $merch['stock_quantity'] - $quantity;
        if ($newStock < 0) {
            $newStock = 0;
        }
        $updateStmt = $conn->prepare(
            "UPDATE merch SET stock_quantity = ? WHERE merch_id = ?"
        );
        $updateStmt->bind_param('ii', $newStock, $merch_id);
        $updateStmt->execute();
        $updateStmt->close();

        $stmt2->close();
        $conn->close();

        header("Location: merch_success.php");
        exit;
    } else {
        $error = "Could not complete purchase: " . htmlspecialchars($stmt2->error);
        $stmt2->close();
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Buy <?php echo htmlspecialchars($merch['name']); ?> – Sitar Indian Restaurant</title>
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
    <h2>Buy merchandise</h2>

    <?php if (!empty($error)): ?>
        <p style="color:#ff8080;"><?php echo $error; ?></p>
    <?php endif; ?>

    <div class="merch-buy">
        <?php if (!empty($merch['image_path'])): ?>
            <img src="<?php echo htmlspecialchars($merch['image_path']); ?>"
                 alt="<?php echo htmlspecialchars($merch['name']); ?>">
        <?php endif; ?>

        <div class="merch-buy-info">
            <h3><?php echo htmlspecialchars($merch['name']); ?></h3>
            <p><?php echo htmlspecialchars($merch['description']); ?></p>
            <p>Price: €<?php echo number_format($merch['price'], 2); ?></p>
            <p>In stock: <?php echo (int)$merch['stock_quantity']; ?></p>

            <form action="" method="post">
                <label>
                    Quantity:<br>
                    <input type="number" name="quantity" min="1"
                           max="<?php echo (int)$merch['stock_quantity']; ?>"
                           value="1">
                </label><br><br>

                <button type="submit">Confirm Purchase</button>
            </form>
        </div>
    </div>
</main>
</body>
</html>
