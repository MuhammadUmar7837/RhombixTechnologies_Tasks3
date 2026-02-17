<?php
session_start();

// Check if admin is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: index.php");
    exit();
}

require_once 'db.php';

if (isset($_GET['id'])) {
    $transaction_id = intval($_GET['id']);
    $admin_id = $_SESSION['user_id'];
    
    // Get transaction details
    $trans_query = "SELECT t.*, b.available_quantity 
                    FROM transactions t 
                    JOIN books b ON t.book_id = b.id 
                    WHERE t.id = $transaction_id AND t.status = 'pending'";
    $trans_result = mysqli_query($conn, $trans_query);
    
    if (mysqli_num_rows($trans_result) == 1) {
        $transaction = mysqli_fetch_assoc($trans_result);
        
        // Check if book is still available
        if ($transaction['available_quantity'] > 0) {
            // Approve the request
            $approve_query = "UPDATE transactions 
                             SET status = 'approved', approved_by = $admin_id 
                             WHERE id = $transaction_id";
            
            if (mysqli_query($conn, $approve_query)) {
                // Decrease available quantity
                $book_id = $transaction['book_id'];
                $update_book = "UPDATE books 
                               SET available_quantity = available_quantity - 1 
                               WHERE id = $book_id";
                mysqli_query($conn, $update_book);
                
                $_SESSION['success_msg'] = "Book request approved successfully!";
            } else {
                $_SESSION['error_msg'] = "Failed to approve request!";
            }
        } else {
            $_SESSION['error_msg'] = "Book is not available anymore!";
        }
    } else {
        $_SESSION['error_msg'] = "Invalid request!";
    }
} else {
    $_SESSION['error_msg'] = "Invalid request!";
}

header("Location: admin_dashboard.php");
exit();
?>