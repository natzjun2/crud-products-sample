-- Simple PHP CRUD by Jonathan
CREATE DATABASE IF NOT EXISTS db_products_sample;
USE db_products_sample;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_name VARCHAR(150) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    quantity INT NOT NULL DEFAULT 0,
    description TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

DELETE FROM users WHERE username = 'admin';
INSERT INTO users (name, username, password)
VALUES (
    'Administrator',
    'admin',
    '$2y$12$N1tOB16tzL1H13sZeqHR.uYc4szXRs9JZAiKoLr8JOqhFOzguwLPa'
);

INSERT INTO products (product_name, price, quantity, description)
VALUES
('Sample Product 1', 100.00, 10, 'This is a sample product.'),
('Sample Product 2', 250.00, 5, 'Another sample product.')
ON DUPLICATE KEY UPDATE product_name = product_name;
