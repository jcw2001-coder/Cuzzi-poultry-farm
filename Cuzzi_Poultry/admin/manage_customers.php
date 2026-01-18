<?php
require_once '../config.php';
require_once '../functions.php';

// Check if user is logged in and is admin
if (!is_logged_in() || !is_admin()) {
    redirect('../index.php');
}

// Handle customer actions
$action = $_GET['action'] ?? 'view';
$message = '';
$error = '';

switch ($action) {
    case 'edit':
        $customer_id = intval($_GET['id'] ?? 0);
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = clean_input($_POST['name'] ?? '');
            $email = clean_input($_POST['email'] ?? '');
            $phone = clean_input($_POST['phone'] ?? '');
            $role = clean_input($_POST['role'] ?? 'customer');
            $street = clean_input($_POST['street'] ?? '');
            $city = clean_input($_POST['city'] ?? '');
            $county = clean_input($_POST['county'] ?? '');
            $postal_code = clean_input($_POST['postal_code'] ?? '');
            
            // Validation
            if (empty($name) || empty($email) || empty($phone)) {
                $error = 'Please fill in all required fields.';
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $error = 'Please enter a valid email address.';
            } elseif (!preg_match('/^254\d{9}$/', $phone)) {
                $error = 'Phone number must start with 254 and be 12 digits.';
            } else {
                $stmt = $conn->prepare("UPDATE users SET name = ?, email = ?, phone = ?, role = ?, address_street = ?, address_city = ?, address_county = ?, address_postal_code = ? WHERE id = ?");
                $stmt->bind_param("ssssssssi", $name, $email, $phone, $role, $street, $city, $county, $postal_code, $customer_id);
                
                if ($stmt->execute()) {
                    $message = 'Customer updated successfully!';
                } else {
                    $error = 'Failed to update customer: ' . $stmt->error;
                }
            }
        } else {
            // Get customer data for editing
            $stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
            $stmt->bind_param("i", $customer_id);
            $stmt->execute();
            $customer = $stmt->get_result()->fetch_assoc();
        }
        break;
        
    case 'delete':
        $customer_id = intval($_GET['id'] ?? 0);
        
        if ($customer_id > 0) {
            // Check if customer has orders
            $stmt = $conn->prepare("SELECT COUNT(*) as count FROM orders WHERE user_id = ?");
            $stmt->bind_param("i", $customer_id);
            $stmt->execute();
            $order_count = $stmt->get_result()->fetch_assoc()['count'];
            
            if ($order_count > 0) {
                $error = 'Cannot delete customer - they have existing orders.';
            } else {
                $stmt = $conn->prepare("DELETE FROM users WHERE id = ? AND role = 'customer'");
                $stmt->bind_param("i", $customer_id);
                
                if ($stmt->execute()) {
                    $message = 'Customer deleted successfully!';
                } else {
                    $error = 'Failed to delete customer: ' . $stmt->error;
                }
            }
        }
        break;
        
    case 'toggle_status':
        $customer_id = intval($_GET['id'] ?? 0);
        $status = $_GET['status'] ?? 'active';
        
        if ($customer_id > 0) {
            // For customers, we can add a "blocked" status or similar
            $stmt = $conn->prepare("UPDATE users SET status = ? WHERE id = ?");
            $stmt->bind_param("si", $status, $customer_id);
            
            if ($stmt->execute()) {
                $message = 'Customer status updated successfully!';
            } else {
                $error = 'Failed to update customer status: ' . $stmt->error;
            }
        }
        break;
}

// Get customers with filters
$search = clean_input($_GET['search'] ?? '');
$role_filter = clean_input($_GET['role'] ?? '');
$date_from = clean_input($_GET['date_from'] ?? '');

$query = "SELECT * FROM users WHERE role = 'customer'";
$params = [];
$types = "";

if (!empty($search)) {
    $query .= " AND (name LIKE ? OR email LIKE ? OR phone LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $types .= "sss";
}

if (!empty($role_filter)) {
    $query .= " AND role = ?";
    $params[] = $role_filter;
    $types .= "s";
}

if (!empty($date_from)) {
    $query .= " AND DATE(created_at) >= ?";
    $params[] = $date_from;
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
$customers = $stmt->get_result();

// Get customer statistics
$stmt = $conn->prepare("SELECT role, COUNT(*) as count FROM users WHERE role = 'customer' GROUP BY role");
$stmt->execute();
$role_stats = $stmt->get_result();

$stmt = $conn->prepare("SELECT COUNT(*) as count FROM users WHERE role = 'customer' AND DATE(created_at) >= DATE_SUB(NOW(), INTERVAL 30 DAY)");
$stmt->execute();
$new_customers = $stmt->get_result()->fetch_assoc()['count'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Customers - Admin - <?php echo SITE_NAME; ?></title>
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
                        <a class="nav-link" href="manage_products.php">Products</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="manage_orders.php">Orders</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="manage_customers.php">Customers</a>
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
                <!-- Statistics -->
                <div class="card">
                    <div class="card-header bg-info text-white">
                        <h6 class="mb-0"><i class="fas fa-users"></i> Customer Statistics</h6>
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-3">
                            <span>Total Customers</span>
                            <span class="badge bg-primary"><?php echo $customers->num_rows; ?></span>
                        </div>
                        
                        <div class="d-flex justify-content-between mb-3">
                            <span>New (30 days)</span>
                            <span class="badge bg-success"><?php echo $new_customers; ?></span>
                        </div>
                        
                        <h6>Customer Roles</h6>
                        <?php while ($stat = $role_stats->fetch_assoc()): ?>
                            <div class="d-flex justify-content-between mb-2">
                                <span><?php echo ucfirst($stat['role']); ?></span>
                                <span class="badge bg-info"><?php echo $stat['count']; ?></span>
                            </div>
                        <?php endwhile; ?>
                    </div>
                </div>
                
                <!-- Search and Filter -->
                <div class="card mt-3">
                    <div class="card-header bg-primary text-white">
                        <h6 class="mb-0"><i class="fas fa-filter"></i> Search & Filter</h6>
                    </div>
                    <div class="card-body">
                        <form method="GET" class="mb-3">
                            <div class="mb-3">
                                <label class="form-label">Search Customers</label>
                                <input type="text" class="form-control" name="search" value="<?php echo htmlspecialchars($search); ?>" 
                                       placeholder="Name, email, or phone...">
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Registration Date From</label>
                                <input type="date" class="form-control" name="date_from" value="<?php echo htmlspecialchars($date_from); ?>">
                            </div>
                            
                            <button type="submit" class="btn btn-primary w-100">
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
                
                <?php if ($action === 'edit' && isset($customer)): ?>
                    <!-- Edit Customer Form -->
                    <div class="card">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">
                                <i class="fas fa-edit"></i> Edit Customer
                            </h5>
                        </div>
                        <div class="card-body">
                            <form method="POST">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Full Name *</label>
                                        <input type="text" class="form-control" name="name" 
                                               value="<?php echo htmlspecialchars($customer['name'] ?? ''); ?>" required>
                                    </div>
                                    
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Email Address *</label>
                                        <input type="email" class="form-control" name="email" 
                                               value="<?php echo htmlspecialchars($customer['email'] ?? ''); ?>" required>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Phone Number *</label>
                                        <input type="tel" class="form-control" name="phone" 
                                               value="<?php echo htmlspecialchars($customer['phone'] ?? ''); ?>" required>
                                        <div class="form-text">Format: 254XXXXXXXXX</div>
                                    </div>
                                    
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Role</label>
                                        <select class="form-select" name="role">
                                            <option value="customer" <?php echo (isset($customer['role']) && $customer['role'] === 'customer') ? 'selected' : ''; ?>>Customer</option>
                                            <option value="admin" <?php echo (isset($customer['role']) && $customer['role'] === 'admin') ? 'selected' : ''; ?>>Admin</option>
                                        </select>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Street Address</label>
                                        <input type="text" class="form-control" name="street" 
                                               value="<?php echo htmlspecialchars($customer['address_street'] ?? ''); ?>">
                                    </div>
                                    
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">City</label>
                                        <input type="text" class="form-control" name="city" 
                                               value="<?php echo htmlspecialchars($customer['address_city'] ?? ''); ?>">
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">County</label>
                                        <input type="text" class="form-control" name="county" 
                                               value="<?php echo htmlspecialchars($customer['address_county'] ?? ''); ?>">
                                    </div>
                                    
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Postal Code</label>
                                        <input type="text" class="form-control" name="postal_code" 
                                               value="<?php echo htmlspecialchars($customer['address_postal_code'] ?? ''); ?>">
                                    </div>
                                </div>
                                
                                <div class="d-grid gap-2 d-md-flex">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save"></i> Update Customer
                                    </button>
                                    <a href="?action=view" class="btn btn-secondary">
                                        <i class="fas fa-times"></i> Cancel
                                    </a>
                                </div>
                            </form>
                        </div>
                    </div>
                <?php else: ?>
                    <!-- Customers List -->
                    <div class="card">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">
                                <i class="fas fa-users"></i> All Customers
                                <span class="badge bg-light text-dark ms-2"><?php echo $customers->num_rows; ?></span>
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped table-hover">
                                    <thead>
                                        <tr>
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th>Phone</th>
                                            <th>Role</th>
                                            <th>Registration Date</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if ($customers->num_rows > 0): ?>
                                            <?php while ($customer = $customers->fetch_assoc()): ?>
                                                <tr>
                                                    <td>
                                                        <strong><?php echo htmlspecialchars($customer['name']); ?></strong>
                                                        <?php if ($customer['role'] === 'admin'): ?>
                                                            <i class="fas fa-crown text-warning"></i>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td><?php echo htmlspecialchars($customer['email']); ?></td>
                                                    <td><?php echo htmlspecialchars($customer['phone']); ?></td>
                                                    <td>
                                                        <span class="badge bg-<?php echo ($customer['role'] === 'admin') ? 'danger' : 'info'; ?>">
                                                            <?php echo ucfirst($customer['role']); ?>
                                                        </span>
                                                    </td>
                                                    <td><?php echo date('d-M-Y', strtotime($customer['created_at'] ?? $customer['id'])); ?></td>
                                                    <td>
                                                        <div class="btn-group" role="group">
                                                            <a href="?action=edit&id=<?php echo $customer['id']; ?>" class="btn btn-sm btn-outline-primary">
                                                                <i class="fas fa-edit"></i>
                                                            </a>
                                                            <button onclick="confirmDelete(<?php echo $customer['id']; ?>)" class="btn btn-sm btn-outline-danger">
                                                                <i class="fas fa-trash"></i>
                                                            </button>
                                                        </div>
                                                    </td>
                                                </tr>
                                            <?php endwhile; ?>
                                        <?php else: ?>
                                            <tr>
                                                <td colspan="6" class="text-center text-muted">
                                                    <i class="fas fa-users fa-3x mb-3"></i>
                                                    <p>No customers found</p>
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

    <!-- Footer -->
    <footer class="footer mt-5">
        <div class="container">
            <div class="text-center">
                <p>&copy; 2024 <?php echo SITE_NAME; ?>. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function confirmDelete(customerId) {
            if (confirm('Are you sure you want to delete this customer? This action cannot be undone.')) {
                window.location.href = '?action=delete&id=' + customerId;
            }
        }
    </script>
</body>
</html>
