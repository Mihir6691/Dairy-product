<?php
session_start();

// Database configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'dairy_product');
define('DB_USER', 'root');
define('DB_PASS', '');

// Site configuration
define('SITE_URL', 'http://localhost/dairy_product/');
define('UPLOAD_PATH', 'uploads/products/');

// Create uploads directory if it doesn't exist
if (!file_exists(UPLOAD_PATH)) {
    mkdir(UPLOAD_PATH, 0777, true);
}

// Include database connection
require_once 'database.php';

// Helper functions
function redirect($url) {
    header("Location: " . $url);
    exit();
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['admin_id']);
}

function sanitize($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}
?>
