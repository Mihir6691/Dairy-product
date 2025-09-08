<?php
require_once '../config/config.php';

try {
    $database = new Database();
    $db = $database->getConnection();
    
    // Read and execute SQL file
    $sql = file_get_contents('sample_data.sql');
    
    // Split SQL into individual statements
    $statements = array_filter(array_map('trim', explode(';', $sql)));
    
    $success_count = 0;
    $error_count = 0;
    
    echo "<h2>Inserting Sample Data...</h2>";
    echo "<div style='font-family: monospace; background: #f5f5f5; padding: 20px; border-radius: 5px;'>";
    
    foreach ($statements as $statement) {
        if (empty($statement) || strpos($statement, '--') === 0) {
            continue;
        }
        
        try {
            $stmt = $db->prepare($statement);
            $stmt->execute();
            $success_count++;
            echo "<span style='color: green;'>✓</span> Executed successfully<br>";
        } catch (PDOException $e) {
            $error_count++;
            echo "<span style='color: red;'>✗</span> Error: " . $e->getMessage() . "<br>";
        }
    }
    
    echo "</div>";
    echo "<h3>Summary:</h3>";
    echo "<p><strong>Successful:</strong> $success_count statements</p>";
    echo "<p><strong>Errors:</strong> $error_count statements</p>";
    
    if ($error_count == 0) {
        echo "<div style='background: #d4edda; color: #155724; padding: 15px; border-radius: 5px; margin-top: 20px;'>";
        echo "<h4>Sample Data Inserted Successfully!</h4>";
        echo "<p>You can now:</p>";
        echo "<ul>";
        echo "<li>Login as admin: <strong>admin@dairy.com</strong> / <strong>admin123</strong></li>";
        echo "<li>Login as user: <strong>john@example.com</strong> / <strong>password123</strong></li>";
        echo "<li>Browse products and test the shopping cart</li>";
        echo "<li>View sample orders in the admin panel</li>";
        echo "</ul>";
        echo "</div>";
    }
    
} catch (Exception $e) {
    echo "<div style='background: #f8d7da; color: #721c24; padding: 15px; border-radius: 5px;'>";
    echo "<h4>Error:</h4>";
    echo "<p>" . $e->getMessage() . "</p>";
    echo "</div>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sample Data Installation</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 800px; margin: 50px auto; padding: 20px; }
        .btn { display: inline-block; padding: 10px 20px; background: #2c5530; color: white; text-decoration: none; border-radius: 5px; margin: 10px 5px; }
        .btn:hover { background: #1e3a21; }
    </style>
</head>
<body>
    <div style="text-align: center; margin-top: 30px;">
        <a href="../index.php" class="btn">Go to Website</a>
        <a href="../admin/login.php" class="btn">Admin Login</a>
        <a href="../login.php" class="btn">User Login</a>
    </div>
</body>
</html>
