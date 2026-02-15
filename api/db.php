<?php
// config.php - Database Connection File

// Database credentials
$host = 'localhost';        // Server name (XAMPP uses localhost)
$username = 'root';         // Default XAMPP MySQL username
$password = '';             // Default XAMPP has no password (empty)
$database = 'women_safety';  // Your database name

// Create connection
$conn = new mysqli($host, $username, $password, $database);

// Check if connection is successful
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set character encoding to support all languages
$conn->set_charset("utf8mb4");

// Optional: Uncomment below line to see success message during testing
 //echo "Connected successfully!";
?>