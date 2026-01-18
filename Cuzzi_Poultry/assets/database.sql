-- Cuzzi Poultry Farm Database Schema

-- Create Database
CREATE DATABASE IF NOT EXISTS cuzzi_poultry;
USE cuzzi_poultry;

-- Users Table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(120) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(15) NOT NULL,
    role ENUM('customer', 'admin') DEFAULT 'customer',
    address_street VARCHAR(200),
    address_city VARCHAR(100),
    address_county VARCHAR(100),
    address_postal_code VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Products Table
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT NOT NULL,
    category ENUM('chicken', 'eggs', 'feeds', 'feeders') NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    unit VARCHAR(20) NOT NULL,
    stock INT NOT NULL DEFAULT 0,
    image VARCHAR(255) DEFAULT 'no-image.jpg',
    featured BOOLEAN DEFAULT FALSE,
    active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Orders Table
CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    status ENUM('pending', 'confirmed', 'processing', 'shipped', 'delivered', 'cancelled') DEFAULT 'pending',
    payment_status ENUM('pending', 'paid', 'failed') DEFAULT 'pending',
    payment_method ENUM('mpesa', 'cash') DEFAULT 'mpesa',
    total_amount DECIMAL(10,2) NOT NULL,
    order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    delivery_date TIMESTAMP NULL,
    notes TEXT,
    shipping_street VARCHAR(200) NOT NULL,
    shipping_city VARCHAR(100) NOT NULL,
    shipping_county VARCHAR(100) NOT NULL,
    shipping_postal_code VARCHAR(20),
    shipping_phone VARCHAR(15) NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- Order Items Table
CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    name VARCHAR(100) NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    unit VARCHAR(20) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id)
);

-- Cart Table
CREATE TABLE cart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNIQUE NOT NULL,
    total_amount DECIMAL(10,2) DEFAULT 0.00,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Cart Items Table
CREATE TABLE cart_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    cart_id INT NOT NULL,
    product_id INT NOT NULL,
    name VARCHAR(100) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    unit VARCHAR(20) NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    FOREIGN KEY (cart_id) REFERENCES cart(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id)
);

-- Insert Admin User
INSERT INTO users (name, email, password, phone, role, address_street, address_city, address_county, address_postal_code) 
VALUES ('Admin User', 'admin@cuzzi.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '254712345678', 'admin', '123 Farm Road', 'Nairobi', 'Nairobi', '00100');

-- Insert Sample Products
INSERT INTO products (name, description, category, price, unit, stock, featured, active) VALUES
('Broiler Chicken - Live', 'Healthy broiler chickens raised in clean conditions, perfect for meat production.', 'chicken', 450.00, 'piece', 50, TRUE, TRUE),
('Kienyeji Chicken - Live', 'Indigenous free-range chickens known for their tasty meat.', 'chicken', 650.00, 'piece', 30, TRUE, TRUE),
('Broiler Chicken - Dressed', 'Cleaned and dressed broiler chickens ready for cooking.', 'chicken', 550.00, 'piece', 25, FALSE, TRUE),
('Chicken Thighs - Pack', 'Fresh chicken thighs, perfect for grilling and frying.', 'chicken', 320.00, 'kg', 40, FALSE, TRUE),
('Chicken Breasts - Pack', 'Premium chicken breasts, lean and protein-rich.', 'chicken', 450.00, 'kg', 35, FALSE, TRUE),

('White Eggs - Tray', 'Fresh white eggs from healthy layers, rich in protein.', 'eggs', 280.00, 'dozen', 100, TRUE, TRUE),
('Brown Eggs - Tray', 'Nutritious brown eggs from free-range chickens.', 'eggs', 320.00, 'dozen', 80, TRUE, TRUE),
('Kienyeji Eggs - Tray', 'Traditional indigenous eggs with rich yellow yolks.', 'eggs', 380.00, 'dozen', 60, FALSE, TRUE),
('Quail Eggs - Pack', 'Nutritious quail eggs, perfect for healthy diets.', 'eggs', 150.00, 'dozen', 40, FALSE, TRUE),

('Broiler Starter Mash', 'High-quality starter feed for broiler chicks (0-4 weeks).', 'feeds', 2800.00, 'bag', 25, FALSE, TRUE),
('Broiler Finisher Mash', 'Nutrient-rich finisher feed for broiler chickens (5-8 weeks).', 'feeds', 2600.00, 'bag', 20, FALSE, TRUE),
('Layer Mash', 'Balanced feed for laying hens to ensure optimal egg production.', 'feeds', 2400.00, 'bag', 30, FALSE, TRUE),
('Kienyeji Feed', 'Specialized feed for indigenous chicken breeds.', 'feeds', 2200.00, 'bag', 15, FALSE, TRUE),

('Chicken Feeder - 5kg', 'Durable plastic feeder for 5kg capacity, suitable for small flocks.', 'feeders', 450.00, 'piece', 20, FALSE, TRUE),
('Chicken Waterer - 3L', 'Automatic waterer with 3-liter capacity, ensures clean water supply.', 'feeders', 380.00, 'piece', 25, FALSE, TRUE),
('Egg Tray - 30 Eggs', 'Plastic egg tray for safe storage and transport of 30 eggs.', 'feeders', 120.00, 'piece', 100, FALSE, TRUE),
('Heat Lamp - 250W', 'Infrared heat lamp for brooding chicks, provides consistent warmth.', 'feeders', 850.00, 'piece', 15, FALSE, TRUE),
('Thermometer - Digital', 'Digital thermometer for monitoring brooder temperature.', 'feeders', 650.00, 'piece', 30, FALSE, TRUE);

-- Insert Sample Customer
INSERT INTO users (name, email, password, phone, role, address_street, address_city, address_county, address_postal_code) 
VALUES ('John Customer', 'customer@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '254723456789', 'customer', '456 Customer Street', 'Nairobi', 'Nairobi', '00100');
