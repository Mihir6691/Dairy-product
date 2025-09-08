<?php
require_once 'config/config.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

if (!isset($_GET['id'])) {
    redirect('products.php');
}

$database = new Database();
$db = $database->getConnection();

$product_id = $_GET['id'];
$user_id = $_SESSION['user_id'];
$quantity = isset($_GET['qty']) ? (int)$_GET['qty'] : 1;

// Check if product exists and has stock
$query = "SELECT * FROM products WHERE id = ? AND stock_quantity >= ?";
$stmt = $db->prepare($query);
$stmt->bindParam(1, $product_id);
$stmt->bindParam(2, $quantity);
$stmt->execute();

if ($stmt->rowCount() == 0) {
    $_SESSION['error'] = 'Product not available or insufficient stock';
    redirect('products.php');
}

// Check if item already in cart
$query = "SELECT * FROM cart WHERE user_id = ? AND product_id = ?";
$stmt = $db->prepare($query);
$stmt->bindParam(1, $user_id);
$stmt->bindParam(2, $product_id);
$stmt->execute();

if ($stmt->rowCount() > 0) {
    // Update quantity
    $query = "UPDATE cart SET quantity = quantity + ? WHERE user_id = ? AND product_id = ?";
    $stmt = $db->prepare($query);
    $stmt->bindParam(1, $quantity);
    $stmt->bindParam(2, $user_id);
    $stmt->bindParam(3, $product_id);
} else {
    // Add new item
    $query = "INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, ?)";
    $stmt = $db->prepare($query);
    $stmt->bindParam(1, $user_id);
    $stmt->bindParam(2, $product_id);
    $stmt->bindParam(3, $quantity);
}

if ($stmt->execute()) {
    $_SESSION['success'] = 'Product added to cart successfully!';
} else {
    $_SESSION['error'] = 'Failed to add product to cart';
}

redirect('cart.php');
?>
