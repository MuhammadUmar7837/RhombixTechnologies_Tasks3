<?php
// FILE CHECKER TOOL - Check which files are missing

$required_files = [
    'index.php',
    'register.php', 
    'dashboard.php',
    'admin_dashboard.php',
    'add_book.php',
    'edit_book.php',
    'view_books.php',
    'manage_users.php',
    'user_details.php',  // <-- This is the missing file!
    'borrow.php',
    'return.php',
    'approve_request.php',
    'reject_request.php',
    'logout.php',
    'db.php',
    'config.php',
    'style.css'
];

?>
<!DOCTYPE html>
<html>
<head>
    <title>File Checker - Library System</title>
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
        .file-list {
            margin: 20px 0;
        }
        .file-item {
            padding: 10px;
            margin: 5px 0;
            border-radius: 5px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .file-found {
            background: #d4edda;
            border-left: 4px solid #28a745;
        }
        .file-missing {
            background: #f8d7da;
            border-left: 4px solid #dc3545;
        }
        .status {
            font-weight: bold;
        }
        .status-ok {
            color: #28a745;
        }
        .status-error {
            color: #dc3545;
        }
        .summary {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
            border-left: 4px solid #667eea;
        }
        .folder-info {
            background: #fff3cd;
            padding: 15px;
            border-radius: 5px;
            margin: 15px 0;
            border-left: 4px solid #ffc107;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>📁 Library System File Checker</h1>
        
        <div class="folder-info">
            <strong>📂 Current Folder Location:</strong><br>
            <code><?php echo __DIR__; ?></code>
        </div>
        
        <h2>File Status:</h2>
        
        <?php
        $found = 0;
        $missing = 0;
        $missing_files = [];
        ?>
        
        <div class="file-list">
            <?php foreach ($required_files as $file): ?>
                <?php if (file_exists($file)): ?>
                    <?php $found++; ?>
                    <div class="file-item file-found">
                        <span>✅ <?php echo $file; ?></span>
                        <span class="status status-ok">FOUND</span>
                    </div>
                <?php else: ?>
                    <?php 
                    $missing++; 
                    $missing_files[] = $file;
                    ?>
                    <div class="file-item file-missing">
                        <span>❌ <?php echo $file; ?></span>
                        <span class="status status-error">MISSING!</span>
                    </div>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
        
        <div class="summary">
            <h3>📊 Summary:</h3>
            <p><strong>Total Files:</strong> <?php echo count($required_files); ?></p>
            <p><strong style="color: #28a745;">✅ Found:</strong> <?php echo $found; ?></p>
            <p><strong style="color: #dc3545;">❌ Missing:</strong> <?php echo $missing; ?></p>
        </div>
        
        <?php if ($missing > 0): ?>
            <div class="folder-info">
                <h3>⚠️ Missing Files:</h3>
                <p>You need to add these files to your library folder:</p>
                <ul>
                    <?php foreach ($missing_files as $file): ?>
                        <li><code><?php echo $file; ?></code></li>
                    <?php endforeach; ?>
                </ul>
                <p><strong>Location:</strong> <code><?php echo __DIR__; ?></code></p>
            </div>
        <?php else: ?>
            <div style="background: #d4edda; padding: 20px; border-radius: 8px; text-align: center;">
                <h3 style="color: #28a745; margin: 0;">🎉 All Files Present!</h3>
                <p style="margin: 10px 0 0 0;">Your library system has all required files.</p>
            </div>
        <?php endif; ?>
        
        <div style="text-align: center; margin-top: 30px;">
            <a href="index.php" style="color: #667eea; text-decoration: none; font-weight: bold;">← Go to Login Page</a>
        </div>
    </div>
</body>
</html>