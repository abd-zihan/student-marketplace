USE student_marketplace_test;
-- Back up your existing database first. This does not drop tables or records.
CREATE TABLE IF NOT EXISTS sm_payment_numbers (
 seller_id INT PRIMARY KEY, bkash VARCHAR(11) NOT NULL DEFAULT '', nagad VARCHAR(11) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS sm_orders (
 id INT AUTO_INCREMENT PRIMARY KEY, buyer_id INT NOT NULL, seller_id INT NOT NULL,
 total DECIMAL(15,2) NOT NULL, method VARCHAR(10) NOT NULL, payment_number VARCHAR(11) NOT NULL,
 transaction_id VARCHAR(40) NOT NULL, status ENUM('pending','verified','rejected','completed') NOT NULL DEFAULT 'pending',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, UNIQUE KEY unique_payment (method,payment_number,transaction_id),
 INDEX (buyer_id), INDEX (seller_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS sm_order_items (
 id INT AUTO_INCREMENT PRIMARY KEY, order_id INT NOT NULL, product_id INT NOT NULL,
 name VARCHAR(100) NOT NULL, price DECIMAL(12,2) NOT NULL, quantity INT NOT NULL,
 INDEX (order_id), INDEX (product_id), FOREIGN KEY (order_id) REFERENCES sm_orders(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS sm_verifications (
 user_id INT PRIMARY KEY, institution VARCHAR(150) NOT NULL, student_id VARCHAR(80) NOT NULL,
 document VARCHAR(100) NOT NULL, status ENUM('pending','approved','rejected') NOT NULL DEFAULT 'pending',
 submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS sm_reports (
 id INT AUTO_INCREMENT PRIMARY KEY, buyer_id INT NOT NULL, product_id INT NOT NULL,
 reason VARCHAR(255) NOT NULL, status ENUM('pending','reviewed') NOT NULL DEFAULT 'pending',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
ALTER TABLE sm_orders ADD COLUMN IF NOT EXISTS delivery_location VARCHAR(255) NULL;
-- This update publishes all pending listings. Rejected listings remain hidden.
UPDATE products SET status='approved' WHERE status='pending';
