-- M-Pesa Transactions Table
CREATE TABLE mpesa_transactions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    checkout_request_id VARCHAR(100) NOT NULL,
    phone VARCHAR(15) NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    mpesa_receipt VARCHAR(50) DEFAULT NULL,
    status ENUM('pending', 'completed', 'failed') DEFAULT 'pending',
    error_message TEXT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    completed_at TIMESTAMP NULL,
    INDEX idx_checkout_request (checkout_request_id),
    INDEX idx_order (order_id)
);

-- Add payment_method column to orders table if not exists
ALTER TABLE orders ADD COLUMN payment_method VARCHAR(20) DEFAULT 'cash';
ALTER TABLE orders ADD COLUMN mpesa_transaction_id VARCHAR(100) DEFAULT NULL;
