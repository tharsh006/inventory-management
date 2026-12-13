<?php
header('Content-Type: application/json');
require_once '../config/db.php';

$result = $conn->query("SELECT id, sku, name, quantity, price FROM products ORDER BY id ASC");
$records = [];
while ($row = $result->fetch_assoc()) {
    $records[] = $row;
}

$serializedData = json_encode($records);
echo json_encode([
    'timestamp' => date('Y-m-d H:i:s'),
    'record_count' => count($records),
    'sha256_hash' => hash('sha256', $serializedData)
]);
$conn->close();
?>
