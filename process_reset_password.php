<?php
session_start();
require 'db_connection.php'; // Include your database connection file

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = filter_var($_POST['token'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $newPassword = $_POST['new_password'];
    $confirmNewPassword = $_POST['confirm_new_password'];

    if ($newPassword !== $confirmNewPassword) {
        $_SESSION['reset_password_error'] = "New passwords do not match.";
        header("Location: reset_password.php?token=" . $token);
        exit();
    }

    if (strlen($newPassword) < 8) {
        $_SESSION['reset_password_error'] = "New password must be at least 8 characters long.";
        header("Location: reset_password.php?token=" . $token);
        exit();
    }

    // Check if the token is valid and not expired
    $stmt = $con->prepare("SELECT id FROM users WHERE reset_token = ? AND reset_token_expiry > NOW()");
    $stmt->execute([$token]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {
        // Hash the new password
        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);

        // Update the user's password and invalidate the token
        $stmt = $con->prepare("UPDATE users SET password = ?, reset_token = NULL, reset_token_expiry = NULL WHERE id = ?");
        $stmt->execute([$hashedPassword, $user['id']]);

        $_SESSION['reset_password_message'] = "Your password has been successfully reset. You can now log in with your new password.";
        header("Location: login.php");
        exit();
    } else {
        $_SESSION['reset_password_error'] = "Invalid or expired reset token.";
        header("Location: login.php");
        exit();
    }
} else {
    header("Location: login.php");
    exit();
}
