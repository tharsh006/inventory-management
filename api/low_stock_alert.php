<?php
header('Content-Type: application/json');
require_once '../config/db.php';
require_once '../config/auth.php';
requireAuth(true);

$sql = "SELECT p.id, p.sku, p.name, p.quantity, p.reorder_level, s.name AS supplier_name, s.contact_email
        FROM products p
        LEFT JOIN suppliers s ON p.supplier_id = s.id
        WHERE p.quantity <= p.reorder_level
        ORDER BY p.quantity ASC";

$res = $conn->query($sql);
$alerts = [];
while ($row = $res->fetch_assoc()) {
    $alerts[] = $row;
}

echo json_encode([
    'alert_count' => count($alerts),
    'items' => $alerts,
    'checked_at' => date('Y-m-d H:i:s')
]);
$conn->close();
?>
