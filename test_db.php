<?php
session_start(); // good habit for later

require_once "db_connect.php";

echo "<h2>Database connection test</h2>";

// simple query: show tables
$sql = "SHOW TABLES";
$result = $conn->query($sql);

if (!$result) {
    die("Query error: " . $conn->error);
}

echo "<p>Tables in <strong>sitar_restaurant</strong> database:</p>";
echo "<ul>";
while ($row = $result->fetch_row()) {
    echo "<li>" . htmlspecialchars($row[0]) . "</li>";
}
echo "</ul>";

$conn->close();
?>
