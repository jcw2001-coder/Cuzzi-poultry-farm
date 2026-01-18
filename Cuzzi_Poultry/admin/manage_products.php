<?php
require_once '../config.php';
require_once '../functions.php';

// Check if user is logged in and is admin
if (!is_logged_in() || !is_admin()) {
    redirect('../index.php');
}

// Handle product actions
$action = $_GET['action'] ?? 'view';
$message = '';
$error = '';

switch ($action) {
    case 'add':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = clean_input($_POST['name'] ?? '');
            $description = clean_input($_POST['description'] ?? '');
            $category = clean_input($_POST['category'] ?? '');
            $price = floatval($_POST['price'] ?? 0);
            $unit = clean_input($_POST['unit'] ?? '');
            $stock = intval($_POST['stock'] ?? 0);
            $featured = isset($_POST['featured']) ? 1 : 0;
            $active = isset($_POST['active']) ? 1 : 0;
            
            // Validation
            if (empty($name) || empty($description) || empty($category) || $price <= 0 || empty($unit) || $stock < 0) {
                $error = 'Please fill in all required fields with valid values.';
            } else {
                // Handle image upload
                $image = 'default-product.jpg';
                if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                    $upload_dir = '../assets/images/products/';
                    if (!is_dir($upload_dir)) {
                        mkdir($upload_dir, 0755, true);
                    }
                    
                    $file_name = time() . '_' . basename($_FILES['image']['name']);
                    $target_path = $upload_dir . $file_name;
                    
                    if (move_uploaded_file($_FILES['image']['tmp_name'], $target_path)) {
                        $image = 'assets/images/products/' . $file_name;
                    }
                }
                
                $stmt = $conn->prepare("INSERT INTO products (name, description, category, price, unit, stock, image, featured, active) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
                $stmt->bind_param("sssdissi", $name, $description, $category, $price, $unit, $stock, $image, $featured, $active);
                
                if ($stmt->execute()) {
                    $message = 'Product added successfully!';
                    $action = 'view';
                } else {
                    $error = 'Failed to add product: ' . $stmt->error;
                }
            }
        }
        break;
        
    case 'edit':
        $product_id = intval($_GET['id'] ?? 0);
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = clean_input($_POST['name'] ?? '');
            $description = clean_input($_POST['description'] ?? '');
            $category = clean_input($_POST['category'] ?? '');
            $price = floatval($_POST['price'] ?? 0);
            $unit = clean_input($_POST['unit'] ?? '');
            $stock = intval($_POST['stock'] ?? 0);
            $featured = isset($_POST['featured']) ? 1 : 0;
            $active = isset($_POST['active']) ? 1 : 0;
            
            // Validation
            if (empty($name) || empty($description) || empty($category) || $price <= 0 || empty($unit) || $stock < 0) {
                $error = 'Please fill in all required fields with valid values.';
            } else {
                // Handle image upload
                $image = $_POST['existing_image'] ?? '';
                if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                    $upload_dir = '../assets/images/products/';
                    if (!is_dir($upload_dir)) {
                        mkdir($upload_dir, 0755, true);
                    }
                    
                    $file_name = time() . '_' . basename($_FILES['image']['name']);
                    $target_path = $upload_dir . $file_name;
                    
                    if (move_uploaded_file($_FILES['image']['tmp_name'], $target_path)) {
                        $image = 'assets/images/products/' . $file_name;
                    }
                }
                
                $stmt = $conn->prepare("UPDATE products SET name = ?, description = ?, category = ?, price = ?, unit = ?, stock = ?, image = ?, featured = ?, active = ? WHERE id = ?");
                $stmt->bind_param("sssdissiii", $name, $description, $category, $price, $unit, $stock, $image, $featured, $active, $product_id);
                
                if ($stmt->execute()) {
                    $message = 'Product updated successfully!';
                    $action = 'view';
                } else {
                    $error = 'Failed to update product: ' . $stmt->error;
                }
            }
        } else {
            // Get product data for editing
            $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
            $stmt->bind_param("i", $product_id);
            $stmt->execute();
            $product = $stmt->get_result()->fetch_assoc();
        }
        break;
        
    case 'delete':
        $product_id = intval($_GET['id'] ?? 0);
        
        if ($product_id > 0) {
            $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
            $stmt->bind_param("i", $product_id);
            
            if ($stmt->execute()) {
                $message = 'Product deleted successfully!';
            } else {
                $error = 'Failed to delete product: ' . $stmt->error;
            }
        }
        break;
        
    case 'toggle_status':
        $product_id = intval($_GET['id'] ?? 0);
        $status = $_GET['status'] ?? 'active';
        
        if ($product_id > 0) {
            $field = ($status === 'active') ? 'active' : 'featured';
            $value = ($_GET['value'] === '1') ? 1 : 0;
            
            $stmt = $conn->prepare("UPDATE products SET $field = ? WHERE id = ?");
            $stmt->bind_param("ii", $value, $product_id);
            
            if ($stmt->execute()) {
                $message = 'Product status updated successfully!';
            } else {
                $error = 'Failed to update product status: ' . $stmt->error;
            }
        }
        break;
}

// Get products for listing
$search = clean_input($_GET['search'] ?? '');
$category_filter = clean_input($_GET['category'] ?? '');

$query = "SELECT * FROM products";
$params = [];
$types = "";

if (!empty($search)) {
    $query .= " WHERE name LIKE ? OR description LIKE ?";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $types .= "ss";
}

if (!empty($category_filter)) {
    $query .= (empty($params) ? " WHERE" : " AND") . " category = ?";
    $params[] = $category_filter;
    $types .= "s";
}

$query .= " ORDER BY id DESC";

if (!empty($params)) {
    $stmt = $conn->prepare($query);
    $stmt->bind_param($types, ...$params);
} else {
    $stmt = $conn->prepare($query);
}

$stmt->execute();
$products = $stmt->get_result();

// Get categories for filter
$categories = ['chicken', 'eggs', 'feeds', 'equipment'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Products - Admin - <?php echo SITE_NAME; ?></title>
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
                        <a class="nav-link" href="dashboard.php">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="manage_products.php">Products</a>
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
                            <i class="fas fa-user"></i> <?php echo $_SESSION['user_name']; ?>
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="../logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3">
                <div class="card">
                    <div class="card-header bg-success text-white">
                        <h6 class="mb-0"><i class="fas fa-tasks"></i> Product Actions</h6>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <a href="?action=add" class="btn btn-success">
                                <i class="fas fa-plus"></i> Add Product
                            </a>
                            <a href="?action=view" class="btn btn-primary">
                                <i class="fas fa-list"></i> All Products
                            </a>
                        </div>
                    </div>
                </div>
                
                <!-- Search and Filter -->
                <div class="card mt-3">
                    <div class="card-header bg-info text-white">
                        <h6 class="mb-0"><i class="fas fa-filter"></i> Search & Filter</h6>
                    </div>
                    <div class="card-body">
                        <form method="GET" class="mb-3">
                            <div class="mb-3">
                                <label class="form-label">Search Products</label>
                                <input type="text" class="form-control" name="search" value="<?php echo htmlspecialchars($search); ?>" placeholder="Search by name or description...">
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Category</label>
                                <select class="form-select" name="category">
                                    <option value="">All Categories</option>
                                    <?php foreach ($categories as $cat): ?>
                                        <option value="<?php echo $cat; ?>" <?php echo ($category_filter === $cat) ? 'selected' : ''; ?>>
                                            <?php echo ucfirst($cat); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            
                            <button type="submit" class="btn btn-info w-100">
                                <i class="fas fa-search"></i> Search
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            
            <!-- Main Content -->
            <div class="col-md-9">
                <?php if ($message): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <?php echo $message; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <?php if ($error): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <?php echo $error; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <?php if ($action === 'add' || ($action === 'edit' && isset($product))): ?>
                    <!-- Add/Edit Product Form -->
                    <div class="card">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">
                                <i class="fas fa-<?php echo ($action === 'add') ? 'plus' : 'edit'; ?>"></i> 
                                <?php echo ($action === 'add') ? 'Add New Product' : 'Edit Product'; ?>
                            </h5>
                        </div>
                        <div class="card-body">
                            <form method="POST" enctype="multipart/form-data">
                                <?php if ($action === 'edit'): ?>
                                    <input type="hidden" name="existing_image" value="<?php echo htmlspecialchars($product['image'] ?? ''); ?>">
                                <?php endif; ?>
                                
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Product Name *</label>
                                        <input type="text" class="form-control" name="name" 
                                               value="<?php echo htmlspecialchars($product['name'] ?? ''); ?>" required>
                                    </div>
                                    
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Category *</label>
                                        <select class="form-select" name="category" required>
                                            <?php foreach ($categories as $cat): ?>
                                                <option value="<?php echo $cat; ?>" <?php echo (isset($product['category']) && $product['category'] === $cat) ? 'selected' : ''; ?>>
                                                    <?php echo ucfirst($cat); ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">Description *</label>
                                    <textarea class="form-control" name="description" rows="4" required><?php echo htmlspecialchars($product['description'] ?? ''); ?></textarea>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Price (KES) *</label>
                                        <input type="number" class="form-control" name="price" 
                                               value="<?php echo htmlspecialchars($product['price'] ?? ''); ?>" 
                                               step="0.01" min="0" required>
                                    </div>
                                    
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Unit *</label>
                                        <input type="text" class="form-control" name="unit" 
                                               value="<?php echo htmlspecialchars($product['unit'] ?? ''); ?>" required>
                                    </div>
                                    
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Stock Quantity *</label>
                                        <input type="number" class="form-control" name="stock" 
                                               value="<?php echo htmlspecialchars($product['stock'] ?? ''); ?>" 
                                               min="0" required>
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">Product Image</label>
                                    <input type="file" class="form-control" name="image" accept="image/*">
                                    <?php if ($action === 'edit' && !empty($product['image'])): ?>
                                        <div class="mt-2">
                                            <img src="../<?php echo $product['image']; ?>" alt="Product" class="img-thumbnail" style="max-height: 100px;">
                                            <small class="d-block text-muted">Current image</small>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="featured" 
                                                   <?php echo (isset($product['featured']) && $product['featured']) ? 'checked' : ''; ?>>
                                            <label class="form-check-label">Featured Product</label>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-6 mb-3">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="active" 
                                                   <?php echo (!isset($product['active']) || $product['active']) ? 'checked' : ''; ?>>
                                            <label class="form-check-label">Active</label>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="d-grid gap-2 d-md-flex">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save"></i> 
                                        <?php echo ($action === 'add') ? 'Add Product' : 'Update Product'; ?>
                                    </button>
                                    <a href="?action=view" class="btn btn-secondary">
                                        <i class="fas fa-times"></i> Cancel
                                    </a>
                                </div>
                            </form>
                        </div>
                    </div>
                <?php else: ?>
                    <!-- Products List -->
                    <div class="card">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">
                                <i class="fas fa-list"></i> All Products
                                <span class="badge bg-light text-dark ms-2"><?php echo $products->num_rows; ?></span>
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped table-hover">
                                    <thead>
                                        <tr>
                                            <th>Image</th>
                                            <th>Name</th>
                                            <th>Category</th>
                                            <th>Price</th>
                                            <th>Stock</th>
                                            <th>Status</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if ($products->num_rows > 0): ?>
                                            <?php while ($product = $products->fetch_assoc()): ?>
                                                <tr>
                                                    <td>
                                                        <?php if (!empty($product['image'])): ?>
                                                            <img src="../<?php echo $product['image']; ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" 
                                                                 class="img-thumbnail" style="max-height: 50px;">
                                                        <?php else: ?>
                                                            <i class="fas fa-image text-muted fa-2x"></i>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td>
                                                        <strong><?php echo htmlspecialchars($product['name']); ?></strong>
                                                        <?php if ($product['featured']): ?>
                                                            <i class="fas fa-star text-warning"></i>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td><span class="badge bg-info"><?php echo ucfirst($product['category']); ?></span></td>
                                                    <td><?php echo format_price($product['price']); ?></td>
                                                    <td>
                                                        <span class="<?php echo ($product['stock'] < 10) ? 'text-danger' : 'text-success'; ?>">
                                                            <?php echo $product['stock']; ?> <?php echo $product['unit']; ?>
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-<?php echo $product['active'] ? 'success' : 'secondary'; ?>">
                                                            <?php echo $product['active'] ? 'Active' : 'Inactive'; ?>
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <div class="btn-group" role="group">
                                                            <a href="?action=edit&id=<?php echo $product['id']; ?>" class="btn btn-sm btn-outline-primary">
                                                                <i class="fas fa-edit"></i>
                                                            </a>
                                                            <button onclick="confirmDelete(<?php echo $product['id']; ?>)" class="btn btn-sm btn-outline-danger">
                                                                <i class="fas fa-trash"></i>
                                                            </button>
                                                            <button onclick="toggleStatus(<?php echo $product['id']; ?>, 'active', <?php echo $product['active'] ? '0' : '1'; ?>)" 
                                                                    class="btn btn-sm btn-<?php echo $product['active'] ? 'outline-warning' : 'outline-success'; ?>">
                                                                <i class="fas fa-<?php echo $product['active'] ? 'eye-slash' : 'eye'; ?>"></i>
                                                            </button>
                                                        </div>
                                                    </td>
                                                </tr>
                                            <?php endwhile; ?>
                                        <?php else: ?>
                                            <tr>
                                                <td colspan="7" class="text-center text-muted">
                                                    <i class="fas fa-box-open fa-3x mb-3"></i>
                                                    <p>No products found</p>
                                                    <a href="?action=add" class="btn btn-primary">
                                                        <i class="fas fa-plus"></i> Add Your First Product
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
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
                <h5><img src="../assets/images/logo.png" alt="<?php echo SITE_NAME; ?>" height="25" class="me-2"><?php echo SITE_NAME; ?></h5>
                <p>Product Management System</p>
            </div>
            <div class="col-md-4">
                <h5>Contact Us</h5>
                <p><i class="fas fa-phone"></i> +254 706 468 271</p>
                <p><i class="fas fa-envelope"></i> info@cuzzipoultry.co.ke</p>
                <p><i class="fas fa-map-marker-alt"></i> Luanda, Vihiga</p>
            </div>
            <div class="col-md-4">
                <h5>Quick Actions</h5>
                <p><i class="fas fa-plus"></i> Add Products</p>
                <p><i class="fas fa-chart-line"></i> View Analytics</p>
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
<script>
    function confirmDelete(productId) {
        if (confirm('Are you sure you want to delete this product?')) {
            window.location.href = '?action=delete&id=' + productId;
        }
    }
    
    function toggleStatus(productId, status, value) {
        window.location.href = '?action=toggle_status&id=' + productId + '&status=' + status + '&value=' + value;
    }
</script>
</body>
</html>
