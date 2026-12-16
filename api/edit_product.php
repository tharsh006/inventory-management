<?php
header('Content-Type: application/json');
require_once '../config/db.php';
require_once '../config/auth.php';
requireAuth(true);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = intval($_POST['id'] ?? 0);
    $code = strtoupper(trim($_POST['sku'] ?? ''));
    $name = trim($_POST['name'] ?? '');
    $category = trim($_POST['category'] ?? 'Electronics');
    $supplierId = !empty($_POST['supplier_id']) ? intval($_POST['supplier_id']) : null;
    $quantity = intval($_POST['quantity'] ?? 0);
    $reorder = intval($_POST['reorder_level'] ?? 5);
    $price = floatval($_POST['price'] ?? 0);

    if ($id <= 0 || ($code === '' && $name === '') || $price <= 0) {
        echo json_encode(['status' => 'error', 'message' => 'Invalid input']);
        exit();
    }

    $dbCode = ($code === '') ? null : $code;
    $dbName = ($name === '') ? 'Unnamed Item' : $name;

    $stmt = $conn->prepare("UPDATE products SET sku=?, name=?, category=?, supplier_id=?, quantity=?, reorder_level=?, price=? WHERE id=?");
    $stmt->bind_param("sssiiidi", $dbCode, $dbName, $category, $supplierId, $quantity, $reorder, $price, $id);
    $ok = $stmt->execute();
    $stmt->close();
    echo json_encode(['status' => $ok ? 'success' : 'error']);
}
$conn->close();
?>
