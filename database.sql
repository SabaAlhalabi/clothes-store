-- =============================================
-- Clothes Store Database
-- Created by: Saba Alhalabi
-- Date: 2022
-- =============================================

CREATE DATABASE IF NOT EXISTS clothes_store;
USE clothes_store;

-- Users table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Categories table
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL
);

-- Products table
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    image VARCHAR(255),
    category_id INT,
    size VARCHAR(20),
    color VARCHAR(30),
    stock INT DEFAULT 10,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id)
);

-- Cart table
CREATE TABLE cart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT DEFAULT 1,
    added_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (product_id) REFERENCES products(id)
);

-- Orders table
CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    total_price DECIMAL(10,2) NOT NULL,
    status VARCHAR(20) DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- Order items table
CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id),
    FOREIGN KEY (product_id) REFERENCES products(id)
);

-- =============================================
-- Sample Data
-- =============================================

INSERT INTO categories (name) VALUES 
('Dresses'), ('Tops'), ('Pants'), ('Jackets'), ('Accessories');

INSERT INTO products (name, description, price, image, category_id, size, color, stock) VALUES
('Floral Summer Dress', 'Light and breezy floral dress perfect for summer days.', 45.99, 'dress1.jpg', 1, 'M', 'Pink', 15),
('Elegant Evening Dress', 'A stunning evening dress for special occasions.', 89.99, 'dress2.jpg', 1, 'S', 'Black', 8),
('Casual White Dress', 'Simple and elegant white dress for everyday wear.', 35.00, 'dress3.jpg', 1, 'L', 'White', 20),
('Striped T-Shirt', 'Comfortable striped cotton t-shirt.', 18.99, 'top1.jpg', 2, 'M', 'Blue', 30),
('Silk Blouse', 'Elegant silk blouse suitable for office and casual wear.', 42.00, 'top2.jpg', 2, 'S', 'Cream', 12),
('Crop Top', 'Trendy crop top for casual outings.', 15.50, 'top3.jpg', 2, 'XS', 'Red', 25),
('High-Waist Jeans', 'Classic high-waist jeans with a modern fit.', 55.00, 'pants1.jpg', 3, 'M', 'Denim', 18),
('Wide-Leg Trousers', 'Comfortable wide-leg trousers for a chic look.', 48.00, 'pants2.jpg', 3, 'L', 'Beige', 10),
('Leather Jacket', 'Stylish faux leather jacket for any season.', 75.00, 'jacket1.jpg', 4, 'M', 'Black', 7),
('Denim Jacket', 'Classic denim jacket, a wardrobe staple.', 60.00, 'jacket2.jpg', 4, 'L', 'Denim', 14),
('Gold Necklace', 'Delicate gold-plated necklace.', 22.00, 'acc1.jpg', 5, 'One Size', 'Gold', 50),
('Leather Belt', 'Slim leather belt with gold buckle.', 19.99, 'acc2.jpg', 5, 'One Size', 'Brown', 35);

-- Sample user (password: 123456 - hashed with MD5 for simplicity)
INSERT INTO users (full_name, email, password) VALUES 
('Test User', 'test@test.com', MD5('123456'));
