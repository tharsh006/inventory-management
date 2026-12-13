CREATE DATABASE IF NOT EXISTS inventory_db;
USE inventory_db;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('admin', 'staff') DEFAULT 'staff'
);

CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    sku VARCHAR(30) NOT NULL UNIQUE,
    name VARCHAR(100) NOT NULL,
    category VARCHAR(50) NOT NULL,
    quantity INT NOT NULL DEFAULT 0,
    reorder_level INT NOT NULL DEFAULT 5,
    price DECIMAL(10, 2) NOT NULL,
    image_path VARCHAR(255) DEFAULT 'assets/uploads/default.png',
    INDEX idx_search (name, category)
);

CREATE TABLE stock_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT NOT NULL,
    change_type ENUM('IN', 'OUT') NOT NULL,
    qty_changed INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

INSERT INTO users (username, password_hash, role) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

INSERT INTO products (sku, name, category, quantity, reorder_level, price) VALUES
('ELEC-101', 'Wireless Mouse', 'Electronics', 24, 5, 650.00),
('GROC-204', 'Organic Coffee Beans (1kg)', 'Groceries', 3, 5, 950.00),
('STAT-309', 'A4 Printer Paper Rim', 'Stationery', 40, 10, 280.00),
('ELEC-105', 'USB-C Hub Adapter', 'Electronics', 4, 5, 1450.00);
