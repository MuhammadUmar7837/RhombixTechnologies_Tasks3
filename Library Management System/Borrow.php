<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'user') {
    header("Location: index.php");
    exit();
}

require_once 'db.php';

$user_id = $_SESSION['user_id'];
$message = '';

if (isset($_GET['book_id'])) {
    $book_id = intval($_GET['book_id']);
    
    // Check if book exists and is available
    $book_query = "SELECT * FROM books WHERE id = $book_id AND available_quantity > 0";
    $book_result = mysqli_query($conn, $book_query);
    
    if (mysqli_num_rows($book_result) == 1) {
        // Check if user already has a pending or approved request for this book
        $check_query = "SELECT * FROM transactions 
                        WHERE user_id = $user_id 
                        AND book_id = $book_id 
                        AND (status = 'pending' OR status = 'approved')";
        $check_result = mysqli_query($conn, $check_query);
        
        if (mysqli_num_rows($check_result) > 0) {
            $_SESSION['error_msg'] = "You already have a pending or active request for this book!";
        } else {
            // Create a borrow request
            $borrow_query = "INSERT INTO transactions (user_id, book_id, status) 
                            VALUES ($user_id, $book_id, 'pending')";
            
            if (mysqli_query($conn, $borrow_query)) {
                $_SESSION['success_msg'] = "Book request submitted successfully! Waiting for admin approval.";
            } else {
                $_SESSION['error_msg'] = "Failed to submit request. Please try again.";
            }
        }
    } else {
        $_SESSION['error_msg'] = "Book not available!";
    }
} else {
    $_SESSION['error_msg'] = "Invalid request!";
}

header("Location: dashboard.php");
exit();
?>