<?php
require_once 'config.php';
require_once 'functions.php';

echo "<h1>🛒 Cart Update Debug</h1>";

// Test cart functionality
echo "<h2>🔧 Testing Cart Functions</h2>";

// Simulate customer login
if (!is_logged_in()) {
    // Create a test customer session for debugging
    $_SESSION['user_id'] = 1; // Test customer ID
    $_SESSION['user_name'] = 'Test Customer';
    $_SESSION['user_role'] = 'customer';
    echo "<p style='color: orange;'>⚠️ Created test customer session for debugging</p>";
}

// Test getting cart
echo "<h3>📋 Current Cart Contents:</h3>";
$cart = get_cart($_SESSION['user_id'] ?? 1);
if ($cart && !empty($cart['items'])) {
    echo "<div style='background: #f8f9fa; padding: 15px; border-radius: 8px; margin: 10px 0;'>";
    foreach ($cart['items'] as $item) {
        echo "<div style='border: 1px solid #ddd; padding: 10px; margin: 5px 0; border-radius: 5px;'>";
        echo "<strong>Product:</strong> " . htmlspecialchars($item['name']) . "<br>";
        echo "<strong>Quantity:</strong> " . $item['quantity'] . "<br>";
        echo "<strong>Price:</strong> " . format_price($item['price']) . "<br>";
        echo "<strong>Subtotal:</strong> " . format_price($item['price'] * $item['quantity']) . "<br>";
        echo "<strong>Stock Available:</strong> " . $item['stock'] . "<br>";
        echo "</div>";
    }
    echo "<div style='background: #e9ecef; padding: 15px; border-radius: 8px; margin: 10px 0;'>";
    echo "<strong>Cart Total:</strong> " . format_price($cart['total']) . "<br>";
    echo "</div>";
    echo "</div>";
} else {
    echo "<p style='color: red;'>❌ Cart is empty or not found</p>";
}

// Test update function
echo "<h3>🔄 Testing Update Function:</h3>";
if (isset($_GET['test_update'])) {
    $item_id = intval($_GET['item_id'] ?? 1);
    $new_quantity = intval($_GET['quantity'] ?? 2);
    
    echo "<p>Testing update: Item ID $item_id, New Quantity: $new_quantity</p>";
    
    // Check if item exists in cart
    $item_exists = false;
    foreach ($cart['items'] as $item) {
        if ($item['id'] == $item_id) {
            $item_exists = true;
            echo "<p style='color: green;'>✅ Found item in cart: " . htmlspecialchars($item['name']) . " (Current quantity: " . $item['quantity'] . ")</p>";
            break;
        }
    }
    
    if (!$item_exists) {
        echo "<p style='color: red;'>❌ Item ID $item_id not found in cart</p>";
    } else {
        // Test the update function
        $result = update_cart_item($item_id, $new_quantity);
        
        if ($result) {
            echo "<p style='color: green;'>✅ Update successful!</p>";
            
            // Refresh cart to verify
            $updated_cart = get_cart($_SESSION['user_id'] ?? 1);
            foreach ($updated_cart['items'] as $item) {
                if ($item['id'] == $item_id) {
                    echo "<p style='color: blue;'>🔄 Updated quantity: " . $item['quantity'] . "</p>";
                    break;
                }
            }
        } else {
            echo "<p style='color: red;'>❌ Update failed</p>";
        }
    }
}

// Test API response
echo "<h3>🌐 Testing API Response:</h3>";
if (isset($_GET['test_api'])) {
    // Simulate API call
    $_POST['action'] = 'update';
    $_POST['item_id'] = intval($_GET['item_id'] ?? 1);
    $_POST['quantity'] = intval($_GET['quantity'] ?? 2);
    
    echo "<p>Simulating API call with:</p>";
    echo "<pre>";
    echo "Action: " . $_POST['action'] . "\n";
    echo "Item ID: " . $_POST['item_id'] . "\n";
    echo "Quantity: " . $_POST['quantity'] . "\n";
    echo "</pre>";
    
    // Call the actual API function
    ob_start();
    include 'api/cart.php';
    $api_output = ob_get_clean();
    
    echo "<h4>API Output:</h4>";
    echo "<pre style='background: #f0f0f0; padding: 10px; border-radius: 5px;'>";
    echo htmlspecialchars($api_output);
    echo "</pre>";
}

echo "<div style='margin-top: 30px;'>";
echo "<h3>🔧 Debug Actions:</h3>";
echo "<a href='?test_update=1&item_id=1&quantity=3' class='btn btn-primary'>Test Update Function</a><br><br>";
echo "<a href='?test_api=1&item_id=1&quantity=3' class='btn btn-info'>Test API Response</a><br><br>";
echo "<a href='products.php' class='btn btn-success'>Go to Products Page</a>";
echo "</div>";

echo "<h3>💡 Common Issues:</h3>";
echo "<div style='background: #fff3cd; padding: 15px; border-radius: 8px; border-left: 4px solid #ffc107;'>";
echo "<ul>";
echo "<li><strong>Not logged in:</strong> Customer must be logged in to update cart</li>";
echo "<li><strong>Item not in cart:</strong> Item must exist in customer's cart</li>";
echo "<li><strong>Stock issues:</strong> Cannot update beyond available stock</li>";
echo "<li><strong>Session timeout:</strong> Cart session may have expired</li>";
echo "<li><strong>API path:</strong> Check if api/cart.php is accessible</li>";
echo "</ul>";
echo "</div>";

// Clear test session
if (isset($_GET['clear_session'])) {
    session_destroy();
    echo "<p style='color: green;'>✅ Test session cleared</p>";
    echo "<script>window.location.href = 'debug_cart.php';</script>";
    exit;
}
?>
