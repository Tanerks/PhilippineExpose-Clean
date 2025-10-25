<?php
require 'assets/includes/database.php'; // Include your database connection file

// Enable error reporting for debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
session_start();

$token = $_GET['token'] ?? null;
$error = '';
$success = '';
$user = null; // Initialize $user

if (!$token) {
    $error = "Invalid or missing password reset token.";
} else {
    // Check if the token exists and is not expired
    try {
        // NOTE: The table name must be 'users' to match the UPDATE statement below.
        $stmt = $con->prepare("SELECT id, email FROM users WHERE reset_token = :token AND reset_token_expiry > NOW()");
        $stmt->bindParam(':token', $token, PDO::PARAM_STR);
        $stmt->execute();
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user) {
            $error = "Invalid or expired password reset token.";
        }
    } catch (PDOException $e) {
        $error = "Database error: " . $e->getMessage();
    }
}

if (isset($_POST['new_password']) && isset($_POST['confirm_password']) && $user) {
    $newPassword = $_POST['new_password'];
    $confirmPassword = $_POST['confirm_password'];

    // --- New Password Requirement Check ---
    $min_length = 8;
    // Removed \s from special character regex to enforce standard complexity
    $has_uppercase = preg_match('/[A-Z]/', $newPassword);
    $has_number = preg_match('/[0-9]/', $newPassword);
    $has_special = preg_match('/[^a-zA-Z0-9]/', $newPassword); // Only non-alphanumeric

    if (strlen($newPassword) < $min_length) {
        $error = "New password must be at least {$min_length} characters long.";
    } elseif (!$has_uppercase) {
        $error = "New password must contain at least one uppercase letter.";
    } elseif (!$has_number) {
        $error = "New password must contain at least one number.";
    } elseif (!$has_special) {
        $error = "New password must contain at least one special character.";
    } elseif ($newPassword !== $confirmPassword) {
        $error = "New password and confirm password do not match.";
    } else {
        // Hash the new password
        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);

        // Update the user's password and clear the reset token
        try {
            $stmtUpdate = $con->prepare("UPDATE users SET password = :password, reset_token = NULL, reset_token_expiry = NULL WHERE id = :user_id");
            $stmtUpdate->bindParam(':password', $hashedPassword, PDO::PARAM_STR);
            $stmtUpdate->bindParam(':user_id', $user['id'], PDO::PARAM_INT);

            if ($stmtUpdate->execute()) {
                // Set the success message to be displayed in the modal
                $success = "Your password has been successfully reset. You can now <a href='login.php'>log in</a>.";
                // Clear the $user variable so the form is no longer displayed
                $user = null;
            } else {
                $error = "Failed to update password. Please try again.";
            }
        } catch (PDOException $e) {
            $error = "Database error: Failed to update password.";
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Phillipine Expose - Reset Password</title>

    <link rel="icon" href="dashboard0/dist/assets/images/icon1.jpg" type="image/x-icon" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">

    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>

    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" xintegrity="sha512-9usAa10IRO0HhonpyAIVpjrylPvoDwiPUiKdWk5t3PyolY1cOd4DSE0Ga+ri4AuTroPR5aQvXU9xC6qOPnzFeg==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <style>
        /* ---------------------------------------------------- */
        /* ICON POSITIONING FIXES (Prevents shifting & overlap) */
        /* ---------------------------------------------------- */

        /* Container for relative positioning */
        .password-field-wrapper {
            position: relative;
        }

        /* FIX: CONSOLIDATED INPUT STYLES FOR CONSISTENT PADDING */
        .password-field-wrapper input {
            width: 100%;
            /* Left Padding: 45px for lock icon (left: 10px + icon width + buffer) */
            /* Right Padding: 45px for eye icon (right: 10px + icon width + buffer) */
            padding: 10px 45px 10px 45px !important;
            box-sizing: border-box;
            border: 1px solid #ced4da;
            border-radius: 4px;
        }

        /* Positioning for the Lock Icon (LEFT side) */
        .lock-icon {
            position: absolute;
            left: 10px;
            top: 50%;
            transform: translateY(-50%);
            color: #6c757d;
            font-size: 1.2rem;
            pointer-events: none;
        }

        /* Positioning for the Visibility Icon (RIGHT side) */
        .visibility-toggle {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #6c757d;
            font-size: 1.2rem;
            z-index: 2;
        }

        /* ---------------------------------------------------- */
        /* GENERAL LAYOUT STYLES (Kept from original code) */
        /* ---------------------------------------------------- */

        html,
        body {
            height: 100%;
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
        }

        main {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            background-color: #f8f9fa;
        }

        .reset-container {
            background-color: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            width: 400px;
            max-width: 100%;
            text-align: center;
        }

        .form-group {
            margin-bottom: 20px;
            text-align: left;
        }

        /* Generic input styling (for non-password fields or base style) */
        .form-group input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ced4da;
            border-radius: 4px;
            box-sizing: border-box;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }

        .btn-primary {
            background-color: #007bff;
            color: #fff;
            padding: 10px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            width: 100%;
        }

        .btn-primary:hover {
            background-color: #0056b3;
        }

        /* Removed .error and .success styling as the modal handles display */

        .back-to-login {
            margin-top: 20px;
            font-size: 0.9em;
        }

        .back-to-login a {
            color: #007bff;
            text-decoration: none;
        }

        .back-to-login a:hover {
            text-decoration: underline;
        }

        /* Password requirements list styles */
        .password-requirements {
            list-style: none;
            padding: 0;
            margin-top: 15px;
            font-size: 0.9em;
            text-align: left;
        }

        .password-requirements li {
            margin-bottom: 5px;
            color: #6c757d;
        }

        .password-requirements .valid {
            color: green;
            font-weight: bold;
        }

        .password-requirements .invalid {
            color: red;
        }
    </style>
</head>

<body>

    <?php
    date_default_timezone_set('Asia/Manila');
    $philippine_datetime = date('l, F j, Y h:i:s A');
    ?>
    <?php include "assets/includes/navbar-login-verification.php" ?>
    <main>
        <div class="reset-container">
            <h1>Reset Your Password</h1>

            <?php if ($error && !$user): ?>
                <!-- Display error for missing/expired token only (or database error). All POST errors use the modal. -->
                <p class="text-danger fw-bold"><?php echo $error; ?></p>
            <?php endif; ?>

            <?php if ($user && !$success): ?>
                <!-- Show the form only if a valid token and user exist and no success message yet -->
                <form method="post" id="reset-form">
                    <div class="form-group">
                        <label for="new_password">New Password:</label>
                        <div class="input-group password-field-wrapper">
                            <!-- Token is passed via query string, so we don't need a hidden field -->
                            <input type="password" id="new_password" name="new_password" required>
                            <i class='bx bx-lock-alt lock-icon'></i>
                            <i class='bx bx-show-alt visibility-toggle' id="toggle-password" onclick="togglePasswordVisibility('new_password', 'toggle-password')"></i>
                        </div>
                    </div>

                    <ul class="password-requirements">
                        <li id="req-length">Minimum 8 characters</li>
                        <li id="req-upper">At least one uppercase letter</li>
                        <li id="req-number">At least one number</li>
                        <li id="req-special">At least one special character</li>
                    </ul>

                    <div class="form-group">
                        <label for="confirm_password">Confirm New Password:</label>

                        <div class="input-group password-field-wrapper">
                            <input type="password" id="confirm_password" name="confirm_password" required>
                            <i class='bx bx-lock-alt lock-icon'></i>
                            <i class='bx bx-show-alt visibility-toggle' id="toggle-confirm-password" onclick="togglePasswordVisibility('confirm_password', 'toggle-confirm-password')"></i>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">Reset Password</button>
                </form>
            <?php endif; ?>

            <?php if ($success): ?>
                <p class="text-success fw-bold mt-3">Success! See details below.</p>
            <?php endif; ?>


            <p class="back-to-login"><a href="login.php">Back to Login</a></p>
        </div>
    </main>

    <?php include "assets/includes/footer.php" ?>

    <!-- Modal Structure for Success/Error -->
    <div class="modal fade" id="statusModal" tabindex="-1" aria-labelledby="statusModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="statusModalLabel"></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="statusModalBody">
                    <!-- Content injected by JavaScript -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <?php if ($success): ?>
                        <a href="login.php" class="btn btn-primary">Go to Login</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    <!-- End Modal Structure -->

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

    <script>
        AOS.init();

        /* ---------------------------------------------------- */
        /* MODAL TRIGGER LOGIC */
        /* ---------------------------------------------------- */
        document.addEventListener('DOMContentLoaded', function() {
            // Check for success or error variables after a POST request
            const phpError = "<?php echo $error; ?>";
            const phpSuccess = "<?php echo $success; ?>";

            if ((phpError && "<?php echo isset($_POST['new_password']) ? 'true' : 'false'; ?>" === 'true') || phpSuccess) {
                const modalElement = document.getElementById('statusModal');
                const modalTitle = document.getElementById('statusModalLabel');
                const modalBody = document.getElementById('statusModalBody');

                let titleText = 'Status';
                let bodyContent = '';

                if (phpSuccess) {
                    titleText = 'Password Reset Successful';
                    bodyContent = phpSuccess;
                    modalTitle.classList.add('text-success');
                } else if (phpError) {
                    titleText = 'Reset Failed';
                    bodyContent = phpError;
                    modalTitle.classList.add('text-danger');
                }

                modalTitle.textContent = titleText;
                modalBody.innerHTML = bodyContent;

                const statusModal = new bootstrap.Modal(modalElement);
                statusModal.show();
            }
        });


        /* ---------------------------------------------------- */
        /* REUSABLE PASSWORD VISIBILITY TOGGLE FUNCTION */
        /* ---------------------------------------------------- */
        function togglePasswordVisibility(inputId, iconId) {
            const passwordInput = document.getElementById(inputId);
            const toggleIcon = document.getElementById(iconId);

            if (!passwordInput || !toggleIcon) return;

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                // Change icon from show (default) to hide
                toggleIcon.classList.remove('bx-show-alt');
                toggleIcon.classList.add('bx-hide');

            } else {
                passwordInput.type = 'password';
                // Change icon from hide back to show
                toggleIcon.classList.remove('bx-hide');
                toggleIcon.classList.add('bx-show-alt');
            }
        }

        /* ---------------------------------------------------- */
        /* PASSWORD VALIDATION LOGIC */
        /* ---------------------------------------------------- */

        const newPasswordInput = document.getElementById('new_password');
        const reqLength = document.getElementById('req-length');
        const reqUpper = document.getElementById('req-upper');
        const reqNumber = document.getElementById('req-number');
        const reqSpecial = document.getElementById('req-special');

        newPasswordInput.addEventListener('keyup', function() {
            const password = newPasswordInput.value;

            const isLengthValid = password.length >= 8;
            updateRequirement(reqLength, isLengthValid);

            const isUpperValid = /[A-Z]/.test(password);
            updateRequirement(reqUpper, isUpperValid);

            const isNumberValid = /[0-9]/.test(password);
            updateRequirement(reqNumber, isNumberValid);

            // Updated regex for special character to match PHP logic: any non-alphanumeric
            const isSpecialValid = /[^a-zA-Z0-9]/.test(password);
            updateRequirement(reqSpecial, isSpecialValid);
        });

        function updateRequirement(element, isValid) {
            element.classList.remove('valid', 'invalid');
            if (isValid) {
                element.classList.add('valid');
            } else {
                element.classList.add('invalid');
            }
        }
    </script>

</body>

</html>