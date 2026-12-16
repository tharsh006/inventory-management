<?php
header('Content-Type: application/json');
require_once '../config/db.php';
require_once '../config/auth.php';
requireAuth(true);

$catRes = $conn->query("SELECT category, COUNT(*) AS item_count, COALESCE(SUM(quantity * price), 0) AS category_value FROM products GROUP BY category ORDER BY category_value DESC");
$categories = [];
while ($row = $catRes->fetch_assoc()) {
    $categories[] = $row;
}

$logSql = "SELECT l.id, l.change_type, l.qty_changed, l.created_at, p.name AS product_name, COALESCE(u.username, 'System') AS username
           FROM stock_logs l
           LEFT JOIN products p ON l.product_id = p.id
           LEFT JOIN users u ON l.user_id = u.id
           ORDER BY l.id DESC LIMIT 20";
$logRes = $conn->query($logSql);
$logs = [];
while ($row = $logRes->fetch_assoc()) {
    $logs[] = $row;
}

echo json_encode(['categories' => $categories, 'logs' => $logs]);
$conn->close();
?>
