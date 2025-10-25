<?php
session_start();
require_once "assets/includes/database.php";

// Make sure the session key matches exactly what you set during login
if (!isset($_SESSION['user_id'])) {
    die("❌ Not logged in");
}

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $payer_name = $_POST['payer_name'];
    $subject = $_POST['subject'];
    $message = $_POST['message'];
    $amount = $_POST['amount'];
    $payment_method = $_POST['payment_method'];
    $payment_date = date('Y-m-d H:i:s'); // use the correct variable name

    $sql = "INSERT INTO payments (user_id, payer_name, subject, message, amount, payment_method, payment_date) 
            VALUES (:user_id, :payer_name, :subject, :message, :amount, :payment_method, :payment_date)";

    $stmt = $con->prepare($sql);
    $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
    $stmt->bindParam(':payer_name', $payer_name);
    $stmt->bindParam(':subject', $subject);
    $stmt->bindParam(':message', $message);
    $stmt->bindParam(':amount', $amount);
    $stmt->bindParam(':payment_method', $payment_method);
    $stmt->bindParam(':payment_date', $payment_date);

    if ($stmt->execute()) {
        echo "✅ Payment record saved.";
    } else {
        echo "❌ Failed to save payment.";
    }
}
