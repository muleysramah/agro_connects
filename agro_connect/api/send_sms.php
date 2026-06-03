<?php
// api/send_sms.php
// This endpoint can be called to send SMS notifications to farmers

header('Content-Type: application/json');

require_once '../config/database.php';

// API configuration for Africa's Talking (example)
// Sign up at https://africastalking.com/ for actual SMS service
$api_key = 'YOUR_API_KEY'; // Replace with actual API key
$username = 'YOUR_USERNAME'; // Replace with actual username

function sendSMS($phone, $message) {
    global $username, $api_key;
    
    // Format phone number (remove leading 0, add 233)
    if (substr($phone, 0, 1) == '0') {
        $phone = '233' . substr($phone, 1);
    }
    
    // Africa's Talking API endpoint
    $url = 'https://api.africastalking.com/version1/messaging';
    
    $data = array(
        'username' => $username,
        'to' => $phone,
        'message' => $message
    );
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, array(
        'ApiKey: ' . $api_key,
        'Content-Type: application/x-www-form-urlencoded'
    ));
    
    $response = curl_exec($ch);
    curl_close($ch);
    
    return $response;
}

// Example usage: When a product is added or buyer sends a message
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $phone = $_POST['phone'] ?? '';
    $message = $_POST['message'] ?? '';
    
    if ($phone && $message) {
        $result = sendSMS($phone, $message);
        
        // Log SMS
        $stmt = $pdo->prepare("INSERT INTO sms_logs (phone, message, status) VALUES (?, ?, 'sent')");
        $stmt->execute([$phone, $message]);
        
        echo json_encode(['success' => true, 'response' => $result]);
    } else {
        echo json_encode(['success' => false, 'error' => 'Missing phone or message']);
    }
} else {
    echo json_encode(['success' => false, 'error' => 'POST method required']);
}
?>