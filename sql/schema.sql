CREATE DATABASE IF NOT EXISTS computer_listing CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE computer_listing;

CREATE TABLE IF NOT EXISTS computers (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    type ENUM('new', 'used', 'refurbished') NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    processor VARCHAR(255) NOT NULL,
    ram VARCHAR(100) NOT NULL,
    screen VARCHAR(100) NOT NULL,
    storage VARCHAR(100) NOT NULL,
    gpu VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO computers (type, price, processor, ram, screen, storage, gpu) VALUES
('new', 1299.00, 'Intel Core i7-13620H', '16GB DDR5', '15.6" Full HD', '512GB SSD', 'NVIDIA RTX 4060'),
('used', 649.00, 'Apple M1', '8GB Unified Memory', '13.3" Retina', '256GB SSD', 'Integrated 7-core GPU'),
('refurbished', 899.00, 'AMD Ryzen 7 5800H', '16GB DDR4', '14" QHD', '1TB SSD', 'NVIDIA RTX 3060');
