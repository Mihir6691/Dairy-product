<?php
require_once '../config/config.php';

if (!isAdmin()) {
    redirect('../admin/login.php');
}

$database = new Database();
$db = $database->getConnection();

$success = '';
$error = '';

if (isset($_SESSION['success'])) {
    $success = $_SESSION['success'];
    unset($_SESSION['success']);
}

if (isset($_SESSION['error'])) {
    $error = $_SESSION['error'];
    unset($_SESSION['error']);
}

// Handle category operations
if ($_POST) {
    if (isset($_POST['add_category'])) {
        $name = sanitize($_POST['name']);
        $description = sanitize($_POST['description']);
        
        if (empty($name)) {
            $error = 'Category name is required';
        } else {
            $query = "INSERT INTO categories (name, description) VALUES (?, ?)";
            $stmt = $db->prepare($query);
            $stmt->bindParam(1, $name);
            $stmt->bindParam(2, $description);
            
            if ($stmt->execute()) {
                $success = 'Category added successfully!';
            } else {
                $error = 'Failed to add category';
            }
        }
    } elseif (isset($_POST['edit_category'])) {
        $id = $_POST['category_id'];
        $name = sanitize($_POST['name']);
        $description = sanitize($_POST['description']);
        
        if (empty($name)) {
            $error = 'Category name is required';
        } else {
            $query = "UPDATE categories SET name = ?, description = ? WHERE id = ?";
            $stmt = $db->prepare($query);
            $stmt->bindParam(1, $name);
            $stmt->bindParam(2, $description);
            $stmt->bindParam(3, $id);
            
            if ($stmt->execute()) {
                $success = 'Category updated successfully!';
            } else {
                $error = 'Failed to update category';
            }
        }
    }
}

// Handle category deletion
if (isset($_GET['delete'])) {
    $category_id = $_GET['delete'];
    
    // Check if category has products
    $query = "SELECT COUNT(*) as count FROM products WHERE category_id = ?";
    $stmt = $db->prepare($query);
    $stmt->bindParam(1, $category_id);
    $stmt->execute();
    $product_count = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
    
    if ($product_count > 0) {
        $_SESSION['error'] = 'Cannot delete category. It has ' . $product_count . ' products.';
    } else {
        $query = "DELETE FROM categories WHERE id = ?";
        $stmt = $db->prepare($query);
        $stmt->bindParam(1, $category_id);
        
        if ($stmt->execute()) {
            $_SESSION['success'] = 'Category deleted successfully!';
        } else {
            $_SESSION['error'] = 'Failed to delete category';
        }
    }
    
    redirect('categories.php');
}

// Get categories
$query = "SELECT c.*, COUNT(p.id) as product_count FROM categories c 
          LEFT JOIN products p ON c.id = p.category_id 
          GROUP BY c.id 
          ORDER BY c.name";
$stmt = $db->prepare($query);
$stmt->execute();
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get category for editing
$edit_category = null;
if (isset($_GET['edit'])) {
    $query = "SELECT * FROM categories WHERE id = ?";
    $stmt = $db->prepare($query);
    $stmt->bindParam(1, $_GET['edit']);
    $stmt->execute();
    $edit_category = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Categories - Admin Panel</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <?php include 'includes/admin_header.php'; ?>

    <div class="container">
        <h1 style="color: #2c5530; margin-bottom: 2rem;">Manage Categories</h1>
        
        <?php if ($error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
            <!-- Add/Edit Category Form -->
            <div class="card">
                <h3 style="color: #2c5530; margin-bottom: 1rem;">
                    <?php echo $edit_category ? 'Edit Category' : 'Add New Category'; ?>
                </h3>
                
                <form method="POST">
                    <?php if ($edit_category): ?>
                        <input type="hidden" name="category_id" value="<?php echo $edit_category['id']; ?>">
                    <?php endif; ?>
                    
                    <div class="form-group">
                        <label for="name">Category Name *</label>
                        <input type="text" id="name" name="name" class="form-control" required 
                               value="<?php echo $edit_category ? htmlspecialchars($edit_category['name']) : ''; ?>">
                    </div>

                    <div class="form-group">
                        <label for="description">Description</label>
                        <textarea id="description" name="description" class="form-control" rows="3"><?php echo $edit_category ? htmlspecialchars($edit_category['description']) : ''; ?></textarea>
                    </div>

                    <div style="display: flex; gap: 1rem;">
                        <button type="submit" name="<?php echo $edit_category ? 'edit_category' : 'add_category'; ?>" 
                                class="btn btn-primary" style="flex: 1;">
                            <?php echo $edit_category ? 'Update Category' : 'Add Category'; ?>
                        </button>
                        
                        <?php if ($edit_category): ?>
                            <a href="categories.php" class="btn btn-secondary">Cancel</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>

            <!-- Categories List -->
            <div class="card">
                <h3 style="color: #2c5530; margin-bottom: 1rem;">Categories</h3>
                
                <?php if (count($categories) > 0): ?>
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Products</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($categories as $category): ?>
                            <tr>
                                <td>
                                    <strong><?php echo htmlspecialchars($category['name']); ?></strong>
                                    <?php if ($category['description']): ?>
                                        <br><small style="color: #666;"><?php echo htmlspecialchars($category['description']); ?></small>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo $category['product_count']; ?></td>
                                <td>
                                    <div style="display: flex; gap: 0.5rem;">
                                        <a href="categories.php?edit=<?php echo $category['id']; ?>" 
                                           class="btn btn-warning" style="font-size: 0.8rem; padding: 0.3rem 0.8rem;">Edit</a>
                                        
                                        <?php if ($category['product_count'] == 0): ?>
                                            <a href="categories.php?delete=<?php echo $category['id']; ?>" 
                                               class="btn btn-danger" style="font-size: 0.8rem; padding: 0.3rem 0.8rem;"
                                               onclick="return confirm('Are you sure you want to delete this category?')">Delete</a>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p style="text-align: center; color: #666;">No categories found</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <?php include '../includes/footer.php'; ?>
</body>
</html>
