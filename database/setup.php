<?php
// Basic error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

try {
    // First connect without database name
    $pdo = new PDO(
        "mysql:host=localhost",
        "root",
        "",
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );

    // Create database if not exists
    $pdo->exec("CREATE DATABASE IF NOT EXISTS kapsalon_db");
    echo "Database created successfully<br>";

    // Use the database
    $pdo->exec("USE kapsalon_db");

    // Create tables
    $sql = file_get_contents(__DIR__ . '/setup.sql');
    $pdo->exec($sql);
    echo "Tables created successfully<br>";

    echo "Database setup completed successfully!";

} catch(PDOException $e) {
    die("Setup Error: " . $e->getMessage());
}
?> 