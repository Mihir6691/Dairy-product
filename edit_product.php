<?php
require_once 'config/config.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

if (!isset($_GET['id'])) {
    redirect('my_products.php');
}

$database = new Database();
$db = $database->getConnection();

// Get product details
$query = "SELECT * FROM products WHERE id = ?";
$stmt = $db->prepare($query);
$stmt->bindParam(1, $_GET['id']);
$stmt->execute();

if ($stmt->rowCount() == 0) {
    redirect('my_products.php');
}

$product = $stmt->fetch(PDO::FETCH_ASSOC);

// Get categories
$query = "SELECT * FROM categories ORDER BY name";
$stmt = $db->prepare($query);
$stmt->execute();
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

$error = '';
$success = '';

if ($_POST) {
    $name = sanitize($_POST['name']);
    $description = sanitize($_POST['description']);
    $price = (float)$_POST['price'];
    $stock_quantity = (int)$_POST['stock_quantity'];
    $category_id = (int)$_POST['category_id'];
    
    // Validation
    if (empty($name) || empty($description) || $price <= 0 || $stock_quantity < 0) {
        $error = 'Please fill in all required fields with valid values';
    } else {
        $image_name = $product['image']; // Keep existing image by default
        
        // Handle image upload
        if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
            $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
            $max_size = 5 * 1024 * 1024; // 5MB
            
            if (!in_array($_FILES['image']['type'], $allowed_types)) {
                $error = 'Only JPG, PNG and GIF images are allowed';
            } elseif ($_FILES['image']['size'] > $max_size) {
                $error = 'Image size must be less than 5MB';
            } else {
                // Delete old image
                if ($product['image'] && file_exists(UPLOAD_PATH . $product['image'])) {
                    unlink(UPLOAD_PATH . $product['image']);
                }
                
                $extension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
                $image_name = uniqid() . '.' . $extension;
                $upload_path = UPLOAD_PATH . $image_name;
                
                if (!move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)) {
                    $error = 'Failed to upload image';
                    $image_name = $product['image']; // Revert to old image
                }
            }
        }
        
        if (empty($error)) {
            // Update product
            $query = "UPDATE products SET name = ?, description = ?, price = ?, stock_quantity = ?, category_id = ?, image = ? WHERE id = ?";
            $stmt = $db->prepare($query);
            $stmt->bindParam(1, $name);
            $stmt->bindParam(2, $description);
            $stmt->bindParam(3, $price);
            $stmt->bindParam(4, $stock_quantity);
            $stmt->bindParam(5, $category_id);
            $stmt->bindParam(6, $image_name);
            $stmt->bindParam(7, $product['id']);
            
            if ($stmt->execute()) {
                $_SESSION['success'] = 'Product updated successfully!';
                redirect('my_products.php');
            } else {
                $error = 'Failed to update product';
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product - Dairy Product Store</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <div class="container">
        <nav style="margin-bottom: 2rem;">
            <a href="my_products.php" style="color: #2c5530; text-decoration: none;">&larr; Back to My Products</a>
        </nav>

        <div class="card" style="max-width: 600px; margin: 0 auto;">
            <h1 style="color: #2c5530; margin-bottom: 2rem;">Edit Product</h1>
            
            <?php if ($error): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="name">Product Name *</label>
                    <input type="text" id="name" name="name" class="form-control" required 
                           value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : htmlspecialchars($product['name']); ?>">
                </div>

                <div class="form-group">
                    <label for="description">Description *</label>
                    <textarea id="description" name="description" class="form-control" rows="4" required><?php echo isset($_POST['description']) ? htmlspecialchars($_POST['description']) : htmlspecialchars($product['description']); ?></textarea>
                </div>

                <div class="form-group">
                    <label for="category_id">Category *</label>
                    <select id="category_id" name="category_id" class="form-control" required>
                        <option value="">Select Category</option>
                        <?php foreach($categories as $category): ?>
                            <option value="<?php echo $category['id']; ?>" 
                                    <?php 
                                    $selected_category = isset($_POST['category_id']) ? $_POST['category_id'] : $product['category_id'];
                                    echo ($selected_category == $category['id']) ? 'selected' : ''; 
                                    ?>>
                                <?php echo htmlspecialchars($category['name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div class="form-group">
                        <label for="price">Price (₹) *</label>
                        <input type="number" id="price" name="price" class="form-control" step="0.01" min="0" required 
                               value="<?php echo isset($_POST['price']) ? $_POST['price'] : $product['price']; ?>">
                    </div>

                    <div class="form-group">
                        <label for="stock_quantity">Stock Quantity *</label>
                        <input type="number" id="stock_quantity" name="stock_quantity" class="form-control" min="0" required 
                               value="<?php echo isset($_POST['stock_quantity']) ? $_POST['stock_quantity'] : $product['stock_quantity']; ?>">
                    </div>
                </div>

                <div class="form-group">
                    <label for="image">Product Image</label>
                    <?php if ($product['image']): ?>
                        <div style="margin-bottom: 1rem;">
                            <img src="<?php echo UPLOAD_PATH . $product['image']; ?>" 
                                 alt="Current image" 
                                 style="width: 100px; height: 100px; object-fit: cover; border-radius: 5px;">
                            <p style="margin-top: 0.5rem; color: #666; font-size: 0.9rem;">Current image</p>
                        </div>
                    <?php endif; ?>
                    <input type="file" id="image" name="image" class="form-control" accept="image/*">
                    <small style="color: #666;">Leave empty to keep current image. Supported formats: JPG, PNG, GIF. Max size: 5MB</small>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%;">Update Product</button>
            </form>
        </div>
    </div>

    <?php include 'includes/footer.php'; ?>
</body>
</html>
