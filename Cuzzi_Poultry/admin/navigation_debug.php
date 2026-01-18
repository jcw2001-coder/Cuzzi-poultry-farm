<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Navigation Debug</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <!-- Navigation Test -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="dashboard.php">
                <i class="fas fa-egg"></i> <?php echo SITE_NAME; ?>
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="../index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="dashboard.php">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="manage_products.php">Products</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="manage_orders.php">Orders</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="manage_customers.php">Customers</a>
                    </li>
                </ul>
                
                <ul class="navbar-nav">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user-shield"></i> Admin User
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item active" href="dashboard.php">Admin Dashboard</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="../logout.php">Logout</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h5>Navigation Debug Test</h5>
                    </div>
                    <div class="card-body">
                        <h6>Test Navigation Links:</h6>
                        <ul>
                            <li><a href="dashboard.php">Dashboard</a></li>
                            <li><a href="manage_products.php">Manage Products</a></li>
                            <li><a href="manage_orders.php">Manage Orders</a></li>
                            <li><a href="manage_customers.php">Manage Customers</a></li>
                        </ul>
                        
                        <h6>Bootstrap Version Check:</h6>
                        <p>Bootstrap 5.3.0 should be loaded</p>
                        
                        <h6>JavaScript Console Check:</h6>
                        <p>Open browser console (F12) and check for JavaScript errors</p>
                        
                        <h6>File Existence Check:</h6>
                        <ul>
                            <li>manage_products.php: <?php echo file_exists('manage_products.php') ? '✅ Exists' : '❌ Missing'; ?></li>
                            <li>manage_orders.php: <?php echo file_exists('manage_orders.php') ? '✅ Exists' : '❌ Missing'; ?></li>
                            <li>manage_customers.php: <?php echo file_exists('manage_customers.php') ? '✅ Exists' : '❌ Missing'; ?></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Test Bootstrap functionality
        document.addEventListener('DOMContentLoaded', function() {
            console.log('Bootstrap loaded:', typeof bootstrap !== 'undefined');
            console.log('Bootstrap version:', bootstrap.Version);
            
            // Test dropdown functionality
            const dropdown = document.querySelector('[data-bs-toggle="dropdown"]');
            if (dropdown) {
                const dropdownInstance = new bootstrap.Dropdown(dropdown);
                console.log('Dropdown initialized:', dropdownInstance);
            }
            
            // Test collapse functionality
            const collapse = document.querySelector('[data-bs-toggle="collapse"]');
            if (collapse) {
                const collapseInstance = new bootstrap.Collapse(collapse);
                console.log('Collapse initialized:', collapseInstance);
            }
        });
    </script>
</body>
</html>
