<?php
session_start();

// Check if admin is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: index.php");
    exit();
}

require_once 'db.php';

// Handle book deletion
if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);
    
    // Check if book has any transactions
    $check_query = "SELECT COUNT(*) as count FROM transactions WHERE book_id = $delete_id";
    $check_result = mysqli_query($conn, $check_query);
    $count = mysqli_fetch_assoc($check_result)['count'];
    
    if ($count > 0) {
        $_SESSION['error_msg'] = "Cannot delete book with existing transactions!";
    } else {
        $delete_query = "DELETE FROM books WHERE id = $delete_id";
        if (mysqli_query($conn, $delete_query)) {
            $_SESSION['success_msg'] = "Book deleted successfully!";
        } else {
            $_SESSION['error_msg'] = "Failed to delete book!";
        }
    }
    
    header("Location: view_books.php");
    exit();
}

// Get all books
$books_query = "SELECT * FROM books ORDER BY title";
$books_result = mysqli_query($conn, $books_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Books - Admin Panel</title>
    <link rel="stylesheet" href="style.css">
    <script>
        function confirmDelete(bookTitle) {
            return confirm("Are you sure you want to delete '" + bookTitle + "'?");
        }
    </script>
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <h2>Library Admin Panel</h2>
            <div class="nav-right">
                <a href="admin_dashboard.php" class="btn-back">← Back to Dashboard</a>
                <a href="logout.php" class="btn-logout">Logout</a>
            </div>
        </div>
    </nav>

    <div class="admin-container">
        <div class="section-header">
            <h1>All Books</h1>
            <a href="add_book.php" class="btn-action">+ Add New Book</a>
        </div>
        
        <?php if (isset($_SESSION['success_msg'])): ?>
            <div class="success-message"><?php echo $_SESSION['success_msg']; unset($_SESSION['success_msg']); ?></div>
        <?php endif; ?>
        <?php if (isset($_SESSION['error_msg'])): ?>
            <div class="error-message"><?php echo $_SESSION['error_msg']; unset($_SESSION['error_msg']); ?></div>
        <?php endif; ?>

        <table class="data-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Image</th>
                    <th>Title</th>
                    <th>Author</th>
                    <th>Total Quantity</th>
                    <th>Available</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (mysqli_num_rows($books_result) > 0): ?>
                    <?php while ($book = mysqli_fetch_assoc($books_result)): ?>
                        <tr>
                            <td><?php echo $book['id']; ?></td>
                            <td>
                                <img src="uploads/<?php echo htmlspecialchars($book['image']); ?>" 
                                     alt="Book Cover" class="table-book-img">
                            </td>
                            <td><?php echo htmlspecialchars($book['title']); ?></td>
                            <td><?php echo htmlspecialchars($book['author']); ?></td>
                            <td><?php echo $book['quantity']; ?></td>
                            <td><?php echo $book['available_quantity']; ?></td>
                            <td>
                                <a href="Edit_book.php?id=<?php echo $book['id']; ?>" class="btn-edit">Edit</a>
                                <a href="View_Books.php?delete_id=<?php echo $book['id']; ?>" 
                                   class="btn-delete" 
                                   onclick="return confirmDelete('<?php echo addslashes($book['title']); ?>')">Delete</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" style="text-align: center;">No books found</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>