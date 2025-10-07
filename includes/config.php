<?php
// Database configuration
define('DB_HOST', 'localhost');     // Default XAMPP MySQL host
define('DB_NAME', 'kapsalon_db');   // Your database name
define('DB_USER', 'root');          // Default XAMPP MySQL username
define('DB_PASS', '');              // Default XAMPP MySQL password (empty by default)

// Email configuration
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_USERNAME', 'snhhaidari@gmail.com'); // Your Gmail address
define('SMTP_PASSWORD', 'gvzh oaiy ewdf cecv'); // Your Gmail app password
define('SMTP_PORT', 587);
define('SMTP_SECURE', 'tls');
define('SMTP_FROM_NAME', 'KapperOmid');
define('ADMIN_EMAIL', 'snhhaidari@gmail.com'); // Email where you want to receive notifications

// Fallback email configuration
define('FALLBACK_EMAIL', 'snhhaidari@gmail.com');
define('FALLBACK_FROM_NAME', 'KapperOmid');

// Website configuration
define('SITE_URL', 'http://localhost/omid'); // Local development URL
define('SALON_PHONE', '+31 6 1234 5678'); // Salon phone number
?> 