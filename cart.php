<?php
require_once 'config/config.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

$database = new Database();
$db = $database->getConnection();

$error = '';
$success = '';

if (isset($_SESSION['error'])) {
    $error = $_SESSION['error'];
    unset($_SESSION['error']);
}

if (isset($_SESSION['success'])) {
    $success = $_SESSION['success'];
    unset($_SESSION['success']);
}

// Handle cart updates
if ($_POST && isset($_POST['action'])) {
    if ($_POST['action'] == 'update') {
        foreach ($_POST['quantities'] as $cart_id => $quantity) {
            if ($quantity > 0) {
                $query = "UPDATE cart SET quantity = ? WHERE id = ? AND user_id = ?";
                $stmt = $db->prepare($query);
                $stmt->bindParam(1, $quantity);
                $stmt->bindParam(2, $cart_id);
                $stmt->bindParam(3, $_SESSION['user_id']);
                $stmt->execute();
            }
        }
        $success = 'Cart updated successfully!';
    } elseif ($_POST['action'] == 'remove') {
        $query = "DELETE FROM cart WHERE id = ? AND user_id = ?";
        $stmt = $db->prepare($query);
        $stmt->bindParam(1, $_POST['cart_id']);
        $stmt->bindParam(2, $_SESSION['user_id']);
        $stmt->execute();
        $success = 'Item removed from cart!';
    }
}

// Get cart items
$query = "SELECT c.*, p.name, p.price, p.image, p.stock_quantity 
          FROM cart c 
          JOIN products p ON c.product_id = p.id 
          WHERE c.user_id = ? 
          ORDER BY c.added_at DESC";
$stmt = $db->prepare($query);
$stmt->bindParam(1, $_SESSION['user_id']);
$stmt->execute();
$cart_items = $stmt->fetchAll(PDO::FETCH_ASSOC);

$total = 0;
foreach ($cart_items as $item) {
    $total += $item['price'] * $item['quantity'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart - Dairy Product Store</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <div class="container">
        <h1 style="color: #2c5530; margin-bottom: 2rem;">Shopping Cart</h1>
        
        <?php if ($error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>

        <?php if (count($cart_items) > 0): ?>
            <form method="POST">
                <input type="hidden" name="action" value="update">
                <div class="card">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Price</th>
                                <th>Quantity</th>
                                <th>Subtotal</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($cart_items as $item): ?>
                            <tr>
                                <td>
                                    <div style="display: flex; align-items: center; gap: 1rem;">
                                        <img src="<?php echo $item['image'] ? UPLOAD_PATH . $item['image'] : 'assets/images/no-image.jpg'; ?>" 
                                             alt="<?php echo htmlspecialchars($item['name']); ?>" 
                                             style="width: 60px; height: 60px; object-fit: cover; border-radius: 5px;">
                                        <div>
                                            <strong><?php echo htmlspecialchars($item['name']); ?></strong>
                                            <br><small>Stock: <?php echo $item['stock_quantity']; ?></small>
                                        </div>
                                    </div>
                                </td>
                                <td>₹<?php echo number_format($item['price'], 2); ?></td>
                                <td>
                                    <input type="number" name="quantities[<?php echo $item['id']; ?>]" 
                                           value="<?php echo $item['quantity']; ?>" 
                                           min="1" max="<?php echo $item['stock_quantity']; ?>" 
                                           style="width: 80px; padding: 0.5rem; border: 1px solid #ddd; border-radius: 3px;">
                                </td>
                                <td>₹<?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
                                <td>
                                    <form method="POST" style="display: inline;">
                                        <input type="hidden" name="action" value="remove">
                                        <input type="hidden" name="cart_id" value="<?php echo $item['id']; ?>">
                                        <button type="submit" class="btn btn-danger" 
                                                onclick="return confirm('Remove this item from cart?')">Remove</button>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                
                <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 2rem;">
                    <button type="submit" class="btn btn-success">Update Cart</button>
                    <div style="text-align: right;">
                        <h3 style="color: #2c5530;">Total: ₹<?php echo number_format($total, 2); ?></h3>
                        <a href="checkout.php" class="btn btn-primary" style="font-size: 1.1rem; padding: 1rem 2rem;">
                            Proceed to Checkout
                        </a>
                    </div>
                </div>
            </form>
        <?php else: ?>
            <div class="card" style="text-align: center; padding: 3rem;">
                <h3 style="color: #666; margin-bottom: 1rem;">Your cart is empty</h3>
                <p>Add some products to your cart to get started.</p>
                <a href="products.php" class="btn btn-primary">Browse Products</a>
            </div>
        <?php endif; ?>
    </div>

    <?php include 'includes/footer.php'; ?>
</body>
</html>
