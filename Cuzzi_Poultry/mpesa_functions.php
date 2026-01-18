<?php
require_once 'config.php';

// M-Pesa API Configuration
define('MPESA_CONSUMER_KEY', 'your_consumer_key_here');
define('MPESA_CONSUMER_SECRET', 'your_consumer_secret_here');
define('MPESA_PASSKEY', 'your_passkey_here');
define('MPESA_SHORTCODE', 'your_shortcode');
define('MPESA_CALLBACK_URL', 'http://localhost/Cuzzi_Poultry/mpesa_callback.php');

function initiate_mpesa_stk_push($phone, $amount, $order_id) {
    $timestamp = date('YmdHis');
    $password = base64_encode(MPESA_SHORTCODE . MPESA_PASSKEY . $timestamp);
    
    // Prepare STK push request
    $request_data = [
        'BusinessShortCode' => MPESA_SHORTCODE,
        'Password' => $password,
        'Timestamp' => $timestamp,
        'TransactionType' => 'CustomerPayBillOnline',
        'Amount' => round($amount),
        'PartyA' => $phone,
        'PartyB' => MPESA_SHORTCODE,
        'PhoneNumber' => $phone,
        'CallBackURL' => MPESA_CALLBACK_URL,
        'AccountReference' => 'CUZZI' . $order_id,
        'TransactionDesc' => 'Payment for Order #' . $order_id,
        'Remark' => 'Order Payment'
    ];
    
    $json_data = json_encode($request_data);
    
    // Generate signature
    $signature = base64_encode(hash_hmac('sha256', $json_data, MPESA_CONSUMER_SECRET));
    
    // Prepare cURL request
    $ch = curl_init('https://sandbox.safaricom.co.ke/mpesa/stkpush/v1/processrequest');
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Authorization: Bearer ' . get_mpesa_access_token()
    ]);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $json_data);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    
    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    $result = json_decode($response, true);
    
    if ($http_code === 200 && isset($result['ResponseCode']) && $result['ResponseCode'] === '0') {
        // Store transaction details for callback verification
        store_mpesa_transaction($order_id, $result['CheckoutRequestID'], $phone, $amount);
        
        return [
            'success' => true,
            'transaction_id' => $result['CheckoutRequestID'],
            'message' => 'STK push initiated successfully'
        ];
    } else {
        return [
            'success' => false,
            'message' => $result['errorMessage'] ?? 'Failed to initiate STK push',
            'error_code' => $result['ResponseCode'] ?? 'UNKNOWN'
        ];
    }
}

function get_mpesa_access_token() {
    $credentials = base64_encode(MPESA_CONSUMER_KEY . ':' . MPESA_CONSUMER_SECRET);
    
    $ch = curl_init('https://sandbox.safaricom.co.ke/oauth/v1/generate?grant_type=client_credentials');
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Authorization: Basic ' . $credentials]);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, 'grant_type=client_credentials');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    
    $response = curl_exec($ch);
    curl_close($ch);
    
    $result = json_decode($response, true);
    
    return $result['access_token'] ?? '';
}

function store_mpesa_transaction($order_id, $checkout_request_id, $phone, $amount) {
    global $conn;
    
    $stmt = $conn->prepare("INSERT INTO mpesa_transactions (order_id, checkout_request_id, phone, amount, created_at) VALUES (?, ?, ?, ?, NOW())");
    $stmt->bind_param("issd", $order_id, $checkout_request_id, $phone, $amount);
    return $stmt->execute();
}

function verify_mpesa_transaction($checkout_request_id, $mpesa_receipt) {
    global $conn;
    
    $stmt = $conn->prepare("SELECT * FROM mpesa_transactions WHERE checkout_request_id = ? AND mpesa_receipt IS NULL");
    $stmt->bind_param("s", $checkout_request_id);
    $stmt->execute();
    $transaction = $stmt->get_result()->fetch_assoc();
    
    if ($transaction) {
        // Update transaction with receipt
        $stmt = $conn->prepare("UPDATE mpesa_transactions SET mpesa_receipt = ?, status = 'completed', completed_at = NOW() WHERE checkout_request_id = ?");
        $stmt->bind_param("ss", $mpesa_receipt, $checkout_request_id);
        
        if ($stmt->execute()) {
            // Update order status
            $stmt = $conn->prepare("UPDATE orders SET payment_status = 'paid', status = 'confirmed' WHERE id = ?");
            $stmt->bind_param("i", $transaction['order_id']);
            $stmt->execute();
            
            return true;
        }
    }
    
    return false;
}
?>
