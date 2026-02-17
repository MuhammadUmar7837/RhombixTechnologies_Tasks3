<?php
session_start();

// Check if admin is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: index.php");
    exit();
}

require_once 'db.php';

if (!isset($_GET['id'])) {
    header("Location: manage_users.php");
    exit();
}

$user_id = intval($_GET['id']);

// Get user details
$user_query = "SELECT * FROM users WHERE id = $user_id AND role = 'user'";
$user_result = mysqli_query($conn, $user_query);

if (mysqli_num_rows($user_result) == 0) {
    header("Location: manage_users.php");
    exit();
}

$user = mysqli_fetch_assoc($user_result);

// Get user's transaction history
$transactions_query = "SELECT t.*, b.title, b.author, b.image 
                       FROM transactions t 
                       JOIN books b ON t.book_id = b.id 
                       WHERE t.user_id = $user_id 
                       ORDER BY t.borrow_date DESC";
$transactions_result = mysqli_query($conn, $transactions_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Details - <?php echo htmlspecialchars($user['name']); ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <h2>Library Admin Panel</h2>
            <div class="nav-right">
                <a href="manage_users.php" class="btn-back">← Back to Users</a>
                <a href="logout.php" class="btn-logout">Logout</a>
            </div>
        </div>
    </nav>

    <div class="admin-container">
        <div class="user-details-card">
            <h2>User Information</h2>
            <div class="detail-row">
                <strong>Name:</strong> <?php echo htmlspecialchars($user['name']); ?>
            </div>
            <div class="detail-row">
                <strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?>
            </div>
            <div class="detail-row">
                <strong>Role:</strong> <?php echo ucfirst($user['role']); ?>
            </div>
            <div class="detail-row">
                <strong>Joined:</strong> <?php echo date('F d, Y', strtotime($user['created_at'])); ?>
            </div>
        </div>

        <div class="section">
            <h2>Transaction History</h2>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Book</th>
                        <th>Author</th>
                        <th>Borrow Date</th>
                        <th>Return Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($transactions_result) > 0): ?>
                        <?php while ($trans = mysqli_fetch_assoc($transactions_result)): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($trans['title']); ?></td>
                                <td><?php echo htmlspecialchars($trans['author']); ?></td>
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
                    <?php else: ?>
                        <tr>
                            <td colspan="5" style="text-align: center;">No transaction history</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>