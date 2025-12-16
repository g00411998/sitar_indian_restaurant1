<?php
// db_connect.php

$host     = "localhost";   // XAMPP runs MySQL on localhost
$username = "root";        // default XAMPP MySQL user
$password = "";            // default is empty string
$dbname   = "sitar_restaurant";  // the DB you created in database_setup.sql

// Create connection
$conn = new mysqli($host, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Optional: set charset (good for accents/emoji etc.)
$conn->set_charset("utf8mb4");
?>
