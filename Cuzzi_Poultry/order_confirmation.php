<?php
require_once 'config.php';
require_once 'functions.php';

// Check if user is logged in
if (!is_logged_in()) {
    redirect('login.php');
}

$order_id = intval($_GET['order_id'] ?? 0);
if ($order_id <= 0) {
    redirect('customer/dashboard.php');
}

// Get order details
$order = get_order_by_id($order_id);
if (!$order || $order['user_id'] != $_SESSION['user_id']) {
    set_flash_message('Order not found', 'error');
    redirect('customer/dashboard.php');
}

// Get flash message
$flash = get_flash_message();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmation - <?php echo SITE_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">
                <i class="fas fa-egg"></i> <?php echo SITE_NAME; ?>
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="products.php">Products</a>
                    </li>
                </ul>
                
                <ul class="navbar-nav">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user"></i> <?php echo $_SESSION['user_name']; ?>
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="customer/dashboard.php">My Dashboard</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="logout.php">Logout</a></li>
                        </ul>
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

    <!-- Order Confirmation Section -->
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header text-center">
                        <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                        <h2 class="mb-0">Order Confirmed!</h2>
                    </div>
                    <div class="card-body">
                        <div class="text-center mb-4">
                            <p class="lead">Thank you for your order! We've received your order and will process it shortly.</p>
                            <div class="alert alert-success">
                                <strong>Order ID:</strong> #<?php echo $order['id']; ?><br>
                                <strong>Status:</strong> <span class="badge bg-warning"><?php echo ucfirst($order['status']); ?></span>
                            </div>
                        </div>

                        <h5 class="mb-3">Order Details</h5>
                        <div class="table-responsive mb-4">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Product</th>
                                        <th>Quantity</th>
                                        <th>Price</th>
                                        <th>Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($order['items'] as $item): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($item['name']); ?></td>
                                            <td><?php echo $item['quantity']; ?> <?php echo htmlspecialchars($item['unit']); ?></td>
                                            <td><?php echo format_price($item['price']); ?></td>
                                            <td><?php echo format_price($item['price'] * $item['quantity']); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                                <tfoot>
                                    <tr class="table-success">
                                        <th colspan="3">Total Amount:</th>
                                        <th><?php echo format_price($order['total_amount']); ?></th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>

                        <h5 class="mb-3">Shipping Information</h5>
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <p><strong>Delivery Address:</strong><br>
                                <?php echo htmlspecialchars($order['shipping_street']); ?><br>
                                <?php echo htmlspecialchars($order['shipping_city']); ?>, <?php echo htmlspecialchars($order['shipping_county']); ?><br>
                                <?php if (!empty($order['shipping_postal_code'])): ?>
                                    <?php echo htmlspecialchars($order['shipping_postal_code']); ?><br>
                                <?php endif; ?>
                                Phone: <?php echo htmlspecialchars($order['shipping_phone']); ?></p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Order Date:</strong><br>
                                <?php echo date('F j, Y, g:i a', strtotime($order['order_date'])); ?></p>
                                <?php if (!empty($order['notes'])): ?>
                                    <p><strong>Notes:</strong><br>
                                    <?php echo htmlspecialchars($order['notes']); ?></p>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="products.php" class="btn btn-outline-primary">
                                <i class="fas fa-shopping-cart"></i> Continue Shopping
                            </a>
                            <a href="customer/dashboard.php" class="btn btn-primary">
                                <i class="fas fa-tachometer-alt"></i> My Dashboard
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Next Steps -->
                <div class="card mt-4">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-info-circle"></i> What's Next?</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4 text-center mb-3">
                                <i class="fas fa-clipboard-check fa-2x text-primary mb-2"></i>
                                <h6>Order Processing</h6>
                                <p class="small">We'll review your order and confirm availability within 24 hours.</p>
                            </div>
                            <div class="col-md-4 text-center mb-3">
                                <i class="fas fa-truck fa-2x text-success mb-2"></i>
                                <h6>Delivery</h6>
                                <p class="small">Your order will be delivered within 2-3 business days after confirmation.</p>
                            </div>
                            <div class="col-md-4 text-center mb-3">
                                <i class="fas fa-phone fa-2x text-info mb-2"></i>
                                <h6>Contact</h6>
                                <p class="small">We'll call you before delivery to confirm timing.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <h5><i class="fas fa-egg"></i> <?php echo SITE_NAME; ?></h5>
                    <p>Your trusted source for fresh poultry products and equipment.</p>
                </div>
                <div class="col-md-4">
                    <h5>Contact Us</h5>
                    <p><i class="fas fa-phone"></i> +254 7XX XXX XXX</p>
                    <p><i class="fas fa-envelope"></i> info@cuzzipoultry.co.ke</p>
                    <p><i class="fas fa-map-marker-alt"></i> Nairobi, Kenya</p>
                </div>
                <div class="col-md-4">
                    <h5>Follow Us</h5>
                    <div>
                        <a href="#" class="text-white me-3"><i class="fab fa-facebook fa-2x"></i></a>
                        <a href="#" class="text-white me-3"><i class="fab fa-twitter fa-2x"></i></a>
                        <a href="#" class="text-white me-3"><i class="fab fa-instagram fa-2x"></i></a>
                        <a href="#" class="text-white"><i class="fab fa-whatsapp fa-2x"></i></a>
                    </div>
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
</body>
</html>
