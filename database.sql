-- Create Database
CREATE DATABASE IF NOT EXISTS simple_shop CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE simple_shop;

-- Table: products
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    description TEXT,
    image VARCHAR(255) DEFAULT 'default.jpg',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table: orders
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_name VARCHAR(255) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    address TEXT NOT NULL,
    total_price DECIMAL(10, 2) NOT NULL,
    order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table: order_items
CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_name VARCHAR(255) NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    quantity INT NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
);

-- Insert Dummy Data
INSERT INTO products (name, price, description, image) VALUES
('لابتوب ديل', 1500.00, 'لابتوب ديل بمعالج i7 ورام 16 جيجا', 'laptop.jpg'),
('ايفون 13', 3000.00, 'ايفون 13 برو ماكس 256 جيجا', 'iphone.jpg'),
('سماعة بلوتوث', 150.00, 'سماعة بلوتوث عالية الجودة', 'headphone.jpg'),
('ماوس لاسلكي', 50.00, 'ماوس لاسلكي مريح لليد', 'mouse.jpg'),
('كيبورد ميكانيكي', 200.00, 'كيبورد ميكانيكي للألعاب', 'keyboard.jpg');
