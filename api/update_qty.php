<?php
header('Content-Type: application/json');
require_once '../config/db.php';
require_once '../config/auth.php';

requireAuth(true);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
    $action = $_POST['action'] ?? '';
    $userId = intval($_SESSION['user_id']);

    if ($id > 0 && ($action === 'inc' || $action === 'dec')) {
        $conn->begin_transaction();

        try {
            if ($action === 'inc') {
                $stmt = $conn->prepare("UPDATE products SET quantity = quantity + 1 WHERE id = ?");
                $logType = 'IN';
            } else {
                $stmt = $conn->prepare("UPDATE products SET quantity = GREATEST(quantity - 1, 0) WHERE id = ?");
                $logType = 'OUT';
            }

            $stmt->bind_param("i", $id);
            $stmt->execute();
            $stmt->close();

            $logStmt = $conn->prepare("INSERT INTO stock_logs (product_id, user_id, change_type, qty_changed) VALUES (?, ?, ?, 1)");
            $logStmt->bind_param("iis", $id, $userId, $logType);
            $logStmt->execute();
            $logStmt->close();

            $conn->commit();
            echo json_encode(['status' => 'success']);
        } catch (Exception $e) {
            $conn->rollback();
            http_response_code(500);
            echo json_encode(['status' => 'error', 'message' => 'Transaction failed']);
        }
    }
}
$conn->close();
?>
