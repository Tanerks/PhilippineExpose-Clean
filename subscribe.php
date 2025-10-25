<?php
session_start();
date_default_timezone_set('Asia/Manila');

// Include dependencies
require_once 'assets/includes/database.php';
require 'vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Only handle POST requests
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Sanitize and validate inputs
    $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    $action = filter_input(INPUT_POST, 'action', FILTER_SANITIZE_SPECIAL_CHARS);

    if (empty($email) || $action !== 'subscribe') {
        header("Location: index.php?subscription=invalid");
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header("Location: index.php?subscription=invalid_email");
        exit;
    }

    try {
        // Check if email exists in the database
        $stmt = $con->prepare("SELECT verified FROM subscribers WHERE email = :email");
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        // If already verified
        if ($result && $result['verified'] == 1) {
            header("Location: index.php?subscription=exists");
            exit;
        }

        // Generate verification details
        $verification_code = rand(100000, 999999);
        $expiration = date('Y-m-d H:i:s', strtotime('+2 hours'));


        $_SESSION['verify_email'] = $email;

        // Insert or update subscriber record
        if ($result) {
            $stmt = $con->prepare("
                UPDATE subscribers 
                SET verification_code = :code, expiration = :exp 
                WHERE email = :email
            ");
        } else {
            $stmt = $con->prepare("
                INSERT INTO subscribers (email, verification_code, expiration, verified) 
                VALUES (:email, :code, :exp, 0)
            ");
        }

        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':code', $verification_code);
        $stmt->bindParam(':exp', $expiration);
        $stmt->execute();

        // Send the verification email
        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'ferogentan@gmail.com'; // Your Gmail
            $mail->Password   = 'YOUR_APP_PASSWORD_HERE';

            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = 587;

            $mail->setFrom('noreply@philippineexpose.com', 'Philippine Expose');
            $mail->addAddress($email);

            $mail->isHTML(true);
            $mail->Subject = 'Verify Your Subscription';
            $mail->Body = '
                <div style="font-family: Arial, sans-serif; line-height: 1.6; background-color: #f4f4f4; padding: 20px;">
                    <div style="max-width: 600px; margin: auto; background-color: #ffffff; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                        <div style="padding: 20px; border-bottom: 2px solid #0056b3;">
                            <h2 style="color: #0056b3; margin: 0; text-align: center;">Subscription Verification</h2>
                        </div>
                        <div style="padding: 20px; text-align: center;">
                            <p style="color: #555555; font-size: 16px;">Thank you for subscribing! Here’s your verification code:</p>
                            <h3 style="background-color: #e9ecef; padding: 15px; text-align: center; border-radius: 5px; color: #333; font-size: 32px; letter-spacing: 5px; font-weight: bold; margin: 20px auto;">' . $verification_code . '</h3>
                        </div>
                    </div>
                </div>
            ';
            $mail->AltBody = 'Your verification code for Philippine Expose is: ' . $verification_code;

            $mail->send();

            // ✅ Redirect to verification page after success
            header("Location: verify_subscribers.php?email=" . urlencode($email));
            exit;
        } catch (Exception $e) {
            error_log("Email Error: {$mail->ErrorInfo}");
            header("Location: index.php?subscription=email_failed");
            exit;
        }
    } catch (PDOException $e) {
        error_log("Database Error: " . $e->getMessage());
        header("Location: index.php?subscription=dberror");
        exit;
    }
} else {
    // If accessed without POST
    header("Location: index.php");
    exit;
}
