<?php

require 'assets/includes/database.php'; // Include your database connection file
require 'vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['forgot_password_error'] = "Invalid email format.";
        header("Location: forgot_password.php");
        exit();
    }

    // Check if the email exists in the database
    $stmt = $con->prepare("SELECT id AS id FROM user_register_view WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {
        // --- SUCCESS BRANCH (User found) ---

        // Generate a unique token
        $token = bin2hex(random_bytes(32));
        $now = new DateTime('now', new DateTimeZone('Asia/Manila'));
        $now->add(new DateInterval('PT30M')); // Add 30 minutes
        $expiry = $now->format('Y-m-d H:i:s');

        // Store the token in the database
        try {
            $stmt = $con->prepare("CALL update_reset_token(?, ?, ?)");
            $stmt->execute([$token, $expiry, $email]);
        } catch (PDOException $e) {
            $_SESSION['forgot_password_error'] = "A database error occurred during token generation.";
            error_log("DATABASE ERROR during token update: " . $e->getMessage());
            header("Location: forgot_password.php");
            exit();
        }


        // Create the reset link
        $resetLink = "https://82641680253c.ngrok-free.app/philexpose/reset_password.php?token=" . $token; // Replace with your actual domain

        // Send the email using PHPMailer
        $mail = new PHPMailer(true);

        try {
            //Server settings
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'ferogentan@gmail.com'; // Your Gmail address
            $mail->Password   = 'YOUR_APP_PASSWORD_HERE';

            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = 587;

            //Recipients
            $mail->addAddress($email);
            $mail->setFrom('noreply@yourdomain.com', 'Philippine Expose');

            //Content
            $mail->isHTML(true);
            $mail->Subject = 'Password Reset Request';
            $mail->Body    = '<p>You have requested a password reset for your account.</p>
                              <p>Please click the following link to reset your password:</p>
                              <p><a href="' . $resetLink . '">' . $resetLink . '</a></p>
                              <p>This link will expire in 30 minutes.</p>
                              <p>If you did not request a password reset, please ignore this email.</p>';
            $mail->AltBody = 'You have requested a password reset for your account. Please copy and paste the following link into your browser to reset your password: ' . $resetLink . ' This link will expire in 30 minutes. If you did not request a password reset, please ignore this email.';

            $mail->send();
            $_SESSION['forgot_password_message'] = "A password reset link has been sent to your email address.";
        } catch (Exception $e) {
            $_SESSION['forgot_password_error'] = "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
        }

        header("Location: forgot_password.php");
        exit();
    } else {
        // --- FAILURE BRANCH (User not found) ---
        // For security, we often show a generic success message even here, 
        // but sticking to your original logic:
        $_SESSION['forgot_password_error'] = "No user found with that email address.";
        header("Location: forgot_password.php");
        exit();
    }
} else {
    header("Location: forgot_password.php");
    exit();
}
