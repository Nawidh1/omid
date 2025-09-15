-- Create the database
CREATE DATABASE IF NOT EXISTS kapsalon_db;
USE kapsalon_db;

-- Create the services table
CREATE TABLE IF NOT EXISTS services (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    duration INT NOT NULL, -- Duration in minutes
    image_url VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create the reservations table
CREATE TABLE IF NOT EXISTS reservations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    service VARCHAR(50) NOT NULL,
    appointment_date DATE NOT NULL,
    appointment_time TIME NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('pending', 'confirmed', 'cancelled') DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create the contact_messages table
CREATE TABLE IF NOT EXISTS contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    subject VARCHAR(200) NOT NULL,
    message TEXT NOT NULL,
    status ENUM('unread', 'read', 'replied') DEFAULT 'unread',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create the staff table
CREATE TABLE IF NOT EXISTS staff (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    role VARCHAR(50) NOT NULL,
    bio TEXT,
    image_url VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create the working_hours table
CREATE TABLE IF NOT EXISTS working_hours (
    id INT AUTO_INCREMENT PRIMARY KEY,
    staff_id INT,
    day_of_week TINYINT NOT NULL, -- 1 = Monday, 7 = Sunday
    start_time TIME NOT NULL,
    end_time TIME NOT NULL,
    FOREIGN KEY (staff_id) REFERENCES staff(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create the users table for admin panel
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    role ENUM('admin', 'staff') NOT NULL,
    last_login TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert sample services
INSERT INTO services (name, description, price, duration, image_url) VALUES
('Haircut', 'Professional haircut service tailored to your style preferences', 25.00, 30, 'images/haircut.jpg'),
('Hair Coloring', 'Full hair coloring service with premium products', 60.00, 90, 'images/coloring.jpg'),
('Hair Styling', 'Professional styling for any occasion', 40.00, 45, 'images/styling.jpg'),
('Hair Treatment', 'Revitalizing treatments for healthy, beautiful hair', 45.00, 60, 'images/treatment.jpg');

-- Insert sample staff members
INSERT INTO staff (name, email, phone, role, bio, image_url) VALUES
('John Smith', 'john@kapsalon.nl', '+31612345678', 'Senior Stylist', 'Over 10 years of experience in hair styling and coloring', 'images/staff/john.jpg'),
('Emma Davis', 'emma@kapsalon.nl', '+31623456789', 'Color Specialist', 'Specialized in modern coloring techniques and trends', 'images/staff/emma.jpg'),
('Michael Brown', 'michael@kapsalon.nl', '+31634567890', 'Junior Stylist', 'Passionate about creating unique styles for clients', 'images/staff/michael.jpg');

-- Insert working hours for staff
INSERT INTO working_hours (staff_id, day_of_week, start_time, end_time) VALUES
(1, 1, '09:00', '18:00'), -- Monday for John
(1, 2, '09:00', '18:00'), -- Tuesday for John
(1, 3, '09:00', '18:00'), -- Wednesday for John
(1, 4, '09:00', '18:00'), -- Thursday for John
(1, 5, '09:00', '18:00'), -- Friday for John
(1, 6, '09:00', '17:00'), -- Saturday for John
(2, 1, '09:00', '18:00'), -- Monday for Emma
(2, 2, '09:00', '18:00'), -- Tuesday for Emma
(2, 3, '09:00', '18:00'), -- Wednesday for Emma
(2, 4, '09:00', '18:00'), -- Thursday for Emma
(2, 5, '09:00', '18:00'), -- Friday for Emma
(2, 6, '09:00', '17:00'), -- Saturday for Emma
(3, 1, '09:00', '18:00'), -- Monday for Michael
(3, 2, '09:00', '18:00'), -- Tuesday for Michael
(3, 3, '09:00', '18:00'), -- Wednesday for Michael
(3, 4, '09:00', '18:00'), -- Thursday for Michael
(3, 5, '09:00', '18:00'), -- Friday for Michael
(3, 6, '09:00', '17:00'); -- Saturday for Michael

-- Create admin user (password: password)
INSERT INTO users (username, password, email, role) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin@kapsalon.nl', 'admin');

-- Create indexes for better performance
CREATE INDEX idx_reservations_date ON reservations(appointment_date);
CREATE INDEX idx_reservations_status ON reservations(status);
CREATE INDEX idx_contact_messages_status ON contact_messages(status);
CREATE INDEX idx_working_hours_staff ON working_hours(staff_id, day_of_week); 