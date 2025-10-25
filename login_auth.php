<?php
session_start();
include 'assets/includes/database.php'; // Your PDO connection

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['signin'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        header("Location: login.php?error=emptyfields");
        exit();
    } else {
        try {
            // MODIFIED: Select id, password, role, AND account_active
            // --- In login_auth.php ---

            // CHANGE: FROM 'users' to 'user_auth_view'
            $stmt = $con->prepare("SELECT id, password, role, account_active FROM user_auth_view WHERE email = :email");
            $stmt->bindParam(':email', $email);
            $stmt->execute();
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            // ... rest of the logic remains the same ...

            // Check if user exists AND password is correct
            if ($user && password_verify($password, $user['password'])) {

                // NEW CRITICAL CHECK: Check if the account is active/verified (account_active == 1)
                if ($user['account_active'] == 0) {
                    // Redirect back to login with a specific error/status for unverified account
                    header("Location: login.php?error=notverified");
                    exit();
                }

                // --- SUCCESSFUL LOGIN (Account is verified and password is correct) ---
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_role'] = $user['role']; // Store the user's role in the session

                if ($_SESSION['user_role'] === 'member') {
                    header("Location: dashboard-member.php");
                    exit();
                } elseif ($_SESSION['user_role'] === 'admin') {
                    header("Location: dashboard-admin.php");
                    exit();
                } else {
                    // Handle cases where the role is not defined
                    header("Location: login.php?error=unknownrole");
                    exit();
                }
            } else {
                // Wrong credentials (email not found or wrong password)
                header("Location: login.php?error=wrongcredentials");
                exit();
            }
        } catch (PDOException $e) {
            // Log the error for debugging
            error_log("Database error during login: " . $e->getMessage());
            header("Location: login.php?error=databaseerror");
            exit();
        }
    }
} else {
    // If the script is accessed directly (not via POST), redirect to the login page
    header("Location: login.php");
    exit();
}
