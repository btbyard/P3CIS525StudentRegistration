
<?php
// Database connection settings for XAMPP local MySQL
$host = 'localhost';
$db   = 'webtech_registration';
$user = 'P3';
$pass = 'P3';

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
