<?php
// config/database.php

$host = 'localhost';
$dbname = 'agro_connect';
$username = 'root';  // Change to your MySQL username
$password = '';      // Change to your MySQL password

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    
    // Optional: Uncomment to check connection
    // echo "Connected successfully";
    
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

// Start session for user login
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>