<?php
session_start();

// Check if admin is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: index.php");
    exit();
}

require_once 'db.php';

// Handle user deletion
if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);
    
    // Don't allow deleting yourself
    if ($delete_id == $_SESSION['user_id']) {
        $_SESSION['error_msg'] = "You cannot delete your own account!";
    } else {
        // Check if user has any transactions
        $check_query = "SELECT COUNT(*) as count FROM transactions WHERE user_id = $delete_id";
        $check_result = mysqli_query($conn, $check_query);
        $count = mysqli_fetch_assoc($check_result)['count'];
        
        if ($count > 0) {
            $_SESSION['error_msg'] = "Cannot delete user with existing transactions!";
        } else {
            $delete_query = "DELETE FROM users WHERE id = $delete_id AND role = 'user'";
            if (mysqli_query($conn, $delete_query)) {
                $_SESSION['success_msg'] = "User deleted successfully!";
            } else {
                $_SESSION['error_msg'] = "Failed to delete user!";
            }
        }
    }
    
    header("Location: manage_users.php");
    exit();
}

// Get all users (excluding admins)
$users_query = "SELECT u.*, 
                COUNT(DISTINCT t.id) as total_borrows,
                COUNT(DISTINCT CASE WHEN t.status = 'approved' AND t.return_date IS NULL THEN t.id END) as active_borrows
                FROM users u
                LEFT JOIN transactions t ON u.id = t.user_id
                WHERE u.role = 'user'
                GROUP BY u.id
                ORDER BY u.name";
$users_result = mysqli_query($conn, $users_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users - Admin Panel</title>
    <link rel="stylesheet" href="style.css">
    <script>
        function confirmDelete(userName) {
            return confirm("Are you sure you want to delete user '" + userName + "'?");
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
            <h1>Manage Users</h1>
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
                    <th>Name</th>
                    <th>Email</th>
                    <th>Total Borrows</th>
                    <th>Active Borrows</th>
                    <th>Joined Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (mysqli_num_rows($users_result) > 0): ?>
                    <?php while ($user = mysqli_fetch_assoc($users_result)): ?>
                        <tr>
                            <td><?php echo $user['id']; ?></td>
                            <td><?php echo htmlspecialchars($user['name']); ?></td>
                            <td><?php echo htmlspecialchars($user['email']); ?></td>
                            <td><?php echo $user['total_borrows']; ?></td>
                            <td><?php echo $user['active_borrows']; ?></td>
                            <td><?php echo date('M d, Y', strtotime($user['created_at'])); ?></td>
                            <td>
                                <a href="Users_detail.php?id=<?php echo $user['id']; ?>" class="btn-view">View Details</a>
                                <a href="manage_users.php?delete_id=<?php echo $user['id']; ?>" 
                                   class="btn-delete" 
                                   onclick="return confirmDelete('<?php echo addslashes($user['name']); ?>')">Delete</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" style="text-align: center;">No users found</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>