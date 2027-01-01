CREATE DATABASE shop_api;
USE shop_api;

CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    quantity INT NOT NULL
);

ALTER TABLE products ADD category VARCHAR(50);

INSERT INTO products (id, name, price, quantity, category) VALUES
    (1, 'Rice 5kg', 7.00, 40, 'Food'),
    (2, 'Sugar 1kg', 1.25, 60, 'Food'),
    (3, 'Soap', 4.00, 3, 'Cleaning'),
    (4, 'Tea', 2.50, 30, ''),
    (5, 'Milk', 1.20, 15, '');
