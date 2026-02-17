<?php
session_start();

// Check if admin is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: index.php");
    exit();
}

require_once 'db.php';

$admin_name = $_SESSION['user_name'];

// Get statistics
$total_books_query = "SELECT COUNT(*) as total FROM books";
$total_books_result = mysqli_query($conn, $total_books_query);
$total_books = mysqli_fetch_assoc($total_books_result)['total'];

$total_users_query = "SELECT COUNT(*) as total FROM users WHERE role = 'user'";
$total_users_result = mysqli_query($conn, $total_users_query);
$total_users = mysqli_fetch_assoc($total_users_result)['total'];

$pending_requests_query = "SELECT COUNT(*) as total FROM transactions WHERE status = 'pending'";
$pending_requests_result = mysqli_query($conn, $pending_requests_query);
$pending_requests = mysqli_fetch_assoc($pending_requests_result)['total'];

$active_borrows_query = "SELECT COUNT(*) as total FROM transactions WHERE status = 'approved' AND return_date IS NULL";
$active_borrows_result = mysqli_query($conn, $active_borrows_query);
$active_borrows = mysqli_fetch_assoc($active_borrows_result)['total'];

// Get all pending borrow requests
$requests_query = "SELECT t.*, u.name as user_name, u.email, b.title, b.author 
                   FROM transactions t 
                   JOIN users u ON t.user_id = u.id 
                   JOIN books b ON t.book_id = b.id 
                   WHERE t.status = 'pending' 
                   ORDER BY t.borrow_date DESC";
$requests_result = mysqli_query($conn, $requests_query);

// Get all books
$books_query = "SELECT * FROM books ORDER BY title";
$books_result = mysqli_query($conn, $books_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Library</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <h2>Library Admin Panel</h2>
            <div class="nav-right">
                <span>Welcome, <?php echo htmlspecialchars($admin_name); ?>!</span>
                <a href="logout.php" class="btn-logout">Logout</a>
            </div>
        </div>
    </nav>

    <div class="admin-container">
        <!-- Statistics Cards -->
        <div class="stats-grid">
            <div class="stat-card">
                <h3>Total Books</h3>
                <p class="stat-number"><?php echo $total_books; ?></p>
            </div>
            <div class="stat-card">
                <h3>Total Users</h3>
                <p class="stat-number"><?php echo $total_users; ?></p>
            </div>
            <div class="stat-card">
                <h3>Pending Requests</h3>
                <p class="stat-number"><?php echo $pending_requests; ?></p>
            </div>
            <div class="stat-card">
                <h3>Active Borrows</h3>
                <p class="stat-number"><?php echo $active_borrows; ?></p>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="quick-actions">
            <a href="add_book.php" class="btn-action">Add New Book</a>
            <a href="manage_users.php" class="btn-action">Manage Users</a>
            <a href="view_books.php" class="btn-action">View All Books</a>
        </div>

        <!-- Pending Borrow Requests -->
        <div class="section">
            <h2>Pending Borrow Requests</h2>
            <?php if (isset($_SESSION['success_msg'])): ?>
                <div class="success-message"><?php echo $_SESSION['success_msg']; unset($_SESSION['success_msg']); ?></div>
            <?php endif; ?>
            <?php if (isset($_SESSION['error_msg'])): ?>
                <div class="error-message"><?php echo $_SESSION['error_msg']; unset($_SESSION['error_msg']); ?></div>
            <?php endif; ?>
            
            <table class="data-table">
                <thead>
                    <tr>
                        <th>User Name</th>
                        <th>Email</th>
                        <th>Book Title</th>
                        <th>Author</th>
                        <th>Request Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($requests_result) > 0): ?>
                        <?php while ($request = mysqli_fetch_assoc($requests_result)): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($request['user_name']); ?></td>
                                <td><?php echo htmlspecialchars($request['email']); ?></td>
                                <td><?php echo htmlspecialchars($request['title']); ?></td>
                                <td><?php echo htmlspecialchars($request['author']); ?></td>
                                <td><?php echo date('M d, Y h:i A', strtotime($request['borrow_date'])); ?></td>
                                <td>
                                    <a href="approve_request.php?id=<?php echo $request['id']; ?>" class="btn-approve">Approve</a>
                                    <a href="reject_request.php?id=<?php echo $request['id']; ?>" class="btn-reject">Reject</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" style="text-align: center;">No pending requests</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Recent Transactions -->
        <div class="section">
            <h2>All Transactions History</h2>
            <?php
            $all_transactions_query = "SELECT t.*, u.name as user_name, b.title, b.author 
                                       FROM transactions t 
                                       JOIN users u ON t.user_id = u.id 
                                       JOIN books b ON t.book_id = b.id 
                                       ORDER BY t.borrow_date DESC 
                                       LIMIT 20";
            $all_transactions_result = mysqli_query($conn, $all_transactions_query);
            ?>
            
            <table class="data-table">
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Book</th>
                        <th>Borrow Date</th>
                        <th>Return Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($trans = mysqli_fetch_assoc($all_transactions_result)): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($trans['user_name']); ?></td>
                            <td><?php echo htmlspecialchars($trans['title']); ?></td>
                            <td><?php echo date('M d, Y h:i A', strtotime($trans['borrow_date'])); ?></td>
                            <td>
                                <?php 
                                if ($trans['return_date']) {
                                    echo date('M d, Y h:i A', strtotime($trans['return_date']));
                                } else {
                                    echo '-';
                                }
                                ?>
                            </td>
                            <td>
                                <span class="status-badge status-<?php echo $trans['status']; ?>">
                                    <?php echo ucfirst($trans['status']); ?>
                                </span>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>