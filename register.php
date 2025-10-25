<?php
// CRITICAL FIX 1: Start the session at the very beginning
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

require 'vendor/autoload.php'; // Include Composer autoloader
include 'assets/includes/database.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['signup'])) {
    // Retrieve form data
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $firstName = ucwords(strtolower($_POST['first_name']));
    $middleName = !empty($_POST['middle_name']) ? ucwords(strtolower($_POST['middle_name'])) : null;
    $lastName = ucwords(strtolower($_POST['last_name']));
    $contact_number = $_POST['contact_number'];
    $street_address = $_POST['street_address'];
    $region_id = $_POST['region_id'];
    $province_id = $_POST['province_id'];
    $city_id = $_POST['city_id'];
    $barangay_id = $_POST['barangay_id'];

    // Validation
    if (
        empty($email) || empty($password) || empty($confirm_password) ||
        empty($firstName) || empty($lastName) || empty($contact_number) ||
        empty($street_address) || empty($region_id) || empty($province_id) ||
        empty($city_id) || empty($barangay_id)
    ) {
        $error = "All fields are required.";
        // On error, we don't set the session, but we still redirect.
        header("Location: verification_register.php?registration_error=" . urlencode($error));
        exit();
    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match.";
        header("Location: verification_register.php?registration_error=" . urlencode($error));
        exit();
    } elseif (
        strlen($password) < 8 ||
        !preg_match('/[A-Z]/', $password) ||
        !preg_match('/[0-9]/', $password) ||
        !preg_match('/[^a-zA-Z0-9\s]/', $password)
    ) {
        $error = "Password does not meet the requirements.";
        header("Location: verification_register.php?registration_error=" . urlencode($error));
        exit();
    }

    try {
        // Check if email exists
        $stmt = $con->prepare("SELECT COUNT(*) FROM users WHERE email = :email");
        $stmt->bindParam(':email', $email);
        $stmt->execute();

        if ($stmt->fetchColumn() > 0) {
            $error = "Email address already exists.";
            header("Location: verification_register.php?registration_error=" . urlencode($error));
            exit();
        }

        // Hash password and insert user
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $verification_token = bin2hex(random_bytes(32));

        $stmt = $con->prepare("INSERT INTO users (email, password, first_name, middle_name, last_name, contact_number, street_address, region_id, province_id, city_id, barangay_id, registration_date, verification_token)
                              VALUES (:email, :password, :first_name, :middle_name, :last_name, :contact_number, :street_address, :region_id, :province_id, :city_id, :barangay_id, NOW(), :verification_token)");
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':password', $hashed_password);
        $stmt->bindParam(':first_name', $firstName);
        $stmt->bindParam(':middle_name', $middleName);
        $stmt->bindParam(':last_name', $lastName);
        $stmt->bindParam(':contact_number', $contact_number);
        $stmt->bindParam(':street_address', $street_address);
        $stmt->bindParam(':region_id', $region_id);
        $stmt->bindParam(':province_id', $province_id);
        $stmt->bindParam(':city_id', $city_id);
        $stmt->bindParam(':barangay_id', $barangay_id);
        $stmt->bindParam(':verification_token', $verification_token);
        $stmt->execute();

        // CRITICAL FIX 2: Set the email in the session after successful database insertion
        $_SESSION['user_email'] = $email;

        $verificationLink = " https://82641680253c.ngrok-free.app/philexpose/verify_email.php?token=" . urlencode($verification_token);

        // Send verification email
        $mail = new PHPMailer(true);

        try {
            $mail->SMTPDebug = SMTP::DEBUG_OFF;
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'ferogentan@gmail.com';
            $mail->Password   = 'YOUR_APP_PASSWORD_HERE';

            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = 587;

            $mail->setFrom('noreply@yourdomain.com', 'Philippine Expose');
            $mail->addAddress($email, $firstName . ' ' . $lastName);

            $mail->isHTML(true);
            $mail->Subject = 'Verify Your Email Address';
            $mail->Body    = 'Please click the following link to verify your email: <a href="' . htmlspecialchars($verificationLink) . '">' . htmlspecialchars($verificationLink) . '</a>';
            $mail->AltBody = 'Please copy and paste this link in your browser: ' . $verificationLink;

            $mail->send();

            $success = "Registration successful! Please check your email to verify your account.";
            header("Location: verification_register.php?registration_success=" . urlencode($success));
            exit();
        } catch (Exception $e) {
            $error = "Registration successful, but email sending failed: {$mail->ErrorInfo}";
            header("Location: verification_register.php?registration_error=" . urlencode($error));
            exit();
        }
    } catch (PDOException $e) {
        $error = "Database error: " . $e->getMessage();
        header("Location: verification_register.php?registration_error=" . urlencode($error));
        exit();
    }
} else {
    // Redirect any direct access to verification_register.php with modal
    $error = "Invalid access to registration page.";
    header("Location: verification_register.php?registration_error=" . urlencode($error));
    exit();
}
