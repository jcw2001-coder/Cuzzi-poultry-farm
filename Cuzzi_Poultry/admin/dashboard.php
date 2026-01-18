<?php
require_once '../config.php';
require_once '../functions.php';

// Check if user is logged in and is admin
if (!is_logged_in() || !is_admin()) {
    redirect('../index.php');
}

// Get enhanced admin dashboard data
$dashboard_data = get_admin_dashboard_data();
$stats = $dashboard_data['stats'];
$recent_orders = $dashboard_data['recent_orders'];
$top_products = $dashboard_data['top_products'];
$monthly_revenue = $dashboard_data['monthly_revenue'];
$recent_customers = $dashboard_data['recent_customers'];
$order_status_breakdown = $dashboard_data['order_status_breakdown'];

// Get flash message
$flash = get_flash_message();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - <?php echo SITE_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body>
    <!-- Admin Dashboard Layout -->
    <div class="admin-layout">
        <!-- Sidebar Navigation -->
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
        </nav>
        
        <!-- Main Content Area -->
        <div class="admin-main">
            <!-- Top Bar -->
            <header class="admin-header">
                <!-- Flash Messages -->
                <?php if ($flash): ?>
                    <div class="admin-flash">
                        <div class="alert alert-<?php echo $flash['type'] === 'error' ? 'danger' : $flash['type']; ?> alert-dismissible fade show" role="alert">
                            <?php echo $flash['message']; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    </div>
                <?php endif; ?>
                
                <div class="header-left">
                    <button class="sidebar-toggle" id="sidebarToggle">
                        <i class="fas fa-bars"></i>
                    </button>
                    <h1 class="page-title">
                        <i class="fas fa-tachometer-alt"></i> Admin Dashboard
                    </h1>
                </div>
                <div class="header-right">
                    <div class="user-account">
                        <i class="fas fa-user-shield"></i>
                        <span><?php echo $_SESSION['user_name']; ?></span>
                    </div>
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
            
            <!-- Page Content -->
            <main class="admin-content">
        
        <!-- Statistics Cards -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h4><?php echo $stats['total_customers']; ?></h4>
                            <p class="mb-0">Total Customers</p>
                        </div>
                        <div>
                            <i class="fas fa-users fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h4><?php echo $stats['total_orders']; ?></h4>
                            <p class="mb-0">Total Orders</p>
                        </div>
                        <div>
                            <i class="fas fa-shopping-cart fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h4><?php echo $stats['total_products']; ?></h4>
                            <p class="mb-0">Products</p>
                        </div>
                        <div>
                            <i class="fas fa-box fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h4><?php echo format_price($stats['total_revenue']); ?></h4>
                            <p class="mb-0">Total Revenue</p>
                        </div>
                        <div>
                            <i class="fas fa-money-bill-wave fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Main Content -->
            <div class="container-fluid">
                <!-- Recent Orders -->
                <div class="card dashboard-card mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="fas fa-shopping-cart"></i> Recent Orders
                        </h5>
                        <a href="manage_orders.php" class="btn btn-sm btn-primary">View All Orders</a>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Order ID</th>
                                        <th>Customer</th>
                                        <th>Date</th>
                                        <th>Total</th>
                                        <th>Status</th>
                                        <th>Payment</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($recent_orders)): ?>
                                        <?php foreach ($recent_orders as $order): ?>
                                            <tr>
                                                <td><strong>#<?php echo $order['id']; ?></strong></td>
                                                <td><?php echo htmlspecialchars($order['customer_name']); ?></td>
                                                <td><?php echo date('d-M-Y', strtotime($order['order_date'])); ?></td>
                                                <td class="fw-bold"><?php echo format_price($order['total_amount']); ?></td>
                                                <td>
                                                    <select class="form-select form-select-sm" onchange="updateOrderStatus(<?php echo $order['id']; ?>, this.value)">
                                                        <option value="pending" <?php if ($order['status'] == 'pending') echo 'selected'; ?>>Pending</option>
                                                        <option value="confirmed" <?php if ($order['status'] == 'confirmed') echo 'selected'; ?>>Confirmed</option>
                                                        <option value="processing" <?php if ($order['status'] == 'processing') echo 'selected'; ?>>Processing</option>
                                                        <option value="shipped" <?php if ($order['status'] == 'shipped') echo 'selected'; ?>>Shipped</option>
                                                        <option value="delivered" <?php if ($order['status'] == 'delivered') echo 'selected'; ?>>Delivered</option>
                                                        <option value="cancelled" <?php if ($order['status'] == 'cancelled') echo 'selected'; ?>>Cancelled</option>
                                                    </select>
                                                </td>
                                                <td>
                                                    <span class="badge bg-<?php echo get_order_status_color($order['status']); ?>">
                                                        <?php echo ucfirst($order['payment_status']); ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <button class="btn btn-sm btn-outline-primary" onclick="viewOrderDetails(<?php echo $order['id']; ?>)">
                                                        <i class="fas fa-eye"></i> View
                                                    </button>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="7" class="text-center text-muted">No orders found</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                
                <!-- Low Stock Alert -->
                <?php if (!empty($low_stock_products)): ?>
                    <div class="card dashboard-card mb-4">
                        <div class="card-header bg-warning text-dark">
                            <h5 class="mb-0">
                                <i class="fas fa-exclamation-triangle"></i> Low Stock Alert
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-sm">
                                    <thead>
                                        <tr>
                                            <th>Product</th>
                                            <th>Category</th>
                                            <th>Current Stock</th>
                                            <th>Price</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($low_stock_products as $product): ?>
                                            <tr>
                                                <td><?php echo htmlspecialchars($product['name']); ?></td>
                                                <td><?php echo ucfirst($product['category']); ?></td>
                                                <td>
                                                    <span class="badge bg-danger"><?php echo $product['stock']; ?></span>
                                                </td>
                                                <td><?php echo format_price($product['price']); ?></td>
                                                <td>
                                                    <button class="btn btn-sm btn-warning" onclick="restockProduct(<?php echo $product['id']; ?>)">
                                                        <i class="fas fa-plus"></i> Restock
                                                    </button>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
                
                <!-- Quick Actions -->
                <div class="row">
                    <div class="col-md-3">
                        <div class="card text-center h-100 dashboard-card">
                            <div class="card-body">
                                <i class="fas fa-plus-circle fa-3x text-primary mb-3"></i>
                                <h6>Add Product</h6>
                                <p class="small text-muted">Add new product to inventory</p>
                                <a href="manage_products.php?action=add" class="btn btn-primary btn-sm">Add New Product</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card text-center h-100 dashboard-card">
                            <div class="card-body">
                                <i class="fas fa-list fa-3x text-success mb-3"></i>
                                <h6>All Orders</h6>
                                <p class="small text-muted">View and manage all orders</p>
                                <a href="manage_orders.php" class="btn btn-success btn-sm">View Orders</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card text-center h-100 dashboard-card">
                            <div class="card-body">
                                <i class="fas fa-chart-line fa-3x text-info mb-3"></i>
                                <h6>Sales Report</h6>
                                <p class="small text-muted">Generate sales analytics</p>
                                <a href="manage_orders.php" class="btn btn-info btn-sm">View Orders</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card text-center h-100 dashboard-card">
                            <div class="card-body">
                                <i class="fas fa-cog fa-3x text-secondary mb-3"></i>
                                <h6>Settings</h6>
                                <p class="small text-muted">Configure system settings</p>
                                <a href="dashboard.php" class="btn btn-secondary btn-sm">Dashboard</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
            </main>
        </div>
    </div>

    <!-- Order Details Modal -->
    <div class="modal fade" id="adminOrderModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Order Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="admin-order-details">
                    <!-- Order details will be loaded here -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" onclick="printOrder()" style="display:none;" id="adminPrintBtn">
                        <i class="fas fa-print"></i> Print
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <h5><img src="../assets/images/logo.png" alt="<?php echo SITE_NAME; ?>" height="25" class="me-2"><?php echo SITE_NAME; ?></h5>
                    <p>Admin Panel - Complete poultry management system</p>
                </div>
                <div class="col-md-4">
                    <h5>Contact Us</h5>
                    <p><i class="fas fa-phone"></i> +254 706 468 271</p>
                    <p><i class="fas fa-envelope"></i> info@cuzzipoultry.co.ke</p>
                    <p><i class="fas fa-map-marker-alt"></i> Luanda, Vihiga</p>
                </div>
                <div class="col-md-4">
                    <h5>System Info</h5>
                    <p><i class="fas fa-clock"></i> <?php echo date('Y-m-d H:i:s'); ?></p>
                    <p><i class="fas fa-user-shield"></i> Admin Panel</p>
                    <p><i class="fab fa-whatsapp"></i> <a href="https://wa.me/254706468271" target="_blank" class="text-white">Chat Support</a></p>
                </div>
            </div>
            <hr class="bg-white">
            <div class="text-center">
                <p>&copy; 2024 <?php echo SITE_NAME; ?>. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/main.js"></script>
    <script>
        // Sidebar toggle functionality
        document.getElementById('sidebarToggle').addEventListener('click', function() {
            const sidebar = document.querySelector('.admin-sidebar');
            sidebar.classList.toggle('active');
        });
        
        // Admin-specific functions
        function viewOrderDetails(orderId) {
            // This would fetch order details from the API
            fetch(`../api/orders.php?order_id=${orderId}`)
                .then(response => response.json())
                .then(result => {
                    if (result.success) {
                        displayAdminOrderDetails(result.order);
                    } else {
                        alert('Error loading order details');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error loading order details');
                });
        }
        
        function displayAdminOrderDetails(order) {
            let itemsHTML = '';
            order.items.forEach(item => {
                itemsHTML += `
                    <tr>
                        <td>${item.name}</td>
                        <td>${item.quantity} ${item.unit}</td>
                        <td>${format_price(item.price)}</td>
                        <td>${format_price(item.price * item.quantity)}</td>
                    </tr>
                `;
            });
            
            const orderHTML = `
                <div class="order-details">
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h6>Order Information</h6>
                            <p><strong>Order ID:</strong> #${order.id}</p>
                            <p><strong>Customer:</strong> ${order.customer_name}</p>
                            <p><strong>Email:</strong> ${order.customer_email}</p>
                            <p><strong>Date:</strong> ${new Date(order.order_date).toLocaleDateString()}</p>
                            <p><strong>Status:</strong> <span class="badge bg-${getStatusColor(order.status)}">${order.status}</span></p>
                            <p><strong>Payment:</strong> <span class="badge bg-${getPaymentStatusColor(order.payment_status)}">${order.payment_status}</span></p>
                        </div>
                        <div class="col-md-6">
                            <h6>Shipping Address</h6>
                            <p>${order.shipping_street}<br>
                            ${order.shipping_city}, ${order.shipping_county}<br>
                            Phone: ${order.shipping_phone}</p>
                        </div>
                    </div>
                    
                    <h6>Order Items</h6>
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Quantity</th>
                                    <th>Price</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                ${itemsHTML}
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th colspan="3">Total Amount:</th>
                                    <th class="text-success">${format_price(order.total_amount)}</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                    
                    ${order.notes ? `<div class="mt-3"><p><strong>Notes:</strong> ${order.notes}</p></div>` : ''}
                </div>
            `;
            
            document.getElementById('admin-order-details').innerHTML = orderHTML;
            document.getElementById('adminPrintBtn').style.display = 'inline-block';
            
            const modal = new bootstrap.Modal(document.getElementById('adminOrderModal'));
            modal.show();
        }
        
        function restockProduct(productId) {
            const quantity = prompt('Enter quantity to add:');
            if (quantity && !isNaN(quantity) && quantity > 0) {
                // This would call an API to update product stock
                alert(`Restocking product ${productId} with ${quantity} units`);
            }
        }
        
        function getPaymentStatusColor(status) {
            const colors = {
                'pending': 'warning',
                'paid': 'success',
                'failed': 'danger'
            };
            return colors[status] || 'secondary';
        }
        
        // Auto-refresh dashboard data every 30 seconds
        setInterval(function() {
            // This could be implemented to refresh stats and orders
            console.log('Refreshing admin dashboard...');
        }, 30000);
    </script>
</body>
</html>
