<?php
$host   = getenv('MYSQLHOST') ?: 'localhost';
$user   = getenv('MYSQLUSER') ?: 'stockuser';
$pass   = getenv('MYSQLPASSWORD') ?: 'stockpass123';
$dbname = getenv('MYSQLDATABASE') ?: 'inventory_db';
$port   = getenv('MYSQLPORT') ?: 3306;

$conn = new mysqli($host, $user, $pass, $dbname, (int)$port);
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");
?>
