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

// Handle different actions
$action = $_SERVER['REQUEST_METHOD'] === 'GET' ? 'get' : ($_POST['action'] ?? 'get');


switch ($action) {
    case 'get':
        // Get cart contents
        $cart = get_cart($user_id);
        echo json_encode(['success' => true, 'items' => $cart['items'], 'total' => $cart['total']]);
        break;
        
    case 'add':
        // Add item to cart
        $product_id = intval($_POST['product_id'] ?? 0);
        $quantity = intval($_POST['quantity'] ?? 1);
        
        if ($product_id <= 0 || $quantity <= 0) {
            echo json_encode(['success' => false, 'message' => 'Invalid product or quantity']);
            break;
        }
        
        if (add_to_cart($user_id, $product_id, $quantity)) {
            echo json_encode(['success' => true, 'message' => 'Item added to cart']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to add item to cart']);
        }
        break;
        
    case 'update':
        // Update cart item quantity
        $item_id = intval($_POST['item_id'] ?? 0);
        $quantity = intval($_POST['quantity'] ?? 1);
        
        if ($item_id <= 0 || $quantity <= 0) {
            echo json_encode(['success' => false, 'message' => 'Invalid item or quantity']);
            break;
        }
        
        if (update_cart_item($item_id, $quantity)) {
            echo json_encode(['success' => true, 'message' => 'Cart updated']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to update cart']);
        }
        break;
        
    case 'remove':
        // Remove item from cart
        $item_id = intval($_POST['item_id'] ?? 0);
        
        if ($item_id <= 0) {
            echo json_encode(['success' => false, 'message' => 'Invalid item']);
            break;
        }
        
        if (remove_from_cart($item_id)) {
            echo json_encode(['success' => true, 'message' => 'Item removed from cart']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to remove item']);
        }
        break;
        
    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
        break;
}
?>
