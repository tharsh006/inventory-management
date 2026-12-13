<?php
session_start();
require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sku = strtoupper(trim($_POST['sku']));
    $name = trim($_POST['name']);
    $category = trim($_POST['category']);
    $quantity = intval($_POST['quantity']);
    $reorder = intval($_POST['reorder_level']);
    $price = floatval($_POST['price']);
    $imagePath = 'assets/uploads/default.png';

    if (!preg_match('/^[A-Z0-9-]{3,20}$/', $sku)) {
        echo "<script>alert('Invalid SKU format!'); window.location.href='../add_product.html';</script>";
        exit();
    }

    if (isset($_FILES['product_image']) && $_FILES['product_image']['error'] === UPLOAD_ERR_OK) {
        $ext = strtolower(pathinfo($_FILES['product_image']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) {
            $newFileName = uniqid('prod_') . '.' . $ext;
            if (move_uploaded_file($_FILES['product_image']['tmp_name'], '../assets/uploads/' . $newFileName)) {
                $imagePath = 'assets/uploads/' . $newFileName;
            }
        }
    }

    $stmt = $conn->prepare("INSERT INTO products (sku, name, category, quantity, reorder_level, price, image_path) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssiids", $sku, $name, $category, $quantity, $reorder, $price, $imagePath);

    if ($stmt->execute()) {
        header("Location: ../dashboard.html");
        exit();
    } else {
        echo "<script>alert('Error: SKU already exists.'); window.location.href='../add_product.html';</script>";
    }
    $stmt->close();
}
$conn->close();
?>
