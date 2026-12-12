-- Run this ONLY if you already imported the previous BlueCoat schema.

USE bluecoat_painting;

CREATE TABLE IF NOT EXISTS customers (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    email VARCHAR(190) NOT NULL UNIQUE,
    phone VARCHAR(60) DEFAULT NULL,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

ALTER TABLE bookings ADD COLUMN customer_id INT UNSIGNED NULL AFTER id;
ALTER TABLE messages ADD COLUMN customer_id INT UNSIGNED NULL AFTER id;

-- Existing requests/messages were submitted before customer accounts existed.
-- Keep them visible to the administrator. New rows created by registered users
-- will be connected to a customer account. Make the new columns nullable so
-- old records remain intact.

ALTER TABLE bookings ADD INDEX idx_bookings_customer_id (customer_id);
ALTER TABLE messages ADD INDEX idx_messages_customer_id (customer_id);
