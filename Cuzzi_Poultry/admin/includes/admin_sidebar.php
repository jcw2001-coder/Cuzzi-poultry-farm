<?php
// Admin Sidebar Template
// Include this in all admin pages for consistent navigation
?>
<!-- Admin Sidebar Navigation -->
<nav class="admin-sidebar">
    <div class="sidebar-header">
        <img src="../assets/images/logo.png" alt="<?php echo SITE_NAME; ?>" height="30" class="me-2">
        <span><?php echo SITE_NAME; ?></span>
    </div>
    
    <ul class="sidebar-menu">
        <li class="menu-item">
            <a href="dashboard.php" class="menu-link <?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>">
                <i class="fas fa-tachometer-alt"></i>
                <span>Dashboard</span>
            </a>
        </li>
        
        <li class="menu-item">
            <a href="manage_products.php" class="menu-link <?php echo basename($_SERVER['PHP_SELF']) == 'manage_products.php' ? 'active' : ''; ?>">
                <i class="fas fa-box"></i>
                <span>Products</span>
            </a>
        </li>
        
        <li class="menu-item">
            <a href="manage_orders.php" class="menu-link <?php echo basename($_SERVER['PHP_SELF']) == 'manage_orders.php' ? 'active' : ''; ?>">
                <i class="fas fa-shopping-cart"></i>
                <span>Orders</span>
            </a>
        </li>
        
        <li class="menu-item">
            <a href="manage_customers.php" class="menu-link <?php echo basename($_SERVER['PHP_SELF']) == 'manage_customers.php' ? 'active' : ''; ?>">
                <i class="fas fa-users"></i>
                <span>Customers</span>
            </a>
        </li>
        
        <li class="menu-divider"></li>
        
        <li class="menu-item">
            <a href="../index.php" class="menu-link">
                <i class="fas fa-home"></i>
                <span>View Website</span>
            </a>
        </li>
        
        <li class="menu-item">
            <a href="../logout.php" class="menu-link">
                <i class="fas fa-sign-out-alt"></i>
                <span>Logout</span>
            </a>
        </li>
    </ul>
    
    <div class="sidebar-footer">
        <div class="user-info">
            <i class="fas fa-user-shield"></i>
            <span><?php echo $_SESSION['user_name']; ?></span>
        </div>
    </div>
</nav>
