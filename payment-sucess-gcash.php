<?php
// This is the page the user is redirected to after a successful payment.
// It retrieves the transaction details from PayMongo and echoes them.

// Set the API secret key to retrieve payment details.
// IMPORTANT: This should be your secret key, not public.
$secretKey = 'sk_test_4GxLrwg7fd4pSnNepCi9LZFH';

// Check if the checkout session ID is present in the URL.
if (!isset($_GET['session_id'])) {
    die("Error: No checkout session ID found.");
}

$sessionId = $_GET['session_id'];

// Initialize cURL to fetch the checkout session details.
$ch = curl_init("https://api.paymongo.com/v1/checkout_sessions/{$sessionId}");

// Set cURL options for a GET request.
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Content-Type: application/json",
    "Authorization: Basic " . base64_encode($secretKey . ":")
]);

// Execute the cURL request.
$response = curl_exec($ch);

// Check for cURL errors.
if (curl_errno($ch)) {
    die("cURL Error: " . curl_error($ch));
}
curl_close($ch);

// Decode the JSON response into a PHP array.
$responseData = json_decode($response, true);

// Check if the response contains valid data.
if (!isset($responseData['data']['attributes'])) {
    die("Error: Could not retrieve payment details.");
}

$paymentDetails = $responseData['data']['attributes'];

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Successful - Data</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>

<body class="bg-gray-100 flex items-center justify-center min-h-screen">
    <div class="bg-white p-8 rounded-lg shadow-lg text-center max-w-2xl w-full">
        <h1 class="text-4xl font-bold text-green-600 mb-4">✅ Payment Successful!</h1>
        <p class="text-gray-700 text-lg mb-6">Below is the full data returned from the PayMongo API for your transaction.</p>

        <div class="bg-gray-50 p-4 rounded-lg text-left mb-6 overflow-x-auto">
            <h2 class="text-xl font-semibold mb-2">API Response Data</h2>
            <pre class="text-sm"><?php
                                    // Echo the full payment details for debugging
                                    echo htmlspecialchars(json_encode($paymentDetails, JSON_PRETTY_PRINT));
                                    ?></pre>
        </div>

        <a href="dashboard-member-payment-gcash.php" class="bg-green-500 hover:bg-green-600 text-white font-bold py-2 px-4 rounded-full transition duration-300">
            Go to Dashboard
        </a>
    </div>
</body>

</html>