<?php
// payment-gcash-failed.php

// This is the page the user is redirected to if the payment fails or is canceled.
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Failed</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>

<body class="bg-gray-100 flex items-center justify-center min-h-screen">
    <div class="bg-white p-8 rounded-lg shadow-lg text-center max-w-md w-full">
        <h1 class="text-4xl font-bold text-red-600 mb-4">❌ Payment Failed</h1>
        <p class="text-gray-700 text-lg mb-6">We were unable to process your payment. Please try again or contact support.</p>
        <a href="dashboard-member-payment-gcash.php" class="bg-red-500 hover:bg-red-600 text-white font-bold py-2 px-4 rounded-full transition duration-300">
            Try Again
        </a>
    </div>
</body>

</html>