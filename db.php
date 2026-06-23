<?php
// db.php - Database connection

$host = "sethuproperties.com";       // database host
$username = "sethuproperties";     // database username
$password = "-s}6XIHqF2bl"; // "IK1Q-F2u)L01ivon";     // database password
$database = "sethu_properties";     // database name

// Create connection
$conn = mysqli_connect($host, $username, $password, $database);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Optional: set charset to utf8
mysqli_set_charset($conn, "utf8");
?>
