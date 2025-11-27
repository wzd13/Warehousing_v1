-- Create database
CREATE DATABASE IF NOT EXISTS warehouse_db;
USE warehouse_db;

-- Users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('admin', 'user') NOT NULL DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Items table
CREATE TABLE IF NOT EXISTS items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    item_code VARCHAR(50) UNIQUE NOT NULL,
    item_name VARCHAR(255) NOT NULL,
    category VARCHAR(100),
    location VARCHAR(100),
    quantity INT NOT NULL DEFAULT 0,
    unit VARCHAR(20) DEFAULT 'pcs',
    reorder_level INT DEFAULT 10,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Stock movements table
CREATE TABLE IF NOT EXISTS stock_movements (
    id INT AUTO_INCREMENT PRIMARY KEY,
    item_id INT NOT NULL,
    movement_type ENUM('IN', 'OUT') NOT NULL,
    quantity INT NOT NULL,
    date DATE NOT NULL,
    reference_note TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (item_id) REFERENCES items(id) ON DELETE CASCADE
);

-- Insert default admin user (password: admin123)
-- Password hash for 'admin123' using password_hash()
INSERT INTO users (username, password_hash, role) VALUES
('admin', '$2y$10$BeropanO1mcGfFlpP3ShpummgEweWcVjGkYu1c9WpTc2xgGsuOF0.', 'admin'),
('user', '$2y$10$BeropanO1mcGfFlpP3ShpummgEweWcVjGkYu1c9WpTc2xgGsuOF0.', 'user');

-- Insert sample items
INSERT INTO items (item_code, item_name, category, location, quantity, unit, reorder_level) VALUES
('ITEM001', 'Laptop Computer', 'Electronics', 'A1-B2', 25, 'pcs', 5),
('ITEM002', 'Office Chair', 'Furniture', 'B3-C1', 8, 'pcs', 10),
('ITEM003', 'Printer Paper', 'Office Supplies', 'C2-D1', 50, 'boxes', 20),
('ITEM004', 'Desk Lamp', 'Furniture', 'A2-B1', 3, 'pcs', 5),
('ITEM005', 'USB Cable', 'Electronics', 'D3-E1', 100, 'pcs', 30);

