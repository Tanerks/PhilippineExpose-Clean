<?php
require 'assets/includes/database.php';
require 'vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo 'invalid';
        exit();
    }

    // Generate a 6-digit verification code
    $verificationCode = rand(100000, 999999);

    // Optional: Store the code in your database if needed
    // Example:
    // $stmt = $con->prepare("INSERT INTO newsletter_subscribers (email, code) VALUES (?, ?)");
    // $stmt->execute([$email, $verificationCode]);

    // Send verification email
    $mail = new PHPMailer(true);
    try {
        // Server settings
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'ferogentan@gmail.com'; // Your Gmail
        $mail->Password   = 'YOUR_APP_PASSWORD_HERE';  // Your App Password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        // Recipients
        $mail->setFrom('noreply@philippineexpose.com', 'Philippine Expose');
        $mail->addAddress($email);

        // Content
        $mail->isHTML(true);
        $mail->Subject = 'Your Philippine Expose Verification Code';
        $mail->Body    = "
            <h2>Thank you for subscribing to Philippine Expose!</h2>
            <p>Your verification code is:</p>
            <h1 style='color: #2b2b2b;'>$verificationCode</h1>
            <p>Please enter this code in the verification field to confirm your subscription.</p>
        ";
        $mail->AltBody = "Your verification code is: $verificationCode";

        $mail->send();
        echo 'success';
    } catch (Exception $e) {
        echo 'Mailer Error: ' . $mail->ErrorInfo;
    }
}
