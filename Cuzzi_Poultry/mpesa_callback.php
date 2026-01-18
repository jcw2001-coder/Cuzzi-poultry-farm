<?php
require_once 'config.php';
require_once 'mpesa_functions.php';

// Log callback data for debugging
file_put_contents('mpesa_callback.log', date('Y-m-d H:i:s') . " - " . file_get_contents('php://input') . "\n", FILE_APPEND);

// Get callback data
$json_data = file_get_contents('php://input');
$data = json_decode($json_data, true);

header('Content-Type: application/json');

if (!$data) {
    echo json_encode(['ResultCode' => 1, 'ResultDesc' => 'Invalid JSON data']);
    exit();
}

// Process STK push callback
if (isset($data['Body']['stkCallback'])) {
    $callback = $data['Body']['stkCallback'];
    
    if ($callback['ResultCode'] === '0') {
        // Payment successful
        $checkout_request_id = $callback['CheckoutRequestID'];
        $mpesa_receipt = $callback['MerchantRequestID'];
        $phone = $callback['CallbackMetadata']['Phone'];
        $amount = $callback['CallbackMetadata']['Amount'];
        
        // Verify and update transaction
        if (verify_mpesa_transaction($checkout_request_id, $mpesa_receipt)) {
            echo json_encode(['ResultCode' => 0, 'ResultDesc' => 'Success']);
        } else {
            echo json_encode(['ResultCode' => 1, 'ResultDesc' => 'Transaction verification failed']);
        }
    } else {
        // Payment failed
        $checkout_request_id = $callback['CheckoutRequestID'];
        
        // Update transaction as failed
        global $conn;
        $stmt = $conn->prepare("UPDATE mpesa_transactions SET status = 'failed', error_message = ?, completed_at = NOW() WHERE checkout_request_id = ?");
        $stmt->bind_param("ss", $callback['ResultDesc'], $checkout_request_id);
        $stmt->execute();
        
        echo json_encode(['ResultCode' => $callback['ResultCode'], 'ResultDesc' => $callback['ResultDesc']]);
    }
} else {
    echo json_encode(['ResultCode' => 1, 'ResultDesc' => 'Invalid callback structure']);
}
?>
