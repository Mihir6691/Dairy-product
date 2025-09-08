<header class="header">
    <nav class="navbar">
        <a href="index.php" class="logo">🥛 Dairy Store</a>
        <ul class="nav-links">
            <li><a href="index.php">Home</a></li>
            <li><a href="products.php">Products</a></li>
            <?php if(isLoggedIn()): ?>
                <li><a href="cart.php">Cart</a></li>
                <li><a href="orders.php">My Orders</a></li>
                <!-- Added My Products link for user product management -->
                <li><a href="my_products.php">My Products</a></li>
                <li><a href="profile.php">Profile</a></li>
                <li><a href="logout.php">Logout</a></li>
            <?php elseif(isAdmin()): ?>
                <li><a href="admin/dashboard.php">Dashboard</a></li>
                <li><a href="admin/products.php">Manage Products</a></li>
                <li><a href="admin/orders.php">Orders</a></li>
                <li><a href="logout.php">Logout</a></li>
            <?php else: ?>
                <li><a href="login.php">Login</a></li>
                <li><a href="register.php">Register</a></li>
                <li><a href="admin/login.php">Admin</a></li>
            <?php endif; ?>
        </ul>
    </nav>
</header>
