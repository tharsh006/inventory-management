<?php
$host = 'localhost';
$user = 'stockuser';
$pass = 'stockpass123';
$dbname = 'inventory_db';

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");
?>
