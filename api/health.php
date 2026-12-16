<?php
header('Content-Type: application/json');
require_once '../config/db.php';

$dbOk = ($conn && !$conn->connect_error);
http_response_code($dbOk ? 200 : 503);
echo json_encode([
    'status' => $dbOk ? 'healthy' : 'unhealthy',
    'database' => $dbOk ? 'connected' : 'disconnected',
    'timestamp' => date('c')
]);
if ($conn) $conn->close();
?>
