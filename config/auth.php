<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function requireAuth($isJson = true) {
    if (empty($_SESSION['user_id'])) {
        if ($isJson) {
            http_response_code(401);
            header('Content-Type: application/json');
            echo json_encode(['status' => 'error', 'message' => 'Unauthorized: Please log in.']);
        } else {
            header("Location: ../index.html");
        }
        exit();
    }
}

function requireAdmin($isJson = true) {
    requireAuth($isJson);
    if (($_SESSION['role'] ?? 'staff') !== 'admin') {
        if ($isJson) {
            http_response_code(403);
            header('Content-Type: application/json');
            echo json_encode(['status' => 'error', 'message' => 'Forbidden: Admin access required.']);
        } else {
            echo "<script>alert('Admin permission required!'); window.location.href='../dashboard.html';</script>";
        }
        exit();
    }
}
?>
