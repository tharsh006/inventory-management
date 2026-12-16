<?php
session_start();
require_once '../config/db.php';

$filename = "inventory_report_" . date('Y-m-d_His') . ".csv";
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');

$output = fopen('php://output', 'w');
fputcsv($output, ['ID', 'Code', 'Product Name', 'Category', 'Quantity', 'Reorder Level', 'Unit Price', 'Total Value', 'Status']);

$result = $conn->query("SELECT * FROM products ORDER BY category, name");
while ($row = $result->fetch_assoc()) {
    $status = ($row['quantity'] <= $row['reorder_level']) ? 'LOW STOCK' : 'OK';
    $totalValue = $row['quantity'] * $row['price'];
    fputcsv($output, [$row['id'], $row['sku'], $row['name'], $row['category'], $row['quantity'], $row['reorder_level'], $row['price'], number_format($totalValue, 2, '.', ''), $status]);
}
fclose($output);
exit();
?>
