<?php
require_once 'config/config.php';

// Get featured products
$database = new Database();
$db = $database->getConnection();

$query = "SELECT p.*, c.name as category_name FROM products p 
          LEFT JOIN categories c ON p.category_id = c.id 
          ORDER BY p.created_at DESC LIMIT 8";
$stmt = $db->prepare($query);
$stmt->execute();
$featured_products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dairy Product Store - Fresh & Natural</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <!-- Hero Section -->
    <section class="hero" style="background: linear-gradient(rgba(44,85,48,0.8), rgba(44,85,48,0.8)), url('assets/images/dairy-hero.jpg'); background-size: cover; background-position: center; color: white; padding: 4rem 0; text-align: center;">
        <div class="container">
            <h1 style="font-size: 3rem; margin-bottom: 1rem;">Fresh Dairy Products</h1>
            <p style="font-size: 1.2rem; margin-bottom: 2rem;">Premium quality milk, cheese, butter and more delivered fresh to your door</p>
            <a href="products.php" class="btn btn-primary" style="font-size: 1.1rem; padding: 1rem 2rem;">Shop Now</a>
        </div>
    </section>

    <!-- Featured Products -->
    <section class="container">
        <h2 style="text-align: center; margin-bottom: 3rem; color: #2c5530; font-size: 2.5rem;">Featured Products</h2>
        
        <div class="products-grid">
            <?php foreach($featured_products as $product): ?>
            <div class="product-card">
                <img src="<?php echo $product['image'] ? UPLOAD_PATH . $product['image'] : 'assets/images/no-image.jpg'; ?>" 
                     alt="<?php echo htmlspecialchars($product['name']); ?>" class="product-image">
                <div class="product-info">
                    <h3 class="product-title"><?php echo htmlspecialchars($product['name']); ?></h3>
                    <p style="color: #666; margin-bottom: 1rem;"><?php echo htmlspecialchars(substr($product['description'], 0, 100)); ?>...</p>
                    <div class="product-price">₹<?php echo number_format($product['price'], 2); ?></div>
                    <div style="display: flex; gap: 0.5rem;">
                        <?php if(isLoggedIn()): ?>
                            <a href="add_to_cart.php?id=<?php echo $product['id']; ?>" class="btn btn-primary" style="flex: 1;">Add to Cart</a>
                        <?php else: ?>
                            <a href="login.php" class="btn btn-primary" style="flex: 1;">Login to Buy</a>
                        <?php endif; ?>
                        <a href="product_detail.php?id=<?php echo $product['id']; ?>" class="btn btn-success">View</a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Features Section -->
    <section style="background: white; padding: 4rem 0; margin-top: 4rem;">
        <div class="container">
            <h2 style="text-align: center; margin-bottom: 3rem; color: #2c5530;">Why Choose Us?</h2>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem;">
                <div style="text-align: center; padding: 2rem;">
                    <div style="width: 80px; height: 80px; background: #4a7c59; border-radius: 50%; margin: 0 auto 1rem; display: flex; align-items: center; justify-content: center; color: white; font-size: 2rem;">🥛</div>
                    <h3 style="color: #2c5530; margin-bottom: 1rem;">Fresh Quality</h3>
                    <p>All our dairy products are sourced fresh daily from local farms</p>
                </div>
                <div style="text-align: center; padding: 2rem;">
                    <div style="width: 80px; height: 80px; background: #4a7c59; border-radius: 50%; margin: 0 auto 1rem; display: flex; align-items: center; justify-content: center; color: white; font-size: 2rem;">🚚</div>
                    <h3 style="color: #2c5530; margin-bottom: 1rem;">Fast Delivery</h3>
                    <p>Quick and reliable delivery service to your doorstep</p>
                </div>
                <div style="text-align: center; padding: 2rem;">
                    <div style="width: 80px; height: 80px; background: #4a7c59; border-radius: 50%; margin: 0 auto 1rem; display: flex; align-items: center; justify-content: center; color: white; font-size: 2rem;">💰</div>
                    <h3 style="color: #2c5530; margin-bottom: 1rem;">Best Prices</h3>
                    <p>Competitive prices with no compromise on quality</p>
                </div>
            </div>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>
</body>
</html>
