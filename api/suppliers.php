<?php
header('Content-Type: application/json');
require_once '../config/db.php';
require_once '../config/auth.php';
requireAuth(true);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['contact_email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    if ($name !== '') {
        $stmt = $conn->prepare("INSERT INTO suppliers (name, contact_email, phone) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $email, $phone);
        $stmt->execute();
        $stmt->close();
        echo json_encode(['status' => 'success']);
    }
    exit();
}

$res = $conn->query("SELECT * FROM suppliers ORDER BY name ASC");
$suppliers = [];
while ($row = $res->fetch_assoc()) {
    $suppliers[] = $row;
}
echo json_encode(['suppliers' => $suppliers]);
$conn->close();
?>
