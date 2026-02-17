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
    
    // Update transaction status to rejected
    $reject_query = "UPDATE transactions 
                    SET status = 'rejected' 
                    WHERE id = $transaction_id AND status = 'pending'";
    
    if (mysqli_query($conn, $reject_query)) {
        $_SESSION['success_msg'] = "Book request rejected!";
    } else {
        $_SESSION['error_msg'] = "Failed to reject request!";
    }
} else {
    $_SESSION['error_msg'] = "Invalid request!";
}

header("Location: admin_dashboard.php");
exit();
?>