<?php
require_once '../config/config.php';

if (!isAdmin()) {
    redirect('../admin/login.php');
}

$database = new Database();
$db = $database->getConnection();

// Get statistics
$stats = [];

// Total users
$query = "SELECT COUNT(*) as count FROM users";
$stmt = $db->prepare($query);
$stmt->execute();
$stats['users'] = $stmt->fetch(PDO::FETCH_ASSOC)['count'];

// Total products
$query = "SELECT COUNT(*) as count FROM products";
$stmt = $db->prepare($query);
$stmt->execute();
$stats['products'] = $stmt->fetch(PDO::FETCH_ASSOC)['count'];

// Total orders
$query = "SELECT COUNT(*) as count FROM orders";
$stmt = $db->prepare($query);
$stmt->execute();
$stats['orders'] = $stmt->fetch(PDO::FETCH_ASSOC)['count'];

// Total revenue
$query = "SELECT SUM(total_amount) as revenue FROM orders WHERE status != 'cancelled'";
$stmt = $db->prepare($query);
$stmt->execute();
$stats['revenue'] = $stmt->fetch(PDO::FETCH_ASSOC)['revenue'] ?? 0;

// Recent orders
$query = "SELECT o.*, u.full_name FROM orders o 
          JOIN users u ON o.user_id = u.id 
          ORDER BY o.order_date DESC LIMIT 5";
$stmt = $db->prepare($query);
$stmt->execute();
$recent_orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Low stock products
$query = "SELECT * FROM products WHERE stock_quantity <= 5 ORDER BY stock_quantity ASC LIMIT 5";
$stmt = $db->prepare($query);
$stmt->execute();
$low_stock = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Dairy Product Store</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <?php include 'includes/admin_header.php'; ?>

    <div class="container">
        <h1 style="color: #2c5530; margin-bottom: 2rem;">Admin Dashboard</h1>
        
        <!-- Statistics Cards -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem; margin-bottom: 3rem;">
            <div class="card" style="text-align: center; background: linear-gradient(135deg, #2c5530, #4a7c59); color: white;">
                <h3 style="margin-bottom: 1rem;">Total Users</h3>
                <div style="font-size: 3rem; font-weight: bold;"><?php echo $stats['users']; ?></div>
            </div>
            
            <div class="card" style="text-align: center; background: linear-gradient(135deg, #28a745, #20c997); color: white;">
                <h3 style="margin-bottom: 1rem;">Total Products</h3>
                <div style="font-size: 3rem; font-weight: bold;"><?php echo $stats['products']; ?></div>
            </div>
            
            <div class="card" style="text-align: center; background: linear-gradient(135deg, #007bff, #6610f2); color: white;">
                <h3 style="margin-bottom: 1rem;">Total Orders</h3>
                <div style="font-size: 3rem; font-weight: bold;"><?php echo $stats['orders']; ?></div>
            </div>
            
            <div class="card" style="text-align: center; background: linear-gradient(135deg, #ffc107, #fd7e14); color: white;">
                <h3 style="margin-bottom: 1rem;">Total Revenue</h3>
                <div style="font-size: 2rem; font-weight: bold;">₹<?php echo number_format($stats['revenue'], 2); ?></div>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
            <!-- Recent Orders -->
            <div class="card">
                <h3 style="color: #2c5530; margin-bottom: 1rem;">Recent Orders</h3>
                <?php if (count($recent_orders) > 0): ?>
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Order ID</th>
                                <th>Customer</th>
                                <th>Amount</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recent_orders as $order): ?>
                            <tr>
                                <td>#<?php echo $order['id']; ?></td>
                                <td><?php echo htmlspecialchars($order['full_name']); ?></td>
                                <td>₹<?php echo number_format($order['total_amount'], 2); ?></td>
                                <td>
                                    <span class="btn btn-<?php echo $order['status'] == 'delivered' ? 'success' : ($order['status'] == 'cancelled' ? 'danger' : 'warning'); ?>" 
                                          style="font-size: 0.8rem; padding: 0.3rem 0.8rem;">
                                        <?php echo ucfirst($order['status']); ?>
                                    </span>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    <div style="text-align: center; margin-top: 1rem;">
                        <a href="orders.php" class="btn btn-primary">View All Orders</a>
                    </div>
                <?php else: ?>
                    <p style="text-align: center; color: #666;">No orders yet</p>
                <?php endif; ?>
            </div>

            <!-- Low Stock Products -->
            <div class="card">
                <h3 style="color: #2c5530; margin-bottom: 1rem;">Low Stock Alert</h3>
                <?php if (count($low_stock) > 0): ?>
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Stock</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($low_stock as $product): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($product['name']); ?></td>
                                <td>
                                    <span class="btn btn-<?php echo $product['stock_quantity'] == 0 ? 'danger' : 'warning'; ?>" 
                                          style="font-size: 0.8rem; padding: 0.3rem 0.8rem;">
                                        <?php echo $product['stock_quantity']; ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="edit_product.php?id=<?php echo $product['id']; ?>" class="btn btn-primary" style="font-size: 0.8rem; padding: 0.3rem 0.8rem;">Update</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    <div style="text-align: center; margin-top: 1rem;">
                        <a href="products.php" class="btn btn-primary">Manage Products</a>
                    </div>
                <?php else: ?>
                    <p style="text-align: center; color: #666;">All products are well stocked</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <?php include '../includes/footer.php'; ?>
</body>
</html>
