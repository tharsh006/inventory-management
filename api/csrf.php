<?php
header('Content-Type: application/json');
require_once '../config/auth.php';
requireAuth(true);
echo json_encode(['csrf_token' => getCsrfToken()]);
?>
