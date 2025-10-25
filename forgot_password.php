<?php
session_start();

// 1. READ messages from session and CLEAR them immediately
$message = $_SESSION['forgot_password_message'] ?? '';
$error = $_SESSION['forgot_password_error'] ?? '';

unset($_SESSION['forgot_password_message']);
unset($_SESSION['forgot_password_error']);

// Optional: Enable error reporting for consistency
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Phillipine Expose - Forgot Password</title>

    <link rel="icon" href="dashboard0/dist/assets/images/icon1.jpg" type="image/x-icon" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" xintegrity="sha512-9usAa10IRO0HhonpyAIVpjrylPvoDwiPUiKdWk5t3PyolY1cOd4DSE0Ga+ri4AuTroPR5aQvXU9xC6qOPnzFeg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>


    <style>
        /* Combine styles from both versions */
        html,
        body {
            height: 100%;
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            background-color: #f8f9fa;
            /* Added background */
        }

        main {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        /* New styles for the form container */
        .forgot-container {
            background-color: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            width: 400px;
            max-width: 90%;
            text-align: center;
        }

        .form-group {
            margin-bottom: 20px;
            text-align: left;
            position: relative;
        }

        .form-group input {
            width: 100%;
            padding: 10px 10px 10px 40px;
            /* Space for icon */
            border: 1px solid #ced4da;
            border-radius: 4px;
            box-sizing: border-box;
        }

        .input-icon {
            position: absolute;
            left: 10px;
            top: 50%;
            transform: translateY(-50%);
            color: #6c757d;
            font-size: 1.2rem;
            pointer-events: none;
        }

        .btn-primary {
            background-color: #007bff;
            color: #fff;
            padding: 10px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            width: 100%;
            transition: background-color 0.2s;
        }

        .btn-primary:hover {
            background-color: #0056b3;
        }

        .back-link {
            margin-top: 15px;
            display: block;
            color: #007bff;
            text-decoration: none;
        }

        .back-link:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>

    <?php
    date_default_timezone_set('Asia/Manila');
    $philippine_datetime = date('l, F j, Y h:i:s A');
    ?>

    <?php include "assets/includes/navbar-contactus.php" ?>

    <main class="flex-grow-1 d-flex justify-content-center align-items-center">
        <div class="forgot-container">
            <h1>Forgot Your Password?</h1>
            <p class="text-secondary mb-4">Enter your registered email address below and we'll send you a link to reset your password.</p>

            <!-- FORM: Action points to your process_forgot_password.php file -->
            <form action="process_forgot_password.php" method="post">
                <div class="form-group">
                    <label for="email" class="form-label visually-hidden">Email Address:</label>
                    <i class='bx bx-envelope input-icon'></i>
                    <input type="email" id="email" name="email" class="form-control" placeholder="Email Address" required>
                </div>

                <button type="submit" class="btn btn-primary">Send Reset Link</button>
            </form>

            <a href="login.php" class="back-link">Back to Login</a>
        </div>
    </main>

    <?php include "assets/includes/footer.php" ?>

    <!-- 2. Bootstrap Modal Structure (Needed to replace inline alerts) -->
    <div class="modal fade" id="statusModal" tabindex="-1" aria-labelledby="statusModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="statusModalLabel"></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="statusModalBody">
                    <!-- Content injected by JavaScript -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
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

        document.addEventListener('DOMContentLoaded', function() {
            // 3. JAVASCRIPT: Check for session variables and trigger modal
            // The PHP variables $error and $message are embedded here
            const phpError = "<?php echo addslashes($error); ?>";
            const phpMessage = "<?php echo addslashes($message); ?>";

            if (phpError || phpMessage) {
                const modalElement = document.getElementById('statusModal');
                const modalTitle = document.getElementById('statusModalLabel');
                const modalBody = document.getElementById('statusModalBody');

                let titleText = 'Notification';
                let bodyContent = '';

                // Clear and set the appropriate styling and content
                modalTitle.classList.remove('text-success', 'text-danger');

                if (phpMessage) {
                    titleText = 'Reset Link Sent';
                    bodyContent = phpMessage;
                    modalTitle.classList.add('text-success');
                } else if (phpError) {
                    titleText = 'Request Failed';
                    bodyContent = phpError;
                    modalTitle.classList.add('text-danger');
                }

                modalTitle.textContent = titleText;
                modalBody.innerHTML = bodyContent;

                // Show the modal
                const statusModal = new bootstrap.Modal(modalElement);
                statusModal.show();
            }
        });
    </script>

</body>

</html>