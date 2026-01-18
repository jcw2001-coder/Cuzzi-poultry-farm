<?php
require_once '../config.php';
require_once '../functions.php';

// Check if user is logged in
if (!is_logged_in()) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit();
}

header('Content-Type: application/json');

$user_id = $_SESSION['user_id'];

// Handle GET requests
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $order_id = intval($_GET['order_id'] ?? 0);
    
    if ($order_id > 0) {
        // Get specific order
        $order = get_order_by_id($order_id, $user_id);
        
        if ($order) {
            echo json_encode(['success' => true, 'order' => $order]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Order not found']);
        }
    } else {
        // Get user's orders
        $orders = get_orders($user_id);
        echo json_encode(['success' => true, 'orders' => $orders]);
    }
    
    exit();
}

// Handle POST requests
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    switch ($action) {
        case 'checkout':
            // Create new order
            $shipping_address = $_POST['shipping_address'] ?? [];
            $notes = $_POST['notes'] ?? '';
            
            // Validate shipping address
            $required_fields = ['street', 'city', 'county', 'phone'];
            foreach ($required_fields as $field) {
                if (empty($shipping_address[$field])) {
                    echo json_encode(['success' => false, 'message' => "Missing required field: $field"]);
                    exit();
                }
            }
            
            $order_id = create_order($user_id, $shipping_address, $notes);
            
            if ($order_id) {
                echo json_encode(['success' => true, 'order_id' => $order_id, 'message' => 'Order created successfully']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to create order']);
            }
            break;
            
        case 'update_status':
            // Update order status (admin only)
            if (!is_admin()) {
                echo json_encode(['success' => false, 'message' => 'Admin access required']);
                break;
            }
            
            $order_id = intval($_POST['order_id'] ?? 0);
            $status = $_POST['status'] ?? '';
            
            $valid_statuses = ['pending', 'confirmed', 'processing', 'shipped', 'delivered', 'cancelled'];
            if (!in_array($status, $valid_statuses)) {
                echo json_encode(['success' => false, 'message' => 'Invalid status']);
                break;
            }
            
            if (update_order_status($order_id, $status)) {
                echo json_encode(['success' => true, 'message' => 'Order status updated']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to update order status']);
            }
            break;
            
        default:
            echo json_encode(['success' => false, 'message' => 'Invalid action']);
            break;
    }
}
?>
