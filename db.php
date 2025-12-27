<?php
// File: db.php
// Database connection file

$host = 'localhost';
$user = 'root';
$password = '';  // Leave empty for XAMPP
$database = 'library_db';

// Connect to MySQL
$conn = mysqli_connect($host, $user, $password);

// Check connection
if (!$conn) {
    die("MySQL Connection failed: " . mysqli_connect_error());
}

// Select the database
$db_select = mysqli_select_db($conn, $database);

// Check if database was selected
if (!$db_select) {
    // Try to create the database if it doesn't exist
    $create_db = "CREATE DATABASE IF NOT EXISTS $database";
    
    if (mysqli_query($conn, $create_db)) {
        // Select the database again
        mysqli_select_db($conn, $database);
        
        // Create the table
        $create_table = "CREATE TABLE IF NOT EXISTS books (
            book_id INT AUTO_INCREMENT PRIMARY KEY,
            title VARCHAR(150),
            author VARCHAR(100),
            category VARCHAR(50),
            quantity INT
        )";
        
        mysqli_query($conn, $create_table);
    } else {
        die("Error creating database: " . mysqli_error($conn));
    }
}
?>