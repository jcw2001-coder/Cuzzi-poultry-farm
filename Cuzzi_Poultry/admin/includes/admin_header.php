<?php
// Admin Header Template
// Include this in all admin pages for consistent header
?>
<!-- Admin Header -->
<header class="admin-header">
    <div class="header-left">
        <button class="sidebar-toggle" id="sidebarToggle">
            <i class="fas fa-bars"></i>
        </button>
        <h1 class="page-title">
            <i class="fas fa-<?php echo $page_icon ?? 'tachometer-alt'; ?>"></i> 
            <?php echo $page_title ?? 'Admin Panel'; ?>
        </h1>
    </div>
    <div class="header-right">
        <div class="header-actions">
            <a href="../index.php" class="btn btn-outline-primary btn-sm">
                <i class="fas fa-home"></i> View Site
            </a>
            <a href="../logout.php" class="btn btn-outline-danger btn-sm">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </div>
    </div>
</header>
