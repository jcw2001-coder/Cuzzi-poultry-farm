<?php
require_once '../config.php';
require_once '../functions.php';

// Check if user is logged in and is admin
if (!is_logged_in() || !is_admin()) {
    redirect('../index.php');
}

$order_id = intval($_GET['id'] ?? 0);

if ($order_id > 0) {
    // Get order details
    $stmt = $conn->prepare("
        SELECT o.*, u.name as customer_name, u.email as customer_email, u.phone as customer_phone,
               u.address_street, u.address_city, u.address_county, u.address_postal_code
        FROM orders o 
        LEFT JOIN users u ON o.user_id = u.id 
        WHERE o.id = ?
    ");
    $stmt->bind_param("i", $order_id);
    $stmt->execute();
    $order = $stmt->get_result()->fetch_assoc();
    
    // Get order items
    $stmt = $conn->prepare("
        SELECT oi.*, p.name as product_name, p.unit 
        FROM order_items oi 
        JOIN products p ON oi.product_id = p.id 
        WHERE oi.order_id = ?
    ");
    $stmt->bind_param("i", $order_id);
    $stmt->execute();
    $order_items = $stmt->get_result();
}

header('Content-Type: application/json');

if (isset($order)) {
    echo json_encode([
        'success' => true,
        'order' => $order,
        'items' => $order_items->fetch_all(MYSQLI_ASSOC)
    ]);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Order not found'
    ]);
}
?>
