CREATE DATABASE IF NOT EXISTS antigravity;
USE antigravity;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    role ENUM('buyer', 'seller') NOT NULL,
    location VARCHAR(255) NULL -- For simple demo logic
);

CREATE TABLE IF NOT EXISTS requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    buyer_id INT NOT NULL,
    item_name VARCHAR(255) NOT NULL,
    max_price DECIMAL(10,2) NULL,
    max_time INT NULL, -- In minutes
    status ENUM('open', 'closed') DEFAULT 'open',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (buyer_id) REFERENCES users(id)
);

CREATE TABLE IF NOT EXISTS bids (
    id INT AUTO_INCREMENT PRIMARY KEY,
    request_id INT NOT NULL,
    seller_id INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    delivery_time INT NOT NULL, -- In minutes
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (request_id) REFERENCES requests(id),
    FOREIGN KEY (seller_id) REFERENCES users(id)
);

-- Seed Data
INSERT INTO users (name, role) VALUES ('Buyer 1', 'buyer');
INSERT INTO users (name, role) VALUES ('Padang A', 'seller');
INSERT INTO users (name, role) VALUES ('Padang X', 'seller');
INSERT INTO users (name, role) VALUES ('Warteg B', 'seller');
