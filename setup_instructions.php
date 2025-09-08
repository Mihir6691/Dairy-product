<?php
// Check if database connection works
require_once 'config/config.php';

$db_status = false;
$error_message = '';

try {
    $database = new Database();
    $db = $database->getConnection();
    $db_status = true;
} catch (Exception $e) {
    $error_message = $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dairy Product Store - Setup Instructions</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container" style="max-width: 800px; margin: 50px auto;">
        <div class="card">
            <h1 style="color: #2c5530; text-align: center; margin-bottom: 2rem;">🥛 Dairy Product Store Setup</h1>
            
            <div style="background: #e7f3ff; padding: 20px; border-radius: 10px; margin-bottom: 2rem;">
                <h3 style="color: #0066cc; margin-bottom: 1rem;">Setup Instructions</h3>
                <ol style="line-height: 1.8;">
                    <li><strong>Start XAMPP:</strong> Make sure Apache and MySQL are running</li>
                    <li><strong>Create Database:</strong> Open phpMyAdmin and create database named <code>dairy_product</code></li>
                    <li><strong>Run Database Setup:</strong> Execute the SQL file in <code>scripts/database_setup.sql</code></li>
                    <li><strong>Insert Sample Data:</strong> Run the sample data script below</li>
                    <li><strong>Set Permissions:</strong> Make sure <code>uploads/products/</code> folder is writable</li>
                </ol>
            </div>

            <div style="background: <?php echo $db_status ? '#d4edda' : '#f8d7da'; ?>; padding: 20px; border-radius: 10px; margin-bottom: 2rem;">
                <h3 style="color: <?php echo $db_status ? '#155724' : '#721c24'; ?>; margin-bottom: 1rem;">
                    Database Connection: <?php echo $db_status ? '✓ Connected' : '✗ Failed'; ?>
                </h3>
                <?php if (!$db_status): ?>
                    <p style="color: #721c24;">Error: <?php echo $error_message; ?></p>
                    <p>Please check your database configuration in <code>config/database.php</code></p>
                <?php else: ?>
                    <p style="color: #155724;">Database connection successful! Ready to insert sample data.</p>
                <?php endif; ?>
            </div>

            <?php if ($db_status): ?>
                <div style="text-align: center; margin: 2rem 0;">
                    <a href="scripts/run_sample_data.php" class="btn btn-primary" style="font-size: 1.1rem; padding: 1rem 2rem;">
                        Insert Sample Data
                    </a>
                </div>
            <?php endif; ?>

            <div style="background: #fff3cd; padding: 20px; border-radius: 10px; margin-bottom: 2rem;">
                <h3 style="color: #856404; margin-bottom: 1rem;">Default Login Credentials</h3>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div>
                        <h4 style="color: #2c5530;">Admin Login:</h4>
                        <p><strong>Email:</strong> admin@dairy.com<br>
                        <strong>Password:</strong> admin123</p>
                    </div>
                    <div>
                        <h4 style="color: #2c5530;">User Login:</h4>
                        <p><strong>Email:</strong> john@example.com<br>
                        <strong>Password:</strong> password123</p>
                    </div>
                </div>
            </div>

            <div style="background: #f8f9fa; padding: 20px; border-radius: 10px;">
                <h3 style="color: #2c5530; margin-bottom: 1rem;">Features Included</h3>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div>
                        <h4>User Features:</h4>
                        <ul>
                            <li>User Registration & Login</li>
                            <li>Product Browsing with Search/Filter</li>
                            <li>Shopping Cart Management</li>
                            <li>Order Placement & Tracking</li>
                            <li>Profile Management</li>
                            <li>Product Management (Sell Products)</li>
                        </ul>
                    </div>
                    <div>
                        <h4>Admin Features:</h4>
                        <ul>
                            <li>Admin Dashboard with Analytics</li>
                            <li>Product Management (CRUD)</li>
                            <li>Category Management</li>
                            <li>Order Management</li>
                            <li>User Management</li>
                            <li>Inventory Tracking</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div style="text-align: center; margin-top: 2rem;">
                <a href="index.php" class="btn btn-success" style="margin: 0 0.5rem;">Visit Website</a>
                <a href="admin/login.php" class="btn btn-primary" style="margin: 0 0.5rem;">Admin Panel</a>
            </div>
        </div>
    </div>
</body>
</html>
