<?php
require_once 'config.php';
require_once 'functions.php';
require_once 'mpesa_functions.php';

// Check if user is logged in
if (!is_logged_in()) {
    redirect('login.php');
}

// Get cart data
$cart = get_cart($_SESSION['user_id']);
if (empty($cart['items'])) {
    redirect('products.php');
}

// Get user details
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $phone = clean_input($_POST['phone'] ?? '');
    $amount = floatval($_POST['amount'] ?? 0);
    $order_id = intval($_POST['order_id'] ?? 0);
    
    // Validate input
    if (empty($phone) || $amount <= 0 || $order_id <= 0) {
        $error = 'Please fill in all required fields with valid values.';
    } elseif (!preg_match('/^254\d{9}$/', $phone)) {
        $error = 'Please enter a valid Kenyan phone number (254XXXXXXXXX).';
    } elseif ($amount != $cart['total']) {
        $error = 'Payment amount does not match order total.';
    } else {
        // Create order first if not exists
        if ($order_id === 0) {
            $shipping_address = trim($user['address_street'] . ', ' . $user['address_city'] . ', ' . $user['address_county']);
            $order_id = create_order($_SESSION['user_id'], $shipping_address, 'M-Pesa payment pending');
        }
        
        // Initiate M-Pesa STK Push
        $mpesa_result = initiate_mpesa_stk_push($phone, $amount, $order_id);
        
        if ($mpesa_result['success']) {
            // Update order with M-Pesa transaction details
            $stmt = $conn->prepare("UPDATE orders SET payment_method = 'mpesa', payment_status = 'pending', mpesa_transaction_id = ?, mpesa_phone = ? WHERE id = ?");
            $stmt->bind_param("ssi", $mpesa_result['transaction_id'], $phone, $order_id);
            $stmt->execute();
            
            $success = 'M-Pesa payment initiated! Please check your phone to complete the transaction.';
            redirect('order_confirmation.php?id=' . $order_id);
        } else {
            $error = $mpesa_result['message'] ?? 'M-Pesa payment failed. Please try again.';
        }
    }
}

// Generate order ID for payment
$order_id = $_GET['order_id'] ?? 0;
if ($order_id === 0) {
    // Create order from cart for payment
    $shipping_address = trim($user['address_street'] . ', ' . $user['address_city'] . ', ' . $user['address_county']);
    $order_id = create_order($_SESSION['user_id'], $shipping_address, 'Pending payment');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>M-Pesa Payment - <?php echo SITE_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
    <style>
        .mpesa-header {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            color: white;
            padding: 2rem 0;
            margin-bottom: 2rem;
        }
        .payment-card {
            border: none;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            border-radius: 15px;
            overflow: hidden;
        }
        .mpesa-logo {
            width: 80px;
            height: 80px;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            color: #28a745;
            margin-bottom: 1rem;
        }
        .amount-display {
            font-size: 2.5rem;
            font-weight: bold;
            color: #28a745;
        }
        .phone-input {
            font-size: 1.2rem;
            padding: 1rem;
            border: 2px solid #e9ecef;
            border-radius: 10px;
        }
        .btn-mpesa {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            border: none;
            padding: 1rem 3rem;
            font-size: 1.2rem;
            font-weight: bold;
            border-radius: 50px;
            transition: all 0.3s ease;
        }
        .btn-mpesa:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(40,167,69,0.3);
        }
        .order-summary {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 1.5rem;
        }
        .loading-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.8);
            display: none;
            z-index: 9999;
            justify-content: center;
            align-items: center;
        }
        .spinner {
            width: 50px;
            height: 50px;
            border: 5px solid #f3f3f3;
            border-top: 5px solid #28a745;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    </style>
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

    <!-- M-Pesa Header -->
    <div class="mpesa-header text-center">
        <div class="container">
            <div class="mpesa-logo">
                <i class="fas fa-mobile-alt"></i>
            </div>
            <h2 class="mb-0">M-Pesa Payment</h2>
            <p class="lead">Secure mobile money payment</p>
        </div>
    </div>

    <!-- Payment Content -->
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="payment-card">
                    <div class="card-body p-5">
                        <?php if (isset($error)): ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <?php echo $error; ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>
                        
                        <?php if (isset($success)): ?>
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <?php echo $success; ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>

                        <form method="POST" id="mpesaForm">
                            <input type="hidden" name="order_id" value="<?php echo $order_id; ?>">
                            
                            <div class="text-center mb-4">
                                <div class="amount-display">
                                    KES <?php echo number_format($cart['total'], 2); ?>
                                </div>
                                <p class="text-muted">Order Total Amount</p>
                            </div>

                            <div class="mb-4">
                                <label class="form-label fs-5">M-Pesa Phone Number</label>
                                <div class="input-group">
                                    <span class="input-group-text">+254</span>
                                    <input type="tel" class="form-control phone-input" name="phone" 
                                           value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>"
                                           placeholder="712345678" maxlength="9" required>
                                </div>
                                <div class="form-text">Enter the M-Pesa registered phone number</div>
                            </div>

                            <div class="text-center">
                                <button type="submit" class="btn btn-success btn-mpesa btn-lg">
                                    <i class="fas fa-lock me-2"></i>
                                    Pay with M-Pesa
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            
            <!-- Order Summary -->
            <div class="col-lg-4">
                <div class="order-summary">
                    <h5 class="mb-3">Order Summary</h5>
                    
                    <div class="mb-3">
                        <small class="text-muted">Items</small>
                        <h4><?php echo count($cart['items']); ?></h4>
                    </div>
                    
                    <div class="mb-3">
                        <small class="text-muted">Total Amount</small>
                        <h4 class="text-success">KES <?php echo number_format($cart['total'], 2); ?></h4>
                    </div>
                    
                    <hr>
                    
                    <h6 class="mb-3">Order Items:</h6>
                    <div style="max-height: 300px; overflow-y: auto;">
                        <?php foreach ($cart['items'] as $item): ?>
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <div>
                                    <strong><?php echo htmlspecialchars($item['name']); ?></strong>
                                    <br>
                                    <small class="text-muted"><?php echo $item['quantity']; ?> × <?php echo format_price($item['price']); ?></small>
                                </div>
                                <div class="text-end">
                                    <strong><?php echo format_price($item['subtotal']); ?></strong>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <div class="mt-3">
                        <small class="text-muted">
                            <i class="fas fa-shield-alt"></i> Secured by M-Pesa
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Loading Overlay -->
    <div class="loading-overlay" id="loadingOverlay">
        <div class="text-center text-white">
            <div class="spinner mb-3"></div>
            <h4>Processing M-Pesa Payment...</h4>
            <p>Please check your phone for STK push prompt</p>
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
                    <p>Secure M-Pesa payment platform</p>
                </div>
                <div class="col-md-4">
                    <h5>Contact Us</h5>
                    <p><i class="fas fa-phone"></i> +254 706 468 271</p>
                    <p><i class="fas fa-envelope"></i> info@cuzzipoultry.co.ke</p>
                    <p><i class="fas fa-map-marker-alt"></i> Luanda, Vihiga</p>
                </div>
                <div class="col-md-4">
                    <h5>Payment Support</h5>
                    <p><i class="fab fa-whatsapp"></i> <a href="https://wa.me/254706468271" target="_blank" class="text-white">WhatsApp Help</a></p>
                    <p><i class="fas fa-headset"></i> 24/7 Support</p>
                    <p><i class="fas fa-shield-alt"></i> Secure Payments</p>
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
        // Show loading overlay when form is submitted
        document.getElementById('mpesaForm').addEventListener('submit', function() {
            document.getElementById('loadingOverlay').style.display = 'flex';
        });
        
        // Load cart data
        document.addEventListener('DOMContentLoaded', function() {
            updateCartCount();
            loadCartItems();
        });
        
        // Auto-hide loading overlay after 30 seconds (fallback)
        setTimeout(function() {
            document.getElementById('loadingOverlay').style.display = 'none';
        }, 30000);
    </script>
</body>
</html>
