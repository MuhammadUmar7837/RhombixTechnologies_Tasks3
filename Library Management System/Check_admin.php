<?php
// ADMIN LOGIN DIAGNOSTIC & FIX TOOL
// This tool will check and fix your admin login problem

require_once 'db.php';

$message = '';
$admin_info = null;

// Check if admin exists
$check_query = "SELECT * FROM users WHERE email = 'admin@library.com'";
$result = mysqli_query($conn, $check_query);

if (mysqli_num_rows($result) > 0) {
    $admin_info = mysqli_fetch_assoc($result);
}

// Handle fix button
if (isset($_POST['fix_admin'])) {
    // Delete old admin
    $delete = "DELETE FROM users WHERE email = 'admin@library.com'";
    mysqli_query($conn, $delete);
    
    // Create new admin with correct password
    $new_password = password_hash('admin123', PASSWORD_DEFAULT);
    $insert = "INSERT INTO users (name, email, password, role) VALUES ('Admin', 'admin@library.com', '$new_password', 'admin')";
    
    if (mysqli_query($conn, $insert)) {
        $message = '<div style="background: #d4edda; color: #155724; padding: 15px; border-radius: 5px; margin: 20px 0;">
                    ✅ Admin account fixed successfully!<br>
                    Now try logging in with:<br>
                    Email: admin@library.com<br>
                    Password: admin123<br>
                    <strong>Don\'t forget to select "Admin Login" radio button!</strong>
                    </div>';
        
        // Refresh admin info
        $result = mysqli_query($conn, $check_query);
        if (mysqli_num_rows($result) > 0) {
            $admin_info = mysqli_fetch_assoc($result);
        }
    }
}

// Test password
$password_test = '';
if (isset($_POST['test_password']) && $admin_info) {
    $test_pass = $_POST['test_pass'];
    if (password_verify($test_pass, $admin_info['password'])) {
        $password_test = '<div style="background: #d4edda; color: #155724; padding: 10px; border-radius: 5px;">
                         ✅ Password "' . htmlspecialchars($test_pass) . '" is CORRECT!
                         </div>';
    } else {
        $password_test = '<div style="background: #f8d7da; color: #721c24; padding: 10px; border-radius: 5px;">
                         ❌ Password "' . htmlspecialchars($test_pass) . '" is WRONG!
                         </div>';
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Login Diagnostic Tool</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 20px;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }
        h1 { color: #667eea; }
        h2 { color: #333; border-bottom: 2px solid #667eea; padding-bottom: 10px; }
        .info-box {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            margin: 15px 0;
            border-left: 4px solid #667eea;
        }
        .error-box {
            background: #f8d7da;
            color: #721c24;
            padding: 15px;
            border-radius: 8px;
            margin: 15px 0;
            border-left: 4px solid #dc3545;
        }
        .success-box {
            background: #d4edda;
            color: #155724;
            padding: 15px;
            border-radius: 8px;
            margin: 15px 0;
            border-left: 4px solid #28a745;
        }
        button {
            background: #667eea;
            color: white;
            padding: 12px 25px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            margin: 5px;
        }
        button:hover {
            background: #5568d3;
        }
        .fix-btn {
            background: #28a745;
        }
        .fix-btn:hover {
            background: #218838;
        }
        input[type="text"] {
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            width: 200px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 15px 0;
        }
        table td {
            padding: 10px;
            border: 1px solid #ddd;
        }
        table td:first-child {
            font-weight: bold;
            width: 200px;
            background: #f8f9fa;
        }
        .code {
            background: #f5f5f5;
            padding: 10px;
            border-radius: 5px;
            font-family: monospace;
            overflow-x: auto;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔧 Admin Login Diagnostic Tool</h1>
        
        <?php echo $message; ?>
        
        <h2>📊 Current Status</h2>
        
        <?php if ($admin_info): ?>
            <div class="success-box">
                ✅ Admin account EXISTS in database
            </div>
            
            <table>
                <tr>
                    <td>ID</td>
                    <td><?php echo $admin_info['id']; ?></td>
                </tr>
                <tr>
                    <td>Name</td>
                    <td><?php echo htmlspecialchars($admin_info['name']); ?></td>
                </tr>
                <tr>
                    <td>Email</td>
                    <td><?php echo htmlspecialchars($admin_info['email']); ?></td>
                </tr>
                <tr>
                    <td>Role</td>
                    <td>
                        <strong><?php echo htmlspecialchars($admin_info['role']); ?></strong>
                        <?php if ($admin_info['role'] != 'admin'): ?>
                            <span style="color: red;"> ⚠️ WRONG! Should be "admin"</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <tr>
                    <td>Password Hash</td>
                    <td style="word-break: break-all; font-size: 11px;"><?php echo htmlspecialchars($admin_info['password']); ?></td>
                </tr>
                <tr>
                    <td>Created At</td>
                    <td><?php echo $admin_info['created_at']; ?></td>
                </tr>
            </table>
            
            <h2>🧪 Test Password</h2>
            <div class="info-box">
                <p>Test if your password works with the current hash:</p>
                <form method="POST">
                    <input type="text" name="test_pass" value="admin123" placeholder="Enter password">
                    <button type="submit" name="test_password">Test Password</button>
                </form>
                <?php echo $password_test; ?>
            </div>
            
            <h2>🔧 Fix Admin Login</h2>
            <div class="info-box">
                <p>Click this button to recreate admin account with correct password hash:</p>
                <form method="POST" onsubmit="return confirm('This will delete and recreate admin account. Continue?');">
                    <button type="submit" name="fix_admin" class="fix-btn">🔨 Fix Admin Account Now</button>
                </form>
                <p style="margin-top: 15px;"><strong>After fixing, use these credentials:</strong></p>
                <div class="code">
                    Email: admin@library.com<br>
                    Password: admin123<br>
                    Role: Select "Admin Login" on login page
                </div>
            </div>
            
        <?php else: ?>
            <div class="error-box">
                ❌ Admin account DOES NOT exist in database!
            </div>
            
            <h2>🔧 Create Admin Account</h2>
            <form method="POST">
                <button type="submit" name="fix_admin" class="fix-btn">Create Admin Account</button>
            </form>
        <?php endif; ?>
        
        <h2>📝 Important Notes</h2>
        <div class="info-box">
            <ul>
                <li>Make sure you select <strong>"Admin Login"</strong> radio button on login page</li>
                <li>Role must be exactly <strong>"admin"</strong> (lowercase)</li>
                <li>Password is case-sensitive</li>
                <li>If still not working, check browser console for errors</li>
            </ul>
        </div>
        
        <div style="text-align: center; margin-top: 30px;">
            <a href="index.php" style="color: #667eea; text-decoration: none;">← Go to Login Page</a>
        </div>
    </div>
</body>
</html>