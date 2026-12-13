<?php
header('Content-Type: application/json');
require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
    $action = isset($_POST['action']) ? $_POST['action'] : '';

    if ($id > 0 && ($action === 'inc' || $action === 'dec')) {
        if ($action === 'inc') {
            $stmt = $conn->prepare("UPDATE products SET quantity = quantity + 1 WHERE id = ?");
            $logType = 'IN';
        } else {
            $stmt = $conn->prepare("UPDATE products SET quantity = GREATEST(quantity - 1, 0) WHERE id = ?");
            $logType = 'OUT';
        }

        $stmt->bind_param("i", $id);
        if ($stmt->execute()) {
            $logStmt = $conn->prepare("INSERT INTO stock_logs (product_id, change_type, qty_changed) VALUES (?, ?, 1)");
            $logStmt->bind_param("is", $id, $logType);
            $logStmt->execute();
            $logStmt->close();
            echo json_encode(['status' => 'success']);
        } else {
            echo json_encode(['status' => 'error']);
        }
        $stmt->close();
    }
}
$conn->close();
?>
