<?php
include 'db.php';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $book_id = intval($_POST['book_id']);
    
    $sql = "DELETE FROM books WHERE book_id = $book_id";
    
    if(mysqli_query($conn, $sql)) {
        header("Location: index.php?message=Book deleted successfully");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>