<?php
session_start();

// Check if admin is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: index.php");
    exit();
}

require_once 'db.php';

$success = '';
$error = '';

// Get book ID
if (!isset($_GET['id'])) {
    header("Location: view_books.php");
    exit();
}

$book_id = intval($_GET['id']);

// Fetch book details
$book_query = "SELECT * FROM books WHERE id = $book_id";
$book_result = mysqli_query($conn, $book_query);

if (mysqli_num_rows($book_result) == 0) {
    header("Location: view_books.php");
    exit();
}

$book = mysqli_fetch_assoc($book_result);

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $author = mysqli_real_escape_string($conn, $_POST['author']);
    $quantity = intval($_POST['quantity']);
    
    // Calculate new available quantity
    $borrowed = $book['quantity'] - $book['available_quantity'];
    $new_available = $quantity - $borrowed;
    
    if ($new_available < 0) {
        $error = "Cannot reduce quantity below borrowed books count!";
    } else {
        $image_name = $book['image'];
        
        // Handle new image upload
        if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
            $allowed_types = ['image/jpeg', 'image/png', 'image/jpg'];
            $file_type = $_FILES['image']['type'];
            
            if (in_array($file_type, $allowed_types)) {
                $file_extension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
                $image_name = time() . '_' . uniqid() . '.' . $file_extension;
                $upload_path = 'uploads/' . $image_name;
                
                if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)) {
                    // Delete old image if it's not the default
                    if ($book['image'] != 'default_book.jpg' && file_exists('uploads/' . $book['image'])) {
                        unlink('uploads/' . $book['image']);
                    }
                } else {
                    $image_name = $book['image'];
                }
            }
        }
        
        // Update book
        $update_query = "UPDATE books 
                        SET title = '$title', 
                            author = '$author', 
                            image = '$image_name', 
                            quantity = $quantity,
                            available_quantity = $new_available
                        WHERE id = $book_id";
        
        if (mysqli_query($conn, $update_query)) {
            $success = "Book updated successfully!";
            // Refresh book data
            $book_result = mysqli_query($conn, $book_query);
            $book = mysqli_fetch_assoc($book_result);
        } else {
            $error = "Failed to update book!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Book - Admin Panel</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <h2>Library Admin Panel</h2>
            <div class="nav-right">
                <a href="view_books.php" class="btn-back">← Back to Books</a>
                <a href="logout.php" class="btn-logout">Logout</a>
            </div>
        </div>
    </nav>

    <div class="form-container">
        <div class="form-box">
            <h1>Edit Book</h1>
            
            <?php if ($error): ?>
                <div class="error-message"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="success-message"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <form method="POST" action="" enctype="multipart/form-data">
                <div class="form-group">
                    <label>Current Image:</label>
                    <img src="uploads/<?php echo htmlspecialchars($book['image']); ?>" 
                         alt="Current Book Cover" class="preview-image">
                </div>
                
                <div class="form-group">
                    <label for="title">Book Title:</label>
                    <input type="text" id="title" name="title" required 
                           value="<?php echo htmlspecialchars($book['title']); ?>">
                </div>
                
                <div class="form-group">
                    <label for="author">Author Name:</label>
                    <input type="text" id="author" name="author" required 
                           value="<?php echo htmlspecialchars($book['author']); ?>">
                </div>
                
                <div class="form-group">
                    <label for="quantity">Quantity:</label>
                    <input type="number" id="quantity" name="quantity" min="<?php echo $book['quantity'] - $book['available_quantity']; ?>" 
                           value="<?php echo $book['quantity']; ?>" required>
                    <small>Currently borrowed: <?php echo $book['quantity'] - $book['available_quantity']; ?></small>
                </div>
                
                <div class="form-group">
                    <label for="image">Update Book Cover (Optional):</label>
                    <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/jpg">
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn-primary">Update Book</button>
                    <a href="view_books.php" class="btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>