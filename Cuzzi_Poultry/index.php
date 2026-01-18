<?php
require_once 'config.php';
require_once 'functions.php';

// Get featured products
$featured_products = get_products(null, true, 8);

// Get flash message
$flash = get_flash_message();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo SITE_NAME; ?> - Fresh Poultry Products</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">
                <img src="assets/images/logo.png" alt="<?php echo SITE_NAME; ?>" height="30" class="me-2">
                <?php echo SITE_NAME; ?>
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="products.php">Products</a>
                    </li>
                </ul>
                
                <ul class="navbar-nav">
                    <?php if (is_logged_in()): ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                                <i class="fas fa-user"></i> <?php echo $_SESSION['user_name']; ?>
                            </a>
                            <ul class="dropdown-menu">
                                <?php if (is_admin()): ?>
                                    <li><a class="dropdown-item" href="admin/dashboard.php">Admin Dashboard</a></li>
                                    <li><a class="dropdown-item" href="admin/manage_products.php">Manage Products</a></li>
                                    <li><a class="dropdown-item" href="admin/manage_orders.php">Manage Orders</a></li>
                                    <li><a class="dropdown-item" href="admin/manage_customers.php">Manage Customers</a></li>
                                <?php else: ?>
                                    <li><a class="dropdown-item" href="customer/dashboard.php">My Dashboard</a></li>
                                <?php endif; ?>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="logout.php">Logout</a></li>
                            </ul>
                        </li>
                        
                        <?php if (!is_admin()): ?>
                            <li class="nav-item">
                                <a class="nav-link position-relative" href="#" onclick="showCart()">
                                    <i class="fas fa-shopping-cart"></i> Cart
                                    <span class="cart-badge" id="cart-count">0</span>
                                </a>
                            </li>
                        <?php endif; ?>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="login.php">Login</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="register.php">Register</a>
                        </li>
                    <?php endif; ?>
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

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h1 class="display-4 fw-bold mb-4">Fresh Poultry Products Delivered to Your Doorstep</h1>
                    <p class="lead mb-4">Quality chickens, fresh eggs, feeds, and equipment from our farm to your table. Order now and enjoy farm-fresh products.</p>
                    <div class="d-flex gap-3">
                        <a href="products.php" class="btn btn-light btn-lg">Shop Now</a>
                        <a href="register.php" class="btn btn-outline-light btn-lg">Register</a>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="text-center">
                        <img src="assets/images/chicken-hero.png" alt="Fresh Chicken" class="img-fluid rounded-3 shadow-lg" style="max-height: 400px; animation: float 3s ease-in-out infinite;">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-5">
        <div class="container">
            <div class="row text-center">
                <div class="col-md-4 mb-4">
                    <div class="feature-box">
                        <i class="fas fa-truck fa-3x text-primary mb-3"></i>
                        <h4>Fast Delivery</h4>
                        <p>Quick and reliable delivery to your location within Nairobi and surrounding areas.</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="feature-box">
                        <i class="fas fa-mobile-alt fa-3x text-success mb-3"></i>
                        <h4>Easy Ordering</h4>
                        <p>Simple online ordering process with secure payment options and order tracking.</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="feature-box">
                        <i class="fas fa-drumstick-bite fa-3x text-primary mb-3"></i>
                        <h4>Farm Fresh</h4>
                        <p>All our products are fresh from the farm, ensuring quality and taste.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Products -->
    <section class="py-5 bg-light">
        <div class="container">
            <h2 class="text-center mb-5">Featured Products</h2>
            <div class="row">
                <?php if (!empty($featured_products)): ?>
                    <?php foreach ($featured_products as $product): ?>
                        <div class="col-md-3 mb-4">
                            <div class="card product-card h-100">
                                <div class="card-body text-center">
                                    <div class="product-image mb-3">
                                        <img src="assets/images/products/<?php echo $product['category']; ?>-<?php echo $product['id']; ?>.jpg" 
                                             alt="<?php echo htmlspecialchars($product['name']); ?>" 
                                             class="img-fluid rounded product-placeholder"
                                             onerror="this.src='assets/images/products/<?php echo $product['category']; ?>-<?php echo $product['id']; ?>.png'; this.onerror='this.src=\'assets/images/products/placeholder-<?php echo $product['category']; ?>.jpg\'; this.onerror=\'this.src=\'assets/images/products/placeholder-<?php echo $product['category']; ?>.png\'; this.onerror=\'this.src=\'assets/images/products/default-placeholder.jpg\';'">
                                    </div>
                                    <h5 class="card-title"><?php echo htmlspecialchars($product['name']); ?></h5>
                                    <p class="card-text"><?php echo htmlspecialchars(substr($product['description'], 0, 50)) . '...'; ?></p>
                                    <div class="price-tag"><?php echo format_price($product['price']); ?></div>
                                    <p class="text-muted"><?php echo htmlspecialchars($product['unit']); ?></p>
                                    <?php if (is_logged_in() && !is_admin()): ?>
                                        <?php if ($product['stock'] > 0): ?>
                                            <button class="btn btn-primary" onclick="addToCart(<?php echo $product['id']; ?>, event)">
                                                <i class="fas fa-cart-plus"></i> Add to Cart
                                            </button>
                                        <?php else: ?>
                                            <button class="btn btn-secondary" disabled>Out of Stock</button>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <a href="login.php" class="btn btn-outline-primary">Login to Order</a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-12 text-center">
                        <p>No featured products available at the moment.</p>
                    </div>
                <?php endif; ?>
            </div>
            <div class="text-center mt-4">
                <a href="products.php" class="btn btn-primary btn-lg">View All Products</a>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <h2>About <?php echo SITE_NAME; ?></h2>
                    <p class="lead">We are a family-owned poultry farm dedicated to providing the highest quality poultry products to our customers.</p>
                    <p>With years of experience in poultry farming, we ensure that our chickens are raised in a healthy environment and our eggs are collected fresh daily. We pride ourselves on:</p>
                    <ul>
                        <li>Quality assurance on all products</li>
                        <li>Humane farming practices</li>
                        <li>Fresh daily collection</li>
                        <li>Competitive pricing</li>
                        <li>Excellent customer service</li>
                    </ul>
                </div>
                <div class="col-lg-6">
                    <div class="text-center">
                        <i class="fas fa-hen-nest fa-10x text-primary opacity-25"></i>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials -->
    <section class="py-5 bg-light">
        <div class="container">
            <h2 class="text-center mb-5">What Our Customers Say</h2>
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="card">
                        <div class="card-body">
                            <div class="mb-3">
                                <i class="fas fa-star text-warning"></i>
                                <i class="fas fa-star text-warning"></i>
                                <i class="fas fa-star text-warning"></i>
                                <i class="fas fa-star text-warning"></i>
                                <i class="fas fa-star text-warning"></i>
                            </div>
                            <p class="card-text">"Excellent quality products and very fast delivery. The eggs are always fresh and the chickens are healthy. Highly recommend!"</p>
                            <footer class="blockquote-footer">Mary W., Nairobi</footer>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card">
                        <div class="card-body">
                            <div class="mb-3">
                                <i class="fas fa-star text-warning"></i>
                                <i class="fas fa-star text-warning"></i>
                                <i class="fas fa-star text-warning"></i>
                                <i class="fas fa-star text-warning"></i>
                                <i class="fas fa-star text-warning"></i>
                            </div>
                            <p class="card-text">"Great service and the ordering process is very convenient. I order every week and never been disappointed."</p>
                            <footer class="blockquote-footer">John K., Kiambu</footer>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card">
                        <div class="card-body">
                            <div class="mb-3">
                                <i class="fas fa-star text-warning"></i>
                                <i class="fas fa-star text-warning"></i>
                                <i class="fas fa-star text-warning"></i>
                                <i class="fas fa-star text-warning"></i>
                                <i class="fas fa-star text-warning"></i>
                            </div>
                            <p class="card-text">"Best poultry farm in the area! Fresh products, good prices, and excellent customer service. Keep up the good work!"</p>
                            <footer class="blockquote-footer">Sarah M., Kikuyu</footer>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <h5><img src="assets/images/logo.png" alt="<?php echo SITE_NAME; ?>" height="25" class="me-2"><?php echo SITE_NAME; ?></h5>
                    <p>Your trusted source for fresh poultry products and equipment.</p>
                </div>
                <div class="col-md-4">
                    <h5>Contact Us</h5>
                    <p><i class="fas fa-phone"></i> +254 706 468 271</p>
                    <p><i class="fas fa-envelope"></i> info@cuzzipoultry.co.ke</p>
                    <p><i class="fas fa-map-marker-alt"></i> Luanda, Vihiga</p>
                </div>
                <div class="col-md-4">
                    <h5>Follow Us</h5>
                    <div>
                        <a href="#" class="text-white me-3"><i class="fab fa-facebook fa-2x"></i></a>
                        <a href="#" class="text-white me-3"><i class="fab fa-twitter fa-2x"></i></a>
                        <a href="#" class="text-white me-3"><i class="fab fa-instagram fa-2x"></i></a>
                        <a href="https://wa.me/254706468271" target="_blank" class="text-white" title="Chat with us on WhatsApp">
                            <i class="fab fa-whatsapp fa-2x"></i>
                        </a>
                    </div>
                </div>
            </div>
            <hr class="bg-white">
            <div class="text-center">
                <p>&copy; 2024 <?php echo SITE_NAME; ?>. All rights reserved.</p>
            </div>
        </div>
    </footer>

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

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/main.js"></script>
    
    <!-- Floating WhatsApp Button -->
    <a href="https://wa.me/254706468271" target="_blank" class="whatsapp-float" title="Chat with us on WhatsApp">
        <i class="fab fa-whatsapp"></i>
    </a>
    
    <style>
        .whatsapp-float {
            position: fixed;
            width: 60px;
            height: 60px;
            bottom: 40px;
            right: 40px;
            background-color: #25d366;
            color: #FFF;
            border-radius: 50px;
            text-align: center;
            font-size: 30px;
            box-shadow: 2px 2px 6px rgba(0,0,0,0.4);
            z-index: 1000;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            transition: all 0.3s ease;
        }
        
        .whatsapp-float:hover {
            background-color: #128C7E;
            transform: scale(1.1);
        }
        
        @media (max-width: 768px) {
            .whatsapp-float {
                width: 50px;
                height: 50px;
                bottom: 30px;
                right: 30px;
                font-size: 24px;
            }
        }
    </style>
</body>
</html>
