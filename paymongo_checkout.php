<?php
session_start();

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$userId = $_SESSION['user_id'];
$secretKey = 'YOUR_PAYMONGO_SECRET_KEY'; // Placeholder - DO NOT COMMIT REAL KEY

// Your database connection file
require 'assets/includes/database.php';

// Ensure the request is a POST request
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: dashboard-member-payment-methods.php");
    exit();
}

// Sanitize and validate input from the form
$subject = filter_input(INPUT_POST, 'subject', FILTER_SANITIZE_STRING);
$message = filter_input(INPUT_POST, 'message', FILTER_SANITIZE_STRING);
$amount_php = filter_input(INPUT_POST, 'amount', FILTER_VALIDATE_FLOAT);

if ($amount_php === false || $amount_php <= 0) {
    die("Invalid amount provided.");
}

$amount_centavos = intval($amount_php * 100);

// Get the user's full name from the 'users' table
$payerName = 'Anonymous';
try {
    $stmt = $con->prepare("SELECT first_name, middle_name, last_name FROM users WHERE id = :user_id");
    $stmt->bindParam(':user_id', $userId, PDO::PARAM_INT);
    $stmt->execute();
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {
        $fullName = trim($user['first_name'] . ' ' . $user['middle_name'] . ' ' . $user['last_name']);
        if (!empty($fullName)) {
            $payerName = $fullName;
        }
    }
} catch (PDOException $e) {
    error_log("Database error fetching user name: " . $e->getMessage());
}

$isPaid = 0; // The payment is not yet paid
$paymentId = null;
$paymentMethod = 'GCash'; // Set the payment method here

try {
    // Corrected SQL statement: `payment_method` is now included in the column list
    $stmt = $con->prepare("INSERT INTO payments (user_id, payer_name, subject, message, amount, is_paid, payment_method) VALUES (:user_id, :payer_name, :subject, :message, :amount, :is_paid, :payment_method)");

    // Bind all the parameters, including the new `payment_method`
    $stmt->bindParam(':user_id', $userId);
    $stmt->bindParam(':payer_name', $payerName);
    $stmt->bindParam(':subject', $subject);
    $stmt->bindParam(':message', $message);
    $stmt->bindParam(':amount', $amount_php);
    $stmt->bindParam(':is_paid', $isPaid, PDO::PARAM_INT);
    $stmt->bindParam(':payment_method', $paymentMethod); // Bind the payment method

    $stmt->execute();
    $paymentId = $con->lastInsertId();
} catch (PDOException $e) {
    die("Database insertion failed: " . $e->getMessage());
}

$baseUrl = 'https://0a9ce59d3e4d.ngrok-free.app/philexpose/';

$payload = [
    'data' => [
        'attributes' => [
            'line_items' => [
                [
                    'name' => $subject,
                    'quantity' => 1,
                    'amount' => $amount_centavos,
                    'currency' => 'PHP',
                ],
            ],
            'description' => "Payment ID: {$paymentId} - " . $subject,
            'payment_method_types' => ['gcash'],
            'success_url' => $baseUrl . "payment-gcash-sucess.php?payment_id={$paymentId}&paymongo_session_id={CHECKOUT_SESSION_ID}",
            'cancel_url' => $baseUrl . "payment-gcash-failed.php?payment_id={$paymentId}",
        ],
    ],
];

$ch = curl_init("https://api.paymongo.com/v1/checkout_sessions");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Content-Type: application/json",
    "Authorization: Basic " . base64_encode($secretKey . ":")
]);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));

$response = curl_exec($ch);
$responseData = json_decode($response);
curl_close($ch);

if (isset($responseData->data->attributes->checkout_url)) {
    header("Location: " . $responseData->data->attributes->checkout_url);
    exit();
} else {
    $stmt = $con->prepare("UPDATE payments SET is_paid = -1 WHERE id = :payment_id");
    $stmt->bindParam(':payment_id', $paymentId);
    $stmt->execute();

    echo "Error creating checkout session:<br><pre>" . htmlspecialchars($response) . "</pre>";
}
