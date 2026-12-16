<?php
header('Content-Type: application/json');
require_once '../config/db.php';
require_once '../config/auth.php';
requireAuth(true);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf(true);
    $name = trim($_POST['name'] ?? '');
    if ($name !== '') {
        $stmt = $conn->prepare("INSERT IGNORE INTO categories (name) VALUES (?)");
        $stmt->bind_param("s", $name);
        $stmt->execute();
        $stmt->close();
        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Category name required']);
    }
    exit();
}

$res = $conn->query("SELECT * FROM categories ORDER BY name ASC");
$categories = [];
while ($row = $res->fetch_assoc()) {
    $categories[] = $row;
}
echo json_encode(['categories' => $categories]);
$conn->close();
?>
