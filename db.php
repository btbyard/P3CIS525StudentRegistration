
<?php
// Database connection settings for XAMPP local MySQL
$host = 'brad-byard-cis525.ck9o6cu64qjp.us-east-1.rds.amazonaws.com';
$db   = 'webtech_registration';
$user = 'P3';
$pass = 'CIS525*2025*';

try {
    // Create PDO connection to MySQL database
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
    // Set PDO to throw exceptions on error for easier debugging
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    // If connection fails, show error and stop script
    die("Database connection failed: " . $e->getMessage());
}
?>
