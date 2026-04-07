<?php
// Database Configuration
$host = 'localhost';
$dbname = 'civiclink_db';
$username = 'root'; // Default XAMPP username
$password = '';     // Default XAMPP password

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // Success header for debugging (optional)
    // header('X-Database-Status: Connected');
} catch (PDOException $e) {
    die("Database Connection Failed: " . $e->getMessage());
}
?>
