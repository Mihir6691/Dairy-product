<?php
require_once 'config/config.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

$database = new Database();
$db = $database->getConnection();

// Get cart items
$query = "SELECT c.*, p.name, p.price, p.stock_quantity 
          FROM cart c 
          JOIN products p ON c.product_id = p.id 
          WHERE c.user_id = ?";
$stmt = $db->prepare($query);
$stmt->bindParam(1, $_SESSION['user_id']);
$stmt->execute();
$cart_items = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (count($cart_items) == 0) {
    redirect('cart.php');
}

$total = 0;
foreach ($cart_items as $item) {
    $total += $item['price'] * $item['quantity'];
}

// Get user details
$query = "SELECT * FROM users WHERE id = ?";
$stmt = $db->prepare($query);
$stmt->bindParam(1, $_SESSION['user_id']);
$stmt->execute();
$user = $stmt->fetch(PDO::FETCH_ASSOC);

$error = '';
$success = '';

if ($_POST) {
    $delivery_address = sanitize($_POST['delivery_address']);
    
    if (empty($delivery_address)) {
        $error = 'Delivery address is required';
    } else {
        try {
            $db->beginTransaction();
            
            // Create order
            $query = "INSERT INTO orders (user_id, total_amount, delivery_address) VALUES (?, ?, ?)";
            $stmt = $db->prepare($query);
            $stmt->bindParam(1, $_SESSION['user_id']);
            $stmt->bindParam(2, $total);
            $stmt->bindParam(3, $delivery_address);
            $stmt->execute();
            
            $order_id = $db->lastInsertId();
            
            // Add order items and update stock
            foreach ($cart_items as $item) {
                // Add order item
                $query = "INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)";
                $stmt = $db->prepare($query);
                $stmt->bindParam(1, $order_id);
                $stmt->bindParam(2, $item['product_id']);
                $stmt->bindParam(3, $item['quantity']);
                $stmt->bindParam(4, $item['price']);
                $stmt->execute();
                
                // Update stock
                $query = "UPDATE products SET stock_quantity = stock_quantity - ? WHERE id = ?";
                $stmt = $db->prepare($query);
                $stmt->bindParam(1, $item['quantity']);
                $stmt->bindParam(2, $item['product_id']);
                $stmt->execute();
            }
            
            // Clear cart
            $query = "DELETE FROM cart WHERE user_id = ?";
            $stmt = $db->prepare($query);
            $stmt->bindParam(1, $_SESSION['user_id']);
            $stmt->execute();
            
            $db->commit();
            
            $_SESSION['success'] = 'Order placed successfully! Order ID: ' . $order_id;
            redirect('orders.php');
            
        } catch (Exception $e) {
            $db->rollback();
            $error = 'Failed to place order. Please try again.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Dairy Product Store</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <div class="container">
        <h1 style="color: #2c5530; margin-bottom: 2rem;">Checkout</h1>
        
        <?php if ($error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
            <!-- Order Summary -->
            <div class="card">
                <h3 style="color: #2c5530; margin-bottom: 1rem;">Order Summary</h3>
                
                <?php foreach ($cart_items as $item): ?>
                <div style="display: flex; justify-content: space-between; align-items: center; padding: 1rem 0; border-bottom: 1px solid #eee;">
                    <div>
                        <strong><?php echo htmlspecialchars($item['name']); ?></strong>
                        <br><small>Qty: <?php echo $item['quantity']; ?> × ₹<?php echo number_format($item['price'], 2); ?></small>
                    </div>
                    <div>₹<?php echo number_format($item['price'] * $item['quantity'], 2); ?></div>
                </div>
                <?php endforeach; ?>
                
                <div style="display: flex; justify-content: space-between; align-items: center; padding: 1rem 0; font-size: 1.2rem; font-weight: bold; color: #2c5530;">
                    <div>Total:</div>
                    <div>₹<?php echo number_format($total, 2); ?></div>
                </div>
            </div>
            
            <!-- Delivery Details -->
            <div class="card">
                <h3 style="color: #2c5530; margin-bottom: 1rem;">Delivery Details</h3>
                
                <form method="POST">
                    <div class="form-group">
                        <label for="full_name">Full Name</label>
                        <input type="text" id="full_name" class="form-control" 
                               value="<?php echo htmlspecialchars($user['full_name']); ?>" readonly>
                    </div>
                    
                    <div class="form-group">
                        <label for="phone">Phone Number</label>
                        <input type="text" id="phone" class="form-control" 
                               value="<?php echo htmlspecialchars($user['phone']); ?>" readonly>
                    </div>
                    
                    <div class="form-group">
                        <label for="delivery_address">Delivery Address *</label>
                        <textarea id="delivery_address" name="delivery_address" class="form-control" 
                                  rows="4" required><?php echo htmlspecialchars($user['address']); ?></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary" style="width: 100%; font-size: 1.1rem; padding: 1rem;">
                        Place Order
                    </button>
                </form>
            </div>
        </div>
    </div>

    <?php include 'includes/footer.php'; ?>
    
    <style>
    @media (max-width: 768px) {
        .container > div:nth-child(2) {
            grid-template-columns: 1fr !important;
        }
    }
    </style>
</body>
</html>
