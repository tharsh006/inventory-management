<?php
session_start();
header('Content-Type: application/json');
require_once '../config/db.php';

$statsSql = "SELECT COUNT(*) AS total_items, COALESCE(SUM(CASE WHEN quantity <= reorder_level THEN 1 ELSE 0 END), 0) AS low_stock, COALESCE(SUM(quantity * price), 0) AS total_value FROM products";
$statsRow = $conn->query($statsSql)->fetch_assoc();

$stats = [
    'total_items' => (int)$statsRow['total_items'],
    'low_stock'   => (int)$statsRow['low_stock'],
    'total_value' => number_format((float)$statsRow['total_value'], 2)
];

$search = isset($_GET['q']) ? trim($_GET['q']) : '';
$category = isset($_GET['category']) ? trim($_GET['category']) : '';

$sql = "SELECT id, sku, name, category, quantity, reorder_level, price FROM products WHERE 1=1";
$params = [];
$types = "";

if ($search !== '') {
    $sql .= " AND (name LIKE ? OR sku LIKE ?)";
    $likeTerm = "%{$search}%";
    $params[] = $likeTerm;
    $params[] = $likeTerm;
    $types .= "ss";
}

if ($category !== '') {
    $sql .= " AND category = ?";
    $params[] = $category;
    $types .= "s";
}

$sql .= " ORDER BY id DESC";
$stmt = $conn->prepare($sql);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$result = $stmt->get_result();

$products = [];
while ($row = $result->fetch_assoc()) {
    $products[] = $row;
}

echo json_encode(['stats' => $stats, 'products' => $products]);
$stmt->close();
$conn->close();
?>
