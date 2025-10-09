-- Create the database
CREATE DATABASE IF NOT EXISTS kapsalon_db;
USE kapsalon_db;

DROP TABLE IF EXISTS reservations;
DROP TABLE IF EXISTS time_slots;
DROP TABLE IF EXISTS users;
DROP TABLE IF EXISTS user_sessions;

CREATE TABLE reservations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    service VARCHAR(50) NOT NULL,
    date DATE NOT NULL,
    time TIME NOT NULL,
    notes TEXT,
    status ENUM('pending', 'confirmed', 'cancelled') DEFAULT 'pending',
    cancellation_reason TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_datetime (date, time)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE time_slots (
    id INT AUTO_INCREMENT PRIMARY KEY,
    date DATE NOT NULL,
    time TIME NOT NULL,
    is_booked BOOLEAN DEFAULT 0,
    reservation_id INT,{82D854B2-F913-4EF3-BBF3-67004B9FF495}.png{82D854B2-F913-4EF3-BBF3-67004B9FF495}.png
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_datetime (date, time)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci; 

-- Create the services table
CREATE TABLE IF NOT EXISTS services (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    duration INT NOT NULL, -- Duration in minutes
    image_url VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Create the contact_messages table
CREATE TABLE IF NOT EXISTS contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    subject VARCHAR(200) NOT NULL,
    message TEXT NOT NULL,
    status ENUM('unread', 'read', 'replied') DEFAULT 'unread',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Staff table removed - owner works alone
-- Drop existing staff tables if they exist
DROP TABLE IF EXISTS working_hours;
DROP TABLE IF EXISTS staff;


-- Insert sample services
INSERT INTO services (name, description, price, duration, image_url) VALUES
('Haircut', 'Professional haircut service tailored to your style preferences', 25.00, 30, 'images/diensten.jpeg'),
('Hair Coloring', 'Full hair coloring service with premium products', 60.00, 90, 'images/diensten.jpeg'),
('Hair Styling', 'Professional styling for any occasion', 40.00, 45, 'images/diensten.jpeg'),
('Hair Treatment', 'Revitalizing treatments for healthy, beautiful hair', 45.00, 60, 'images/diensten.jpeg');

-- Staff data removed - owner works alone


-- Create indexes for better performance (if they don't exist)
CREATE INDEX IF NOT EXISTS idx_reservations_date ON reservations(date);
CREATE INDEX IF NOT EXISTS idx_reservations_status ON reservations(status);
CREATE INDEX IF NOT EXISTS idx_contact_messages_status ON contact_messages(status);
-- Staff indexes removed - owner works alone 

-- Vouchers table for one-time voucher codes
CREATE TABLE IF NOT EXISTS vouchers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(100) NOT NULL,
    code VARCHAR(32) NOT NULL UNIQUE,
    issued_for_count INT NOT NULL, -- e.g., 5, 10, 15
    issued_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    redeemed_at TIMESTAMP NULL,
    redeemed_reservation_id INT NULL,
    INDEX idx_vouchers_email (email),
    INDEX idx_vouchers_redeemed (redeemed_at)
);

-- Users table for login system
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    phone VARCHAR(20),
    role ENUM('admin', 'customer') DEFAULT 'customer',
    is_active BOOLEAN DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_users_email (email),
    INDEX idx_users_role (role)
);
-- Insert default admin user (password: admin123)
INSERT INTO users (email, password, first_name, last_name, role) VALUES
('admin@kapsalon.nl', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Admin', 'User', 'admin');

-- Create vouchers table for loyalty system
CREATE TABLE IF NOT EXISTS vouchers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL,
    email VARCHAR(100) NOT NULL,
    code VARCHAR(32) NOT NULL UNIQUE,
    issued_for_count INT NOT NULL,
    discount_percentage DECIMAL(5,2) DEFAULT 100.00,
    minimum_amount DECIMAL(10,2) DEFAULT 0.00,
    issued_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    expires_at TIMESTAMP NULL,
    is_active BOOLEAN DEFAULT 1,
    redeemed_at TIMESTAMP NULL,
    redeemed_reservation_id INT NULL,
    INDEX idx_vouchers_email (email),
    INDEX idx_vouchers_redeemed (redeemed_at),
    INDEX idx_vouchers_user_id (user_id),
    CONSTRAINT fk_vouchers_user_id FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

-- Update reservations table to link with users
ALTER TABLE reservations ADD COLUMN IF NOT EXISTS user_id INT NULL AFTER id;
ALTER TABLE reservations ADD CONSTRAINT IF NOT EXISTS fk_reservations_user_id FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL;
ALTER TABLE reservations ADD INDEX IF NOT EXISTS idx_reservations_user_id (user_id);

