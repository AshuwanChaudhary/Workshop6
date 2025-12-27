<!DOCTYPE html>
<html>
<head>
    <title>Library Management System</title>
    <style>
        body { font-family: Arial; margin: 20px; }
        .container { width: 80%; margin: auto; }
        .form-section, .view-section { margin: 20px 0; padding: 20px; border: 1px solid #ccc; }
        input, select, button { padding: 8px; margin: 5px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ccc; padding: 10px; text-align: left; }
        th { background-color: #f2f2f2; }
        .delete-btn { background-color: #ff4444; color: white; border: none; padding: 5px 10px; cursor: pointer; }
        .search-form { margin: 10px 0; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Library Management System</h1>
        
        <!-- Add Book Form -->
        <div class="form-section">
            <h2>Add New Book</h2>
            <form action="add_book.php" method="post">
                <input type="text" name="title" placeholder="Book Title" required>
                <input type="text" name="author" placeholder="Author" required>
                <input type="text" name="category" placeholder="Category" required>
                <input type="number" name="quantity" placeholder="Quantity" required>
                <button type="submit">Add Book</button>
            </form>
        </div>
        
        <!-- Search by Category -->
        <div class="search-section">
            <h2>Search Books by Category</h2>
            <form action="index.php" method="get" class="search-form">
                <select name="category">
                    <option value="">All Categories</option>
                    <?php
                    include 'db.php';
                    $cat_query = "SELECT DISTINCT category FROM books";
                    $cat_result = mysqli_query($conn, $cat_query);
                    while($cat = mysqli_fetch_assoc($cat_result)) {
                        echo "<option value='{$cat['category']}'>{$cat['category']}</option>";
                    }
                    ?>
                </select>
                <button type="submit">Search</button>
            </form>
        </div>
        
        <!-- View Books -->
        <div class="view-section">
            <h2>Book List</h2>
            <?php
            include 'db.php';
            
            // Handle category filter
            $where = "";
            if(isset($_GET['category']) && !empty($_GET['category'])) {
                $category = mysqli_real_escape_string($conn, $_GET['category']);
                $where = "WHERE category = '$category'";
            }
            
            $sql = "SELECT * FROM books $where ORDER BY book_id DESC";
            $result = mysqli_query($conn, $sql);
            
            if(mysqli_num_rows($result) > 0) {
                echo "<table>";
                echo "<tr><th>ID</th><th>Title</th><th>Author</th><th>Category</th><th>Quantity</th><th>Action</th></tr>";
                
                while($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>";
                    echo "<td>{$row['book_id']}</td>";
                    echo "<td>{$row['title']}</td>";
                    echo "<td>{$row['author']}</td>";
                    echo "<td>{$row['category']}</td>";
                    echo "<td>{$row['quantity']}</td>";
                    echo "<td>
                            <form action='delete_book.php' method='post' style='display:inline;'>
                                <input type='hidden' name='book_id' value='{$row['book_id']}'>
                                <button type='submit' class='delete-btn'>Delete</button>
                            </form>
                          </td>";
                    echo "</tr>";
                }
                echo "</table>";
            } else {
                echo "<p>No books found.</p>";
            }
            ?>
        </div>
    </div>
</body>
</html>