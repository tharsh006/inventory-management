<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

function getCsrfToken() {
    return $_SESSION['csrf_token'];
}

function verifyCsrf($isJson = true) {
    $token = $_POST['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    if (!hash_equals($_SESSION['csrf_token'], $token)) {
        if ($isJson) {
            http_response_code(403);
            header('Content-Type: application/json');
            echo json_encode(['status' => 'error', 'message' => 'Invalid CSRF token']);
        } else {
            echo "<script>alert('Invalid security token.'); window.history.back();</script>";
        }
        exit();
    }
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
