<?php
session_start();
require_once '../config/db.php';
require_once '../config/auth.php';
requireAuth(false);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $code = strtoupper(trim($_POST['sku'] ?? ''));
    $name = trim($_POST['name'] ?? '');
    $category = trim($_POST['category'] ?? 'Electronics');
    $quantityRaw = $_POST['quantity'] ?? '';
    $priceRaw = $_POST['price'] ?? '';
    $reorder = intval($_POST['reorder_level'] ?? 5);
    $imagePath = 'assets/uploads/default.png';

    if ($code === '' && $name === '') {
        echo "<script>alert('Please enter either a Code or a Product Name.'); window.location.href='../add_product.html';</script>";
        exit();
    }

    if ($code !== '' && !preg_match('/^[A-Z0-9-]{2,20}$/', $code)) {
        echo "<script>alert('Invalid Code! Use 2-20 uppercase letters, numbers, or hyphens.'); window.location.href='../add_product.html';</script>";
        exit();
    }

    if ($quantityRaw === '' || $priceRaw === '' || intval($quantityRaw) < 0 || floatval($priceRaw) <= 0) {
        echo "<script>alert('Price and Stock Level are compulsory.'); window.location.href='../add_product.html';</script>";
        exit();
    }

    $dbCode = ($code === '') ? null : $code;
    $dbName = ($name === '') ? 'Unnamed Item' : $name;
    $quantity = intval($quantityRaw);
    $price = floatval($priceRaw);

    if (isset($_FILES['product_image']) && $_FILES['product_image']['error'] === UPLOAD_ERR_OK) {
        $ext = strtolower(pathinfo($_FILES['product_image']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) {
            $newFileName = uniqid('prod_') . '.' . $ext;
            $uploadDir = '../assets/uploads/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            if (move_uploaded_file($_FILES['product_image']['tmp_name'], $uploadDir . $newFileName)) {
                $imagePath = 'assets/uploads/' . $newFileName;
            }
        }
    }

    try {
        $stmt = $conn->prepare("INSERT INTO products (sku, name, category, quantity, reorder_level, price, image_path) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssiids", $dbCode, $dbName, $category, $quantity, $reorder, $price, $imagePath);
        $stmt->execute();
        $stmt->close();
        header("Location: ../dashboard.html");
        exit();
    } catch (Exception $e) {
        $msg = addslashes($e->getMessage());
        echo "<script>alert('Database Error: $msg'); window.location.href='../add_product.html';</script>";
    }
}
$conn->close();
?>
