<?php
session_start();
header('Content-Type: application/json');

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['status' => 'error', 'message' => 'User not authenticated.']);
    exit();
}

$data = json_decode(file_get_contents("php://input"), true);

// Validate inputs from the frontend
if (!isset($data['amount']) || !isset($data['subject']) || !isset($data['message'])) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Missing required fields.']);
    exit();
}

$amount = intval($data['amount']);
$subject = filter_var($data['subject'], FILTER_SANITIZE_STRING);
$message = filter_var($data['message'], FILTER_SANITIZE_STRING);
$userId = $_SESSION['user_id'];

// PayMongo API keys - **REPLACE WITH YOUR ACTUAL KEYS**
$paymongo_secret_key = 'sk_test_w3Xf2n4jG6T8qY5c7mP0e1B9oZk5lR'; // Replace with your PayMongo Secret Key
$paymongo_public_key = 'pk_test_yA3e3p9XJvN5FmG1qVvT9zR3Q'; // Replace with your PayMongo Public Key

// PayMongo API endpoint for Checkout Sessions
$api_url = 'https://api.paymongo.com/v1/checkout_sessions';

// The URL you want to redirect to after a successful payment.
// PayMongo will replace {CHECKOUT_SESSION_ID} with the actual session ID.
$base_url = "http" . (isset($_SERVER['HTTPS']) ? "s" : "") . "://" . $_SERVER['HTTP_HOST'] . "/philexpose/dashboard-member-payment-gcash.php";
$success_url = $base_url . '?status=success&checkout_session_id={CHECKOUT_SESSION_ID}';

// Prepare the data for the PayMongo API call
$payload = [
    'data' => [
        'attributes' => [
            'billing' => [
                'name' => $_SESSION['full_name'], // Assuming you have this in your session
                'email' => $_SESSION['email'],   // Assuming you have this in your session
            ],
            'send_email_receipt' => true,
            'show_description' => true,
            'show_line_items' => true,
            'cancel_url' => $base_url . '?status=cancelled', // URL to redirect to if payment is cancelled
            'success_url' => $success_url,
            'payment_method_types' => ['gcash'],
            'line_items' => [
                [
                    'amount' => $amount,
                    'currency' => 'PHP',
                    'name' => $subject,
                    'quantity' => 1,
                    'description' => $message,
                ],
            ],
        ],
    ],
];

$ch = curl_init($api_url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
    'Authorization: Basic ' . base64_encode($paymongo_secret_key . ':'),
]);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));

$response = curl_exec($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($http_code == 200) {
    $paymongo_response = json_decode($response, true);
    if (isset($paymongo_response['data']['attributes']['checkout_url'])) {
        // Return the checkout_url to the frontend for redirection
        echo json_encode([
            'status' => 'success',
            'checkout_url' => $paymongo_response['data']['attributes']['checkout_url'],
        ]);
    } else {
        http_response_code(500);
        echo json_encode(['status' => 'error', 'message' => 'PayMongo did not return a checkout URL.']);
    }
} else {
    $error_message = 'Failed to create Checkout Session.';
    $paymongo_error = json_decode($response, true);
    if (isset($paymongo_error['errors'][0]['detail'])) {
        $error_message = $paymongo_error['errors'][0]['detail'];
    }
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => $error_message]);
}
