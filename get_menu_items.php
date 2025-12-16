<?php
// get_menu_items.php
require_once "db_connect.php";

$category = $_GET['category'] ?? 'all';
$category = strtolower(trim($category));

// CATEGORY-ONLY FILTERING
if ($category === 'all' || $category === '') {
    $sql = "SELECT menu_item_id, name, description, category, price, image_path
            FROM menu_items
            ORDER BY name";
    $stmt = $conn->prepare($sql);
} else {
    $sql = "SELECT menu_item_id, name, description, category, price, image_path
            FROM menu_items
            WHERE category = ?
            ORDER BY name";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('s', $category);
}

$stmt->execute();
$result = $stmt->get_result();

if (!$result || $result->num_rows === 0) {
    echo "<p>No menu items in this category.</p>";
} else {
    echo '<div class="menu-grid">';
    while ($row = $result->fetch_assoc()) {
        ?>
        <div class="menu-card">
            <?php if (!empty($row['image_path'])): ?>
                <img src="<?php echo htmlspecialchars($row['image_path']); ?>"
                     alt="<?php echo htmlspecialchars($row['name']); ?>">
            <?php endif; ?>

            <h3><?php echo htmlspecialchars($row['name']); ?></h3>
            <p class="menu-price">€<?php echo number_format($row['price'], 2); ?></p>
            <p class="menu-desc"><?php echo htmlspecialchars($row['description']); ?></p>

            <button type="button"
                    onclick="addToCart(<?php echo (int)$row['menu_item_id']; ?>)">
                Add to Order
            </button>
        </div>
        <?php
    }
    echo '</div>';
}

$stmt->close();
$conn->close();
