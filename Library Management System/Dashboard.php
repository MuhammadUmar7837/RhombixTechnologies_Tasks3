<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'user') {
    header("Location: index.php");
    exit();
}

require_once 'db.php';

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'];

// Get all available books
$books_query = "SELECT * FROM books WHERE available_quantity > 0 ORDER BY title";
$books_result = mysqli_query($conn, $books_query);

// Get user's borrowing history
$history_query = "SELECT t.*, b.title, b.author, b.image 
                  FROM transactions t 
                  JOIN books b ON t.book_id = b.id 
                  WHERE t.user_id = $user_id 
                  ORDER BY t.borrow_date DESC";
$history_result = mysqli_query($conn, $history_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard - Library</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <h2>Library Management System</h2>
            <div class="nav-right">
                <span>Welcome, <?php echo htmlspecialchars($user_name); ?>!</span>
                <a href="logout.php" class="btn-logout">Logout</a>
            </div>
        </div>
    </nav>

    <div class="dashboard-container">
        <?php if (isset($_SESSION['success_msg'])): ?>
            <div class="success-message"><?php echo $_SESSION['success_msg']; unset($_SESSION['success_msg']); ?></div>
        <?php endif; ?>
        <?php if (isset($_SESSION['error_msg'])): ?>
            <div class="error-message"><?php echo $_SESSION['error_msg']; unset($_SESSION['error_msg']); ?></div>
        <?php endif; ?>
        
        <div class="dashboard-header">
            <h1>Available Books</h1>
        </div>

        <div class="books-grid">
            <?php while ($book = mysqli_fetch_assoc($books_result)): ?>
                <div class="book-card">
                    <img src="uploads/<?php echo htmlspecialchars($book['image']); ?>" alt="Book Cover">
                    <div class="book-info">
                        <h3><?php echo htmlspecialchars($book['title']); ?></h3>
                        <p class="author">by <?php echo htmlspecialchars($book['author']); ?></p>
                        <p class="quantity">Available: <?php echo $book['available_quantity']; ?></p>
                        <a href="borrow.php?book_id=<?php echo $book['id']; ?>" class="btn-borrow">Borrow Book</a>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>

        <div class="section-divider"></div>

        <div class="dashboard-header">
            <h1>My Borrowing History</h1>
        </div>

        <div class="history-table">
            <table>
                <thead>
                    <tr>
                        <th>Book Title</th>
                        <th>Author</th>
                        <th>Borrow Date</th>
                        <th>Return Date</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($history_result) > 0): ?>
                        <?php while ($transaction = mysqli_fetch_assoc($history_result)): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($transaction['title']); ?></td>
                                <td><?php echo htmlspecialchars($transaction['author']); ?></td>
                                <td><?php echo date('M d, Y h:i A', strtotime($transaction['borrow_date'])); ?></td>
                                <td>
                                    <?php 
                                    if ($transaction['return_date']) {
                                        echo date('M d, Y h:i A', strtotime($transaction['return_date']));
                                    } else {
                                        echo '-';
                                    }
                                    ?>
                                </td>
                                <td>
                                    <span class="status-badge status-<?php echo $transaction['status']; ?>">
                                        <?php echo ucfirst($transaction['status']); ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if ($transaction['status'] == 'approved' && !$transaction['return_date']): ?>
                                        <a href="return.php?transaction_id=<?php echo $transaction['id']; ?>" class="btn-return">Return Book</a>
                                    <?php else: ?>
                                        -
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" style="text-align: center;">No borrowing history found</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>