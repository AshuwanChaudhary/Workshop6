<?php
// File: add_book.php
// Add new books to database

include 'db.php';

// Check if form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $author = $_POST['author'];
    $category = $_POST['category'];
    $quantity = $_POST['quantity'];

    // Prevent SQL injection
    $title = mysqli_real_escape_string($conn, $title);
    $author = mysqli_real_escape_string($conn, $author);
    $category = mysqli_real_escape_string($conn, $category);
    $quantity = mysqli_real_escape_string($conn, $quantity);

    $sql = "INSERT INTO books (title, author, category, quantity) 
            VALUES ('$title', '$author', '$category', '$quantity')";

    if (mysqli_query($conn, $sql)) {
        echo "<div class='message'>Book added successfully!</div>";
    } else {
        echo "<div class='error'>Error: " . mysqli_error($conn) . "</div>";
    }
    
    header("refresh:2; url=index.html");
    exit;
} else {
    echo "<div class='error'>No data submitted.</div>";
    header("refresh:2; url=index.html");
    exit;
}
?>