<?php
require_once '../config/db.php';
require_once '../config/auth.php';
requireAuth(false);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['csv_file'])) {
    $file = $_FILES['csv_file']['tmp_name'];
    if (($handle = fopen($file, "r")) !== false) {
        fgetcsv($handle); // Skip header row
        $stmt = $conn->prepare("INSERT INTO products (sku, name, category, quantity, reorder_level, price) VALUES (?, ?, ?, ?, ?, ?)");
        while (($data = fgetcsv($handle, 1000, ",")) !== false) {
            if (count($data) < 5) continue;
            $code = strtoupper(trim($data[0])) ?: null;
            $name = trim($data[1]) ?: 'Unnamed Item';
            $cat  = trim($data[2]) ?: 'Electronics';
            $qty  = intval($data[3]);
            $reord = intval($data[4] ?: 5);
            $price = floatval($data[5] ?? 100);
            if ($price > 0) {
                $stmt->bind_param("sssiid", $code, $name, $cat, $qty, $reord, $price);
                @$stmt->execute();
            }
        }
        fclose($handle);
        $stmt->close();
    }
    header("Location: ../dashboard.html");
    exit();
}
?>
