<?php
require_once 'config.php';
require_once 'functions.php';

// Check if user is logged in
if (!is_logged_in()) {
    redirect('login.php');
}

// Get category filter
$category = $_GET['category'] ?? null;
$products = get_products($category);

// Get flash message
$flash = get_flash_message();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products - <?php echo SITE_NAME; ?></title>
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
                        <a class="nav-link" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="products.php">Products</a>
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

    <!-- Products Section -->
    <div class="container py-5">
        <h1 class="mb-4">Our Products</h1>
        
        <!-- Category Filter -->
        <div class="row mb-4">
            <div class="col-md-12">
                <div class="d-flex flex-wrap gap-2">
                    <a href="products.php" class="category-btn <?php if (!$category) echo 'active'; ?>">
                        All Products
                    </a>
                    <a href="products.php?category=chicken" class="category-btn <?php if ($category == 'chicken') echo 'active'; ?>">
                        <i class="fas fa-drumstick-bite"></i> Chicken
                    </a>
                    <a href="products.php?category=eggs" class="category-btn <?php if ($category == 'eggs') echo 'active'; ?>">
                        <i class="fas fa-egg"></i> Eggs
                    </a>
                    <a href="products.php?category=feeds" class="category-btn <?php if ($category == 'feeds') echo 'active'; ?>">
                        <i class="fas fa-seedling"></i> Feeds
                    </a>
                    <a href="products.php?category=feeders" class="category-btn <?php if ($category == 'feeders') echo 'active'; ?>">
                        <i class="fas fa-warehouse"></i> Equipment
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Products Grid -->
        <div class="row">
            <?php if (!empty($products)): ?>
                <?php foreach ($products as $product): ?>
                    <div class="col-md-4 mb-4">
                        <div class="card product-card h-100">
                            <div class="card-body">
                                <div class="product-image mb-3">
                                    <img src="assets/images/products/<?php echo $product['category']; ?>-<?php echo $product['id']; ?>.jpg" 
                                         alt="<?php echo htmlspecialchars($product['name']); ?>" 
                                         class="img-fluid rounded product-placeholder"
                                         onerror="this.src='assets/images/products/<?php echo $product['category']; ?>-<?php echo $product['id']; ?>.png'; this.onerror='this.src=\'assets/images/products/placeholder-<?php echo $product['category']; ?>.jpg\'; this.onerror=\'this.src=\'assets/images/products/placeholder-<?php echo $product['category']; ?>.png\'; this.onerror=\'this.src=\'assets/images/products/default-placeholder.jpg\';'">
                                </div>
                                <h5 class="card-title"><?php echo htmlspecialchars($product['name']); ?></h5>
                                <p class="card-text"><?php echo htmlspecialchars($product['description']); ?></p>
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <div class="price-tag"><?php echo format_price($product['price']); ?></div>
                                    <span class="badge bg-success"><?php echo htmlspecialchars($product['unit']); ?></span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <small class="text-muted">Stock: <?php echo $product['stock']; ?></small>
                                    <div class="btn-group" role="group">
                                        <?php if ($product['stock'] > 0): ?>
                                            <button class="btn btn-primary btn-sm" onclick="addToCart(<?php echo $product['id']; ?>, event)">
                                                <i class="fas fa-cart-plus"></i> Add to Cart
                                            </button>
                                        <?php endif; ?>
                                        <?php if (is_admin()): ?>
                                            <a href="admin/manage_products.php?action=edit&id=<?php echo $product['id']; ?>" class="btn btn-outline-warning btn-sm">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <button onclick="confirmDelete(<?php echo $product['id']; ?>)" class="btn btn-outline-danger btn-sm">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                    <?php if ($product['stock'] <= 0): ?>
                                        <button class="btn btn-secondary btn-sm" disabled>Out of Stock</button>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center">
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i> No products found in this category.
                    </div>
                </div>
            <?php endif; ?>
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

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/main.js"></script>
    <script>
        function confirmDelete(productId) {
            if (confirm('Are you sure you want to delete this product? This action cannot be undone.')) {
                window.location.href = 'admin/manage_products.php?action=delete&id=' + productId;
            }
        }
    </script>
    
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
