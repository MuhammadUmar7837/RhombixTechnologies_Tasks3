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

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $author = mysqli_real_escape_string($conn, $_POST['author']);
    $quantity = intval($_POST['quantity']);
    
    // Handle image upload
    $image_name = 'default_book.jpg';
    
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $allowed_types = ['image/jpeg', 'image/png', 'image/jpg'];
        $file_type = $_FILES['image']['type'];
        
        if (in_array($file_type, $allowed_types)) {
            $file_extension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $image_name = time() . '_' . uniqid() . '.' . $file_extension;
            $upload_path = 'uploads/' . $image_name;
            
            // Create uploads directory if it doesn't exist
            if (!file_exists('uploads')) {
                mkdir('uploads', 0777, true);
            }
            
            if (!move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)) {
                $error = "Failed to upload image!";
                $image_name = 'default_book.jpg';
            }
        } else {
            $error = "Invalid image format! Only JPG and PNG allowed.";
        }
    }
    
    if (empty($error)) {
        // Insert book into database
        $insert_query = "INSERT INTO books (title, author, image, quantity, available_quantity) 
                        VALUES ('$title', '$author', '$image_name', $quantity, $quantity)";
        
        if (mysqli_query($conn, $insert_query)) {
            $success = "Book added successfully!";
        } else {
            $error = "Failed to add book. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Book - Admin Panel</title>
    <link rel="stylesheet" href="style.css">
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

    <div class="form-container">
        <div class="form-box">
            <h1>Add New Book</h1>
            
            <?php if ($error): ?>
                <div class="error-message"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="success-message"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <form method="POST" action="" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="title">Book Title:</label>
                    <input type="text" id="title" name="title" required placeholder="Enter book title">
                </div>
                
                <div class="form-group">
                    <label for="author">Author Name:</label>
                    <input type="text" id="author" name="author" required placeholder="Enter author name">
                </div>
                
                <div class="form-group">
                    <label for="quantity">Quantity:</label>
                    <input type="number" id="quantity" name="quantity" min="1" value="1" required>
                </div>
                
                <div class="form-group">
                    <label for="image">Book Cover Image:</label>
                    <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/jpg">
                    <small>Allowed formats: JPG, PNG (Optional)</small>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn-primary">Add Book</button>
                    <a href="admin_dashboard.php" class="btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>