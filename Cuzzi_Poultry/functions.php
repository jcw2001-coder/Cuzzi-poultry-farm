<?php
require_once 'config.php';

// User Functions
function register_user($name, $email, $password, $phone, $address = []) {
    global $conn;
    
    // Check if email exists
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        return false; // Email already exists
    }
    
    // Hash password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    
    // Insert user
    $stmt = $conn->prepare("INSERT INTO users (name, email, password, phone, address_street, address_city, address_county, address_postal_code) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $street = $address['street'] ?? '';
    $city = $address['city'] ?? '';
    $county = $address['county'] ?? '';
    $postal_code = $address['postal_code'] ?? '';
    
    $stmt->bind_param("ssssssss", $name, $email, $hashed_password, $phone, $street, $city, $county, $postal_code);
    
    if ($stmt->execute()) {
        return $conn->insert_id;
    }
    
    return false;
}

function login_user($email, $password) {
    global $conn;
    
    $stmt = $conn->prepare("SELECT id, name, email, password, role FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        
        if (password_verify($password, $user['password'])) {
            // Set session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_role'] = $user['role'];
            
            return $user;
        }
    }
    
    return false;
}

function get_user_by_id($user_id) {
    global $conn;
    
    $stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 1) {
        return $result->fetch_assoc();
    }
    
    return false;
}

// Product Functions
function get_products($category = null, $featured = false, $limit = null) {
    global $conn;
    
    $sql = "SELECT * FROM products WHERE active = 1";
    $params = [];
    $types = '';
    
    if ($category) {
        $sql .= " AND category = ?";
        $params[] = $category;
        $types .= 's';
    }
    
    if ($featured) {
        $sql .= " AND featured = 1";
    }
    
    $sql .= " ORDER BY created_at DESC";
    
    if ($limit) {
        $sql .= " LIMIT ?";
        $params[] = $limit;
        $types .= 'i';
    }
    
    $stmt = $conn->prepare($sql);
    
    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }
    
    $stmt->execute();
    $result = $stmt->get_result();
    
    $products = [];
    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
    
    return $products;
}

function get_product_by_id($product_id) {
    global $conn;
    
    $stmt = $conn->prepare("SELECT * FROM products WHERE id = ? AND active = 1");
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 1) {
        return $result->fetch_assoc();
    }
    
    return false;
}

// Cart Functions
function get_cart($user_id) {
    global $conn;
    
    // Get or create cart
    $stmt = $conn->prepare("SELECT * FROM cart WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        // Create cart
        $stmt = $conn->prepare("INSERT INTO cart (user_id) VALUES (?)");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        
        $cart_id = $conn->insert_id;
    } else {
        $cart = $result->fetch_assoc();
        $cart_id = $cart['id'];
    }
    
    // Get cart items
    $stmt = $conn->prepare("SELECT ci.*, p.stock FROM cart_items ci JOIN products p ON ci.product_id = p.id WHERE ci.cart_id = ?");
    $stmt->bind_param("i", $cart_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $items = [];
    $total = 0;
    
    while ($row = $result->fetch_assoc()) {
        $subtotal = $row['price'] * $row['quantity'];
        $row['subtotal'] = $subtotal;
        $total += $subtotal;
        $items[] = $row;
    }
    
    // Update cart total
    $stmt = $conn->prepare("UPDATE cart SET total_amount = ? WHERE id = ?");
    $stmt->bind_param("di", $total, $cart_id);
    $stmt->execute();
    
    return ['items' => $items, 'total' => $total, 'cart_id' => $cart_id];
}

function add_to_cart($user_id, $product_id, $quantity = 1) {
    global $conn;
    
    $product = get_product_by_id($product_id);
    if (!$product || $product['stock'] < $quantity) {
        return false;
    }
    
    $cart = get_cart($user_id);
    $cart_id = $cart['cart_id'];
    
    // Check if item already in cart
    $stmt = $conn->prepare("SELECT id, quantity FROM cart_items WHERE cart_id = ? AND product_id = ?");
    $stmt->bind_param("ii", $cart_id, $product_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        // Update quantity
        $item = $result->fetch_assoc();
        $new_quantity = $item['quantity'] + $quantity;
        
        if ($product['stock'] < $new_quantity) {
            return false;
        }
        
        $stmt = $conn->prepare("UPDATE cart_items SET quantity = ? WHERE id = ?");
        $stmt->bind_param("ii", $new_quantity, $item['id']);
    } else {
        // Add new item
        $stmt = $conn->prepare("INSERT INTO cart_items (cart_id, product_id, name, price, unit, quantity) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("iisdsi", $cart_id, $product_id, $product['name'], $product['price'], $product['unit'], $quantity);
    }
    
    return $stmt->execute();
}

function update_cart_item($cart_item_id, $quantity) {
    global $conn;
    
    // Check stock
    $stmt = $conn->prepare("SELECT ci.product_id, p.stock FROM cart_items ci JOIN products p ON ci.product_id = p.id WHERE ci.id = ?");
    $stmt->bind_param("i", $cart_item_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0 || $result->fetch_assoc()['stock'] < $quantity) {
        return false;
    }
    
    $stmt = $conn->prepare("UPDATE cart_items SET quantity = ? WHERE id = ?");
    $stmt->bind_param("ii", $quantity, $cart_item_id);
    
    return $stmt->execute();
}

function remove_from_cart($cart_item_id) {
    global $conn;
    
    $stmt = $conn->prepare("DELETE FROM cart_items WHERE id = ?");
    $stmt->bind_param("i", $cart_item_id);
    
    return $stmt->execute();
}

function clear_cart($user_id) {
    global $conn;
    
    $cart = get_cart($user_id);
    $cart_id = $cart['cart_id'];
    
    $stmt = $conn->prepare("DELETE FROM cart_items WHERE cart_id = ?");
    $stmt->bind_param("i", $cart_id);
    
    return $stmt->execute();
}

// Order Functions
function create_order($user_id, $shipping_address, $notes = '') {
    global $conn;
    
    $cart = get_cart($user_id);
    
    if (empty($cart['items'])) {
        return false;
    }
    
    // Create order
    $stmt = $conn->prepare("INSERT INTO orders (user_id, total_amount, shipping_street, shipping_city, shipping_county, shipping_postal_code, shipping_phone, notes) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("idssssss", 
        $user_id, 
        $cart['total'], 
        $shipping_address['street'], 
        $shipping_address['city'], 
        $shipping_address['county'], 
        $shipping_address['postal_code'], 
        $shipping_address['phone'], 
        $notes
    );
    
    if ($stmt->execute()) {
        $order_id = $conn->insert_id;
        
        // Add order items
        foreach ($cart['items'] as $item) {
            $stmt = $conn->prepare("INSERT INTO order_items (order_id, product_id, name, quantity, price, unit) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("iisids", $order_id, $item['product_id'], $item['name'], $item['quantity'], $item['price'], $item['unit']);
            $stmt->execute();
            
            // Update product stock
            $stmt = $conn->prepare("UPDATE products SET stock = stock - ? WHERE id = ?");
            $stmt->bind_param("ii", $item['quantity'], $item['product_id']);
            $stmt->execute();
        }
        
        // Clear cart
        clear_cart($user_id);
        
        return $order_id;
    }
    
    return false;
}

function get_orders($user_id = null, $status = null, $limit = null) {
    global $conn;
    
    $sql = "SELECT o.*, u.name as customer_name, u.email as customer_email FROM orders o LEFT JOIN users u ON o.user_id = u.id";
    $params = [];
    $types = '';
    
    if ($user_id) {
        $sql .= " WHERE o.user_id = ?";
        $params[] = $user_id;
        $types .= 'i';
    } elseif ($status) {
        $sql .= " WHERE o.status = ?";
        $params[] = $status;
        $types .= 's';
    }
    
    $sql .= " ORDER BY o.order_date DESC";
    
    if ($limit) {
        $sql .= " LIMIT ?";
        $params[] = $limit;
        $types .= 'i';
    }
    
    $stmt = $conn->prepare($sql);
    
    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }
    
    $stmt->execute();
    $result = $stmt->get_result();
    
    $orders = [];
    while ($row = $result->fetch_assoc()) {
        $orders[] = $row;
    }
    
    return $orders;
}

function get_order_by_id($order_id, $user_id = null) {
    global $conn;
    
    $sql = "SELECT o.*, u.name as customer_name, u.email as customer_email FROM orders o LEFT JOIN users u ON o.user_id = u.id WHERE o.id = ?";
    $params = [$order_id];
    $types = 'i';
    
    if ($user_id) {
        $sql .= " AND o.user_id = ?";
        $params[] = $user_id;
        $types .= 'i';
    }
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 1) {
        $order = $result->fetch_assoc();
        
        // Get order items
        $stmt = $conn->prepare("SELECT * FROM order_items WHERE order_id = ?");
        $stmt->bind_param("i", $order_id);
        $stmt->execute();
        $items_result = $stmt->get_result();
        
        $order['items'] = [];
        while ($row = $items_result->fetch_assoc()) {
            $order['items'][] = $row;
        }
        
        return $order;
    }
    
    return false;
}

function update_order_status($order_id, $status) {
    global $conn;
    
    $stmt = $conn->prepare("UPDATE orders SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $status, $order_id);
    
    if ($stmt->execute()) {
        if ($status === 'delivered') {
            $stmt = $conn->prepare("UPDATE orders SET delivery_date = NOW() WHERE id = ?");
            $stmt->bind_param("i", $order_id);
            $stmt->execute();
        }
        return true;
    }
    
    return false;
}

// Admin Functions
function get_admin_stats() {
    global $conn;
    
    $stats = [];
    
    // Total customers
    $result = $conn->query("SELECT COUNT(*) as count FROM users WHERE role = 'customer'");
    $stats['total_customers'] = $result->fetch_assoc()['count'];
    
    // Total orders
    $result = $conn->query("SELECT COUNT(*) as count FROM orders");
    $stats['total_orders'] = $result->fetch_assoc()['count'];
    
    // Total products
    $result = $conn->query("SELECT COUNT(*) as count FROM products WHERE active = 1");
    $stats['total_products'] = $result->fetch_assoc()['count'];
    
    // Total revenue
    $result = $conn->query("SELECT SUM(total_amount) as total FROM orders WHERE payment_status = 'paid'");
    $stats['total_revenue'] = $result->fetch_assoc()['total'] ?? 0;
    
    // Low stock products
    $result = $conn->query("SELECT COUNT(*) as count FROM products WHERE stock < 10 AND active = 1");
    $stats['low_stock_count'] = $result->fetch_assoc()['count'];
    
    return $stats;
}

function get_low_stock_products() {
    global $conn;
    
    $stmt = $conn->prepare("SELECT * FROM products WHERE stock < 10 AND active = 1 ORDER BY stock ASC");
    $stmt->execute();
    $result = $stmt->get_result();
    
    $products = [];
    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
    
    return $products;
}

// Enhanced Admin Dashboard Functions
function get_admin_dashboard_data() {
    global $conn;
    
    $data = [];
    
    // Basic stats
    $data['stats'] = get_admin_stats();
    
    // Recent orders with details
    $stmt = $conn->prepare("
        SELECT o.*, COUNT(oi.id) as item_count 
        FROM orders o 
        LEFT JOIN order_items oi ON o.id = oi.order_id 
        GROUP BY o.id 
        ORDER BY o.order_date DESC 
        LIMIT 10
    ");
    $stmt->execute();
    $result = $stmt->get_result();
    $data['recent_orders'] = [];
    while ($row = $result->fetch_assoc()) {
        $data['recent_orders'][] = $row;
    }
    
    // Top selling products
    $stmt = $conn->prepare("
        SELECT p.*, SUM(oi.quantity) as total_sold 
        FROM products p 
        JOIN order_items oi ON p.id = oi.product_id 
        JOIN orders o ON oi.order_id = o.id 
        WHERE o.payment_status = 'paid' 
        GROUP BY p.id 
        ORDER BY total_sold DESC 
        LIMIT 5
    ");
    $stmt->execute();
    $result = $stmt->get_result();
    $data['top_products'] = [];
    while ($row = $result->fetch_assoc()) {
        $data['top_products'][] = $row;
    }
    
    // Monthly revenue (last 6 months)
    $stmt = $conn->prepare("
        SELECT DATE_FORMAT(order_date, '%Y-%m') as month, 
               SUM(total_amount) as revenue,
               COUNT(*) as order_count
        FROM orders 
        WHERE payment_status = 'paid' 
        AND order_date >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
        GROUP BY DATE_FORMAT(order_date, '%Y-%m')
        ORDER BY month ASC
    ");
    $stmt->execute();
    $result = $stmt->get_result();
    $data['monthly_revenue'] = [];
    while ($row = $result->fetch_assoc()) {
        $data['monthly_revenue'][] = $row;
    }
    
    // Recent customers
    $stmt = $conn->prepare("
        SELECT * FROM users 
        WHERE role = 'customer' 
        ORDER BY id DESC 
        LIMIT 5
    ");
    $stmt->execute();
    $result = $stmt->get_result();
    $data['recent_customers'] = [];
    while ($row = $result->fetch_assoc()) {
        $data['recent_customers'][] = $row;
    }
    
    // Order status breakdown
    $stmt = $conn->prepare("
        SELECT status, COUNT(*) as count 
        FROM orders 
        GROUP BY status
    ");
    $stmt->execute();
    $result = $stmt->get_result();
    $data['order_status_breakdown'] = [];
    while ($row = $result->fetch_assoc()) {
        $data['order_status_breakdown'][] = $row;
    }
    
    return $data;
}

// Enhanced Customer Dashboard Functions
function get_customer_dashboard_data($user_id) {
    global $conn;
    
    $data = [];
    
    // Customer info
    $stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $data['customer'] = $result->fetch_assoc();
    
    // Recent orders
    $stmt = $conn->prepare("
        SELECT o.*, COUNT(oi.id) as item_count 
        FROM orders o 
        LEFT JOIN order_items oi ON o.id = oi.order_id 
        WHERE o.user_id = ? 
        GROUP BY o.id 
        ORDER BY o.order_date DESC 
        LIMIT 5
    ");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $data['recent_orders'] = [];
    while ($row = $result->fetch_assoc()) {
        $data['recent_orders'][] = $row;
    }
    
    // Order statistics
    $stmt = $conn->prepare("
        SELECT 
            COUNT(*) as total_orders,
            SUM(total_amount) as total_spent,
            AVG(total_amount) as avg_order_value
        FROM orders 
        WHERE user_id = ? AND payment_status = 'paid'
    ");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $data['order_stats'] = $result->fetch_assoc();
    
    // Order status breakdown
    $stmt = $conn->prepare("
        SELECT status, COUNT(*) as count 
        FROM orders 
        WHERE user_id = ? 
        GROUP BY status
    ");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $data['order_status_breakdown'] = [];
    while ($row = $result->fetch_assoc()) {
        $data['order_status_breakdown'][] = $row;
    }
    
    // Favorite products (most ordered)
    $stmt = $conn->prepare("
        SELECT p.*, SUM(oi.quantity) as order_count 
        FROM products p 
        JOIN order_items oi ON p.id = oi.product_id 
        JOIN orders o ON oi.order_id = o.id 
        WHERE o.user_id = ? AND o.payment_status = 'paid' 
        GROUP BY p.id 
        ORDER BY order_count DESC 
        LIMIT 3
    ");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $data['favorite_products'] = [];
    while ($row = $result->fetch_assoc()) {
        $data['favorite_products'][] = $row;
    }
    
    return $data;
}

// Utility function to get order status color
function get_order_status_color($status) {
    $colors = [
        'pending' => 'warning',
        'processing' => 'info',
        'shipped' => 'primary',
        'delivered' => 'success',
        'cancelled' => 'danger'
    ];
    return $colors[$status] ?? 'secondary';
}

// Utility function to get order status icon
function get_order_status_icon($status) {
    $icons = [
        'pending' => 'clock',
        'processing' => 'cog',
        'shipped' => 'truck',
        'delivered' => 'check-circle',
        'cancelled' => 'times-circle'
    ];
    return $icons[$status] ?? 'question-circle';
}
?>
