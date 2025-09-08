<?php
require_once 'config/config.php';

$database = new Database();
$db = $database->getConnection();

// Get categories for filter
$cat_query = "SELECT * FROM categories ORDER BY name";
$cat_stmt = $db->prepare($cat_query);
$cat_stmt->execute();
$categories = $cat_stmt->fetchAll(PDO::FETCH_ASSOC);

// Build search and filter query
$where_conditions = [];
$params = [];

if (!empty($_GET['search'])) {
    $where_conditions[] = "(p.name LIKE ? OR p.description LIKE ?)";
    $search_term = '%' . $_GET['search'] . '%';
    $params[] = $search_term;
    $params[] = $search_term;
}

if (!empty($_GET['category'])) {
    $where_conditions[] = "p.category_id = ?";
    $params[] = $_GET['category'];
}

if (!empty($_GET['min_price'])) {
    $where_conditions[] = "p.price >= ?";
    $params[] = $_GET['min_price'];
}

if (!empty($_GET['max_price'])) {
    $where_conditions[] = "p.price <= ?";
    $params[] = $_GET['max_price'];
}

$where_clause = '';
if (!empty($where_conditions)) {
    $where_clause = 'WHERE ' . implode(' AND ', $where_conditions);
}

// Get products
$query = "SELECT p.*, c.name as category_name FROM products p 
          LEFT JOIN categories c ON p.category_id = c.id 
          $where_clause 
          ORDER BY p.created_at DESC";
$stmt = $db->prepare($query);
$stmt->execute($params);
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products - Dairy Product Store</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <div class="container">
        <h1 style="color: #2c5530; margin-bottom: 2rem;">Our Products</h1>
        
        <!-- Search and Filter -->
        <div class="search-filter">
            <form method="GET" class="search-row">
                <div class="search-group">
                    <label for="search">Search Products</label>
                    <input type="text" id="search" name="search" class="form-control" 
                           placeholder="Search by name or description..." 
                           value="<?php echo htmlspecialchars($_GET['search'] ?? ''); ?>">
                </div>
                
                <div class="search-group">
                    <label for="category">Category</label>
                    <select id="category" name="category" class="form-control">
                        <option value="">All Categories</option>
                        <?php foreach($categories as $category): ?>
                            <option value="<?php echo $category['id']; ?>" 
                                    <?php echo ($_GET['category'] ?? '') == $category['id'] ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($category['name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="search-group">
                    <label for="min_price">Min Price</label>
                    <input type="number" id="min_price" name="min_price" class="form-control" 
                           placeholder="0" step="0.01" 
                           value="<?php echo htmlspecialchars($_GET['min_price'] ?? ''); ?>">
                </div>
                
                <div class="search-group">
                    <label for="max_price">Max Price</label>
                    <input type="number" id="max_price" name="max_price" class="form-control" 
                           placeholder="1000" step="0.01" 
                           value="<?php echo htmlspecialchars($_GET['max_price'] ?? ''); ?>">
                </div>
                
                <div class="search-group">
                    <label>&nbsp;</label>
                    <button type="submit" class="btn btn-primary">Filter</button>
                </div>
                
                <div class="search-group">
                    <label>&nbsp;</label>
                    <a href="products.php" class="btn btn-secondary">Clear</a>
                </div>
            </form>
        </div>

        <!-- Products Grid -->
        <?php if (count($products) > 0): ?>
            <div class="products-grid">
                <?php foreach($products as $product): ?>
                <div class="product-card">
                    <img src="<?php echo $product['image'] ? UPLOAD_PATH . $product['image'] : 'assets/images/no-image.jpg'; ?>" 
                         alt="<?php echo htmlspecialchars($product['name']); ?>" class="product-image">
                    <div class="product-info">
                        <h3 class="product-title"><?php echo htmlspecialchars($product['name']); ?></h3>
                        <p style="color: #666; margin-bottom: 0.5rem; font-size: 0.9rem;">
                            <?php echo htmlspecialchars($product['category_name']); ?>
                        </p>
                        <p style="color: #666; margin-bottom: 1rem;">
                            <?php echo htmlspecialchars(substr($product['description'], 0, 100)); ?>...
                        </p>
                        <div class="product-price">₹<?php echo number_format($product['price'], 2); ?></div>
                        <p style="color: #666; font-size: 0.9rem; margin-bottom: 1rem;">
                            Stock: <?php echo $product['stock_quantity']; ?> units
                        </p>
                        <div style="display: flex; gap: 0.5rem;">
                            <?php if(isLoggedIn()): ?>
                                <?php if($product['stock_quantity'] > 0): ?>
                                    <a href="add_to_cart.php?id=<?php echo $product['id']; ?>" 
                                       class="btn btn-primary" style="flex: 1;">Add to Cart</a>
                                <?php else: ?>
                                    <button class="btn btn-secondary" style="flex: 1;" disabled>Out of Stock</button>
                                <?php endif; ?>
                            <?php else: ?>
                                <a href="login.php" class="btn btn-primary" style="flex: 1;">Login to Buy</a>
                            <?php endif; ?>
                            <a href="product_detail.php?id=<?php echo $product['id']; ?>" class="btn btn-success">View</a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="card" style="text-align: center; padding: 3rem;">
                <h3 style="color: #666; margin-bottom: 1rem;">No products found</h3>
                <p>Try adjusting your search criteria or browse all products.</p>
                <a href="products.php" class="btn btn-primary">View All Products</a>
            </div>
        <?php endif; ?>
    </div>

    <?php include 'includes/footer.php'; ?>
</body>
</html>
