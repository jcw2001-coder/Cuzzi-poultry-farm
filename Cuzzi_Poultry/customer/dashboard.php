<?php
require_once '../config.php';
require_once '../functions.php';

// Check if user is logged in and is a customer
if (!is_logged_in() || is_admin()) {
    redirect('../index.php');
}

// Get enhanced customer dashboard data
$dashboard_data = get_customer_dashboard_data($_SESSION['user_id']);
$customer = $dashboard_data['customer'];
$recent_orders = $dashboard_data['recent_orders'];
$order_stats = $dashboard_data['order_stats'];
$order_status_breakdown = $dashboard_data['order_status_breakdown'];
$favorite_products = $dashboard_data['favorite_products'];

// Get flash message
$flash = get_flash_message();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Dashboard - <?php echo SITE_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="../index.php">
                <img src="../assets/images/logo.png" alt="<?php echo SITE_NAME; ?>" height="30" class="me-2">
                <?php echo SITE_NAME; ?>
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="../index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../products.php">Products</a>
                    </li>
                </ul>
                
                <ul class="navbar-nav">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user"></i> <?php echo $_SESSION['user_name']; ?>
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item active" href="dashboard.php">My Dashboard</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="../logout.php">Logout</a></li>
                        </ul>
                    </li>
                    
                    <li class="nav-item">
                        <a class="nav-link position-relative" href="#" onclick="showCart()">
                            <i class="fas fa-shopping-cart"></i> Cart
                            <span class="cart-badge" id="cart-count">0</span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Flash Messages -->
    <?php if ($flash): ?>
        <div class="container mt-3">
            <div class="alert alert-<?php echo $flash['type'] === 'error' ? 'danger' : $flash['type']; ?> alert-dismissible fade show" role="alert">
                <?php echo $flash['message']; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        </div>
    <?php endif; ?>

    <!-- Dashboard Content -->
    <div class="container py-5">
        <h1 class="mb-4">
            <i class="fas fa-tachometer-alt"></i> My Dashboard
        </h1>
        
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-menu"></i> Menu</h5>
                    </div>
                    <div class="list-group list-group-flush">
                        <a href="#" class="list-group-item list-group-item-action active">
                            <i class="fas fa-tachometer-alt"></i> Dashboard
                        </a>
                        <a href="../products.php" class="list-group-item list-group-item-action">
                            <i class="fas fa-shopping-bag"></i> Shop Products
                        </a>
                        <a href="#" class="list-group-item list-group-item-action" onclick="showCart()">
                            <i class="fas fa-shopping-cart"></i> My Cart
                        </a>
                        <a href="#" class="list-group-item list-group-item-action">
                            <i class="fas fa-user"></i> Profile
                        </a>
                        <a href="#" class="list-group-item list-group-item-action">
                            <i class="fas fa-cog"></i> Settings
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Main Content -->
            <div class="col-md-9">
                <!-- Welcome Card -->
                <div class="card dashboard-card mb-4">
                    <div class="card-body">
                        <h4 class="mb-3">
                            <i class="fas fa-hand-wave text-primary"></i> 
                            Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!
                        </h4>
                        <p class="text-muted mb-0">Manage your orders and shop for fresh poultry products.</p>
                    </div>
                </div>
                
                <!-- Quick Stats -->
                <div class="row mb-4">
                    <div class="col-md-4">
                        <div class="stat-card">
                            <i class="fas fa-shopping-bag fa-2x mb-3"></i>
                            <h4><?php echo count($recent_orders); ?></h4>
                            <p class="mb-0">Total Orders</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="stat-card">
                            <i class="fas fa-clock fa-2x mb-3"></i>
                            <h4>
                                <?php 
                                $pending_orders = array_filter($recent_orders, function($order) {
                                    return $order['status'] === 'pending' || $order['status'] === 'confirmed';
                                });
                                echo count($pending_orders);
                                ?>
                            </h4>
                            <p class="mb-0">Pending Orders</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="stat-card">
                            <i class="fas fa-check-circle fa-2x mb-3"></i>
                            <h4>
                                <?php 
                                $completed_orders = array_filter($recent_orders, function($order) {
                                    return $order['status'] === 'delivered';
                                });
                                echo count($completed_orders);
                                ?>
                            </h4>
                            <p class="mb-0">Completed Orders</p>
                        </div>
                    </div>
                </div>
                
                <!-- Recent Orders -->
                <div class="card dashboard-card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="fas fa-shopping-cart"></i> Recent Orders
                        </h5>
                        <button class="btn btn-sm btn-outline-primary" onclick="viewAllOrders()">
                            View All Orders
                        </button>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($recent_orders)): ?>
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Order ID</th>
                                            <th>Date</th>
                                            <th>Total</th>
                                            <th>Status</th>
                                            <th>Payment</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($recent_orders as $order): ?>
                                            <tr>
                                                <td><strong>#<?php echo $order['id']; ?></strong></td>
                                                <td><?php echo date('d-M-Y', strtotime($order['order_date'])); ?></td>
                                                <td class="fw-bold text-success"><?php echo format_price($order['total_amount']); ?></td>
                                                <td>
                                                    <span class="badge bg-<?php echo get_order_status_color($order['status']); ?>">
                                                        <?php echo ucfirst($order['status']); ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <span class="badge bg-<?php echo get_order_status_color($order['payment_status']); ?>">
                                                        <?php echo ucfirst($order['payment_status']); ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <button class="btn btn-sm btn-outline-primary" onclick="viewOrder(<?php echo $order['id']; ?>)">
                                                        <i class="fas fa-eye"></i> View
                                                    </button>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <div class="text-center py-5">
                                <i class="fas fa-shopping-bag fa-4x text-muted mb-3"></i>
                                <h5 class="text-muted">No Orders Yet</h5>
                                <p class="text-muted">You haven't placed any orders yet. Start shopping to see your orders here.</p>
                                <a href="../products.php" class="btn btn-primary">
                                    <i class="fas fa-shopping-bag"></i> Start Shopping
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Quick Actions -->
                <div class="row mt-4">
                    <div class="col-md-3">
                        <div class="card text-center h-100 dashboard-card">
                            <div class="card-body">
                                <i class="fas fa-shopping-bag fa-3x text-primary mb-3"></i>
                                <h6>Shop Now</h6>
                                <p class="small text-muted">Browse our fresh poultry products</p>
                                <a href="../products.php" class="btn btn-primary btn-sm">Shop Products</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card text-center h-100 dashboard-card">
                            <div class="card-body">
                                <i class="fas fa-shopping-cart fa-3x text-success mb-3"></i>
                                <h6>My Cart</h6>
                                <p class="small text-muted">View items in your shopping cart</p>
                                <button class="btn btn-success btn-sm" onclick="showCart()">View Cart</button>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card text-center h-100 dashboard-card">
                            <div class="card-body">
                                <i class="fas fa-history fa-3x text-info mb-3"></i>
                                <h6>Order History</h6>
                                <p class="small text-muted">View all your past orders</p>
                                <button class="btn btn-info btn-sm" onclick="viewAllOrders()">View History</button>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card text-center h-100 dashboard-card">
                            <div class="card-body">
                                <i class="fas fa-user fa-3x text-warning mb-3"></i>
                                <h6>My Profile</h6>
                                <p class="small text-muted">Update your account information</p>
                                <button class="btn btn-warning btn-sm">Edit Profile</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Order Details Modal -->
    <div class="modal fade" id="orderModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Order Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="order-details">
                    <!-- Order details will be loaded here -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" onclick="printOrder()" style="display:none;" id="printBtn">
                        <i class="fas fa-print"></i> Print
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Cart Modal -->
    <div class="modal fade" id="cartModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Shopping Cart</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div id="cart-items"></div>
                    <div class="mt-3">
                        <h5>Total: <span id="cart-total">KES 0.00</span></h5>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" onclick="checkout()">Checkout</button>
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
                    <p>Your trusted source for fresh poultry products</p>
                </div>
                <div class="col-md-4">
                    <h5>Contact Us</h5>
                    <p><i class="fas fa-phone"></i> +254 706 468 271</p>
                    <p><i class="fas fa-envelope"></i> info@cuzzipoultry.co.ke</p>
                    <p><i class="fas fa-map-marker-alt"></i> Luanda, Vihiga</p>
                </div>
                <div class="col-md-4">
                    <h5>Customer Support</h5>
                    <p><i class="fas fa-headset"></i> 24/7 Support</p>
                    <p><i class="fas fa-truck"></i> Fast Delivery</p>
                    <p><i class="fab fa-whatsapp"></i> <a href="https://wa.me/254706468271" target="_blank" class="text-white">WhatsApp Chat</a></p>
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
        // Additional dashboard-specific functions
        function viewAllOrders() {
            // This would typically navigate to a full order history page
            window.location.href = 'orders.php';
        }
        
        function getStatusColor(status) {
            const colors = {
                'pending': 'warning',
                'confirmed': 'info',
                'processing': 'primary',
                'shipped': 'secondary',
                'delivered': 'success',
                'cancelled': 'danger'
            };
            return colors[status] || 'secondary';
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
            // This could be implemented to refresh order status
            console.log('Refreshing dashboard data...');
        }, 30000);
    </script>
</body>
</html>
