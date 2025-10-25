<?php
// Start the session to maintain state
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

require 'vendor/autoload.php'; // Include Composer autoloader
include 'assets/includes/database.php'; // Database connection file

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

// Check if the request is a POST request and if the email field is present
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['email'])) {
    $email = trim($_POST['email']);

    // 1. Validate Email
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid or missing email address.";
        header("Location: verification_register.php?registration_error=" . urlencode($error));
        exit();
    }

    try {
        // 2. Fetch User and Token from Database
        // FIX 1: Changed 'verification_status' to 'account_active' based on the database schema.
        $stmt = $con->prepare("SELECT verification_token, account_active, first_name, last_name FROM users WHERE email = :email");
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user) {
            $error = "The email address provided is not registered.";
            header("Location: verification_register.php?registration_error=" . urlencode($error));
            exit();
        }

        // Check if the account is already verified
        // FIX 2: Check the 'account_active' key instead of the non-existent 'verification_status'
        if ($user['account_active'] == 1) {
            $error = "Your account is already verified. You may log in.";
            header("Location: verification_register.php?registration_error=" . urlencode($error));
            exit();
        }

        $verification_token = $user['verification_token'];
        $firstName = $user['first_name'];
        $lastName = $user['last_name'];

        // --- 3. Send Verification Email ---

        $verificationLink = " https://82641680253c.ngrok-free.app/philexpose/verify_email.php?token=" . urlencode($verification_token);

        $mail = new PHPMailer(true);

        try {
            // Server settings (Use the same settings from register.php)
            $mail->SMTPDebug = SMTP::DEBUG_OFF;
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'ferogentan@gmail.com';
            $mail->Password   = 'YOUR_APP_PASSWORD_HERE';

            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = 587;

            // Recipients
            $mail->setFrom('noreply@yourdomain.com', 'Philippine Expose');
            $mail->addAddress($email, $firstName . ' ' . $lastName);

            // Content
            $mail->isHTML(true);
            $mail->Subject = 'Resend: Verify Your Email Address';
            $mail->Body    = 'A verification link was requested for your account. Please click the following link to verify your email: <a href="' . htmlspecialchars($verificationLink) . '">' . htmlspecialchars($verificationLink) . '</a>';
            $mail->AltBody = 'Please copy and paste this link in your browser: ' . $verificationLink;

            $mail->send();

            // Success: Set the email in the session and redirect
            $_SESSION['user_email'] = $email;
            $success = "Verification link has been successfully resent to " . htmlspecialchars($email) . ".";
            header("Location: verification_register.php?resend=success&registration_success=" . urlencode($success));
            exit();
        } catch (Exception $e) {
            // Email sending failed
            $error = "Email resending failed: " . $mail->ErrorInfo;
            header("Location: verification_register.php?registration_error=" . urlencode($error));
            exit();
        }
    } catch (PDOException $e) {
        // Revert to a friendly error message now that the cause has been identified and fixed
        $error = "Database error: Could not complete the resend request.";
        // For debugging: $error = "DATABASE ERROR: " . $e->getMessage();
        header("Location: verification_register.php?registration_error=" . urlencode($error));
        exit();
    }
} else {
    // If accessed without POST data
    $error = "Invalid request method.";
    header("Location: verification_register.php?registration_error=" . urlencode($error));
    exit();
}
