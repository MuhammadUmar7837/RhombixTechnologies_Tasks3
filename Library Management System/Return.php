<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'user') {
    header("Location: index.php");
    exit();
}

require_once 'db.php';

$user_id = $_SESSION['user_id'];

if (isset($_GET['transaction_id'])) {
    $transaction_id = intval($_GET['transaction_id']);
    
    // Verify that this transaction belongs to the user and is approved
    $check_query = "SELECT * FROM transactions 
                    WHERE id = $transaction_id 
                    AND user_id = $user_id 
                    AND status = 'approved' 
                    AND return_date IS NULL";
    $check_result = mysqli_query($conn, $check_query);
    
    if (mysqli_num_rows($check_result) == 1) {
        $transaction = mysqli_fetch_assoc($check_result);
        $book_id = $transaction['book_id'];
        
        // Update transaction with return date
        $return_query = "UPDATE transactions 
                        SET return_date = NOW(), status = 'returned' 
                        WHERE id = $transaction_id";
        
        if (mysqli_query($conn, $return_query)) {
            // Increase available quantity of the book
            $update_book = "UPDATE books 
                           SET available_quantity = available_quantity + 1 
                           WHERE id = $book_id";
            mysqli_query($conn, $update_book);
            
            $_SESSION['success_msg'] = "Book returned successfully!";
        } else {
            $_SESSION['error_msg'] = "Failed to return book. Please try again.";
        }
    } else {
        $_SESSION['error_msg'] = "Invalid return request!";
    }
} else {
    $_SESSION['error_msg'] = "Invalid request!";
}

header("Location: dashboard.php");
exit();
?>