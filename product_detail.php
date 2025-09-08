<?php
require_once 'config/config.php';

if (!isset($_GET['id'])) {
    redirect('products.php');
}

$database = new Database();
$db = $database->getConnection();

// Get product details
$query = "SELECT p.*, c.name as category_name FROM products p 
          LEFT JOIN categories c ON p.category_id = c.id 
          WHERE p.id = ?";
$stmt = $db->prepare($query);
$stmt->bindParam(1, $_GET['id']);
$stmt->execute();

if ($stmt->rowCount() == 0) {
    redirect('products.php');
}

$product = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($product['name']); ?> - Dairy Product Store</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <div class="container">
        <nav style="margin-bottom: 2rem;">
            <a href="products.php" style="color: #2c5530; text-decoration: none;">&larr; Back to Products</a>
        </nav>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 3rem; align-items: start;">
            <div>
                <img src="<?php echo $product['image'] ? UPLOAD_PATH . $product['image'] : 'assets/images/no-image.jpg'; ?>" 
                     alt="<?php echo htmlspecialchars($product['name']); ?>" 
                     style="width: 100%; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
            </div>
            
            <div class="card">
                <h1 style="color: #2c5530; margin-bottom: 1rem;"><?php echo htmlspecialchars($product['name']); ?></h1>
                
                <p style="color: #666; margin-bottom: 1rem; font-size: 1.1rem;">
                    Category: <strong><?php echo htmlspecialchars($product['category_name']); ?></strong>
                </p>
                
                <div style="font-size: 2rem; font-weight: bold; color: #28a745; margin-bottom: 1rem;">
                    ₹<?php echo number_format($product['price'], 2); ?>
                </div>
                
                <p style="color: #666; margin-bottom: 1rem;">
                    <strong>Stock Available:</strong> <?php echo $product['stock_quantity']; ?> units
                </p>
                
                <div style="margin-bottom: 2rem;">
                    <h3 style="color: #2c5530; margin-bottom: 1rem;">Description</h3>
                    <p style="line-height: 1.6;"><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>
                </div>
                
                <div style="display: flex; gap: 1rem;">
                    <?php if(isLoggedIn()): ?>
                        <?php if($product['stock_quantity'] > 0): ?>
                            <a href="add_to_cart.php?id=<?php echo $product['id']; ?>" 
                               class="btn btn-primary" style="flex: 1; font-size: 1.1rem; padding: 1rem;">
                               Add to Cart
                            </a>
                        <?php else: ?>
                            <button class="btn btn-secondary" style="flex: 1; font-size: 1.1rem; padding: 1rem;" disabled>
                                Out of Stock
                            </button>
                        <?php endif; ?>
                    <?php else: ?>
                        <a href="login.php" class="btn btn-primary" style="flex: 1; font-size: 1.1rem; padding: 1rem;">
                            Login to Purchase
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <?php include 'includes/footer.php'; ?>
    
    <style>
    @media (max-width: 768px) {
        .container > div:nth-child(2) {
            grid-template-columns: 1fr !important;
            gap: 2rem !important;
        }
    }
    </style>
</body>
</html>
