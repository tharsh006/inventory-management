<?php
session_start();
require_once '../config/db.php';

if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: ../index.html");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT id, username, password_hash, role FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($user = $result->fetch_assoc()) {
        if (password_verify($password, $user['password_hash'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            setcookie("last_user", $user['username'], time() + (86400 * 7), "/");
            header("Location: ../dashboard.html");
            exit();
        }
    }
    echo "<script>alert('Invalid username or password!'); window.location.href='../index.html';</script>";
}
?>
