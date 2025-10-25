<?php
session_start();

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: dashboard-member-payment-gcash.php");
    exit();
}

$userId = $_SESSION['user_id'];

require 'assets/includes/database.php';

$message = '';
try {
    // Find the latest unpaid payment for the current user
    $stmt = $con->prepare("SELECT id FROM payments WHERE user_id = :user_id AND is_paid = 0 ORDER BY payment_date DESC LIMIT 1");
    $stmt->bindParam(':user_id', $userId, PDO::PARAM_INT);
    $stmt->execute();
    $payment = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($payment) {
        $paymentId = $payment['id'];

        // Update the 'is_paid' column to 1 (Yes) for the found payment
        $updateStmt = $con->prepare("UPDATE payments SET is_paid = 1 WHERE id = :payment_id");
        $updateStmt->bindParam(':payment_id', $paymentId, PDO::PARAM_INT);
        $updateStmt->execute();

        if ($updateStmt->rowCount() > 0) {
            $message = "Your last pending payment has been successfully updated to 'paid'.";
        } else {
            $message = "Payment record not found or already processed.";
        }
    } else {
        $message = "No pending payments found for your account.";
    }
} catch (PDOException $e) {
    die("Database update failed: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Status</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container mt-5">
        <div class="card shadow-lg p-5 text-center">
            <h1 class="text-4xl font-bold text-success mb-4">✅ Payment Processed!</h1>
            <p class="text-gray-700 text-lg mb-4">Your payment has been received and processed. Thank you!</p>
            <p class="text-success font-medium"><?php echo htmlspecialchars($message); ?></p>
            <a href="dashboard-member-payment-methods.php" class="btn btn-primary mt-4">Return to Dashboard</a>
        </div>
    </div>
</body>

</html>