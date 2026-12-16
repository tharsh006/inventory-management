<?php
header('Content-Type: application/json');
require_once '../config/db.php';
require_once '../config/auth.php';
requireAdmin(true);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = ($_POST['role'] ?? 'staff') === 'admin' ? 'admin' : 'staff';

    if ($username !== '' && strlen($password) >= 4) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $username, $hash, $role);
        $ok = @$stmt->execute();
        $stmt->close();
        echo json_encode(['status' => $ok ? 'success' : 'error', 'message' => $ok ? 'User created' : 'Username already exists']);
        exit();
    }
    echo json_encode(['status' => 'error', 'message' => 'Username and 4+ char password required']);
    exit();
}

$res = $conn->query("SELECT id, username, role, created_at FROM users ORDER BY id ASC");
$users = [];
while ($row = $res->fetch_assoc()) {
    $users[] = $row;
}
echo json_encode(['users' => $users]);
$conn->close();
?>
