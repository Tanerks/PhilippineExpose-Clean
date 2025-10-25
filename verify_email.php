<?php
// Ensure this path is correct, use __DIR__ for reliability
require_once "assets/includes/database.php";

// IMPORTANT: Session is no longer needed just to pass a verification success message.
// The successful message will now be passed via a GET parameter.

try {
    // Check if a verification token is present
    if (isset($_GET['token']) && !empty($_GET['token'])) {
        $token = $_GET['token'];

        // 1. Check for token and that the account is NOT active (account_active = 0)
        $stmt = $con->prepare("SELECT id FROM users WHERE verification_token = :token AND account_active = 0 LIMIT 1");
        $stmt->bindParam(':token', $token);
        $stmt->execute();
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            // 2. Mark account as active and clear the token
            $update = $con->prepare("UPDATE users SET account_active = 1, verification_token = NULL WHERE id = :id");
            $update->bindParam(':id', $user['id']);
            $update->execute();

            // 3. Success: Redirect to login.php with a success status parameter
            header("Location: login.php?status=verified");
            exit();
        } else {
            // 4. Invalid, expired, or already-active token
            // Note: This error message is unchanged, using 'error' GET parameter
            header("Location: login.php?error=invalid_token");
            exit();
        }
    }

    // Invalid access (page was accessed without a token)
    else {
        // Redirect to login page without changing the status of any account
        header("Location: login.php");
        exit();
    }
} catch (PDOException $e) {
    // Catch any unexpected database error
    error_log("Database error in verify_email.php: " . $e->getMessage());

    // Redirect to the general database error message
    header("Location: login.php?error=dberror");
    exit();
}
