<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Philippine Expose</title>
    <link rel="icon" href="dashboard0/dist/assets/images/icon1.jpg" type="image/x-icon" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v6.0.0/css/all.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">


    <style>
        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        main {
            flex: 1;
        }

        footer {
            background-color: #212529;
            color: #fff;
            padding: 1rem 0;
        }

        /* 🎨 Button Design */
        #resendBtn {
            background: linear-gradient(90deg, #007bff, #0056b3);
            border: none;
            color: white;
            font-weight: 600;
            border-radius: 50px;
            padding: 10px 20px;
            transition: 0.3s ease;
        }

        #resendBtn:hover {
            background: linear-gradient(90deg, #0056b3, #007bff);
            transform: scale(1.05);
        }

        #resendBtn:disabled {
            background: gray !important;
            cursor: not-allowed;
            transform: none;
        }

        /* Modal Animation */
        .modal-content {
            border-radius: 1rem;
            animation: pop 0.3s ease;
        }

        @keyframes pop {
            from {
                transform: scale(0.9);
                opacity: 0.7;
            }

            to {
                transform: scale(1);
                opacity: 1;
            }
        }
    </style>
</head>

<body>

    <?php
    date_default_timezone_set('Asia/Manila');
    // Start session to access user data
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }

    include "assets/includes/navbar-login.php";

    // Get the email from the session (will use the email set in register.php)
    $user_email = $_SESSION['user_email'] ?? null;

    // NOTE: Removed the check for ?resend=success as the JS will handle the display now
    ?>

    <main class="container text-center mt-5">
        <h2 data-aos="fade-down">Verify Your Account</h2>

        <?php if ($user_email): ?>
            <p class="text-muted mb-4 fs-5" data-aos="fade-up">
                A verification link has been sent to your registered email address:
                <br><strong class="text-primary"><?php echo htmlspecialchars($user_email); ?></strong>
            </p>
        <?php else: ?>
            <p class="text-danger mb-4" data-aos="fade-up">
                We could not find your email in the current session. Please try logging in or registering again.
            </p>
        <?php endif; ?>


        <form id="resendForm" action="resend_verification.php" method="POST" class="mt-3" data-aos="zoom-in">
            <?php if ($user_email): ?>
                <input type="hidden" name="email" value="<?php echo htmlspecialchars($user_email); ?>">
            <?php endif; ?>

            <p class="text-muted mb-4">
                <?php echo $user_email ? 'Click below to resend the verification link.' : 'Please ensure you are logged in to resend the link.'; ?>
            </p>

            <button type="submit" id="resendBtn" class="btn btn-lg" <?php echo $user_email ? '' : 'disabled'; ?>>
                <i class="bi bi-envelope-check-fill me-2 fs-5"></i> Resend Verification Link
            </button>
        </form>
    </main>

    <?php include "assets/includes/footer.php"; ?>

    <div class="modal fade" id="messageModal" tabindex="-1" aria-labelledby="messageModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="messageModalLabel">Message</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body text-center fs-5" id="messageContent"></div>

                <div class="modal-footer justify-content-center">
                    <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init();

        // ✅ Cooldown timer for resend button
        document.addEventListener("DOMContentLoaded", function() {
            const resendBtn = document.getElementById("resendBtn");
            const resendForm = document.getElementById("resendForm");

            // We only need the form submission logic if the button is NOT disabled
            if (!resendBtn.disabled) {
                resendForm.addEventListener("submit", function() {
                    let countdown = 30;
                    resendBtn.disabled = true;
                    // Icon size correction maintained (fs-5)
                    resendBtn.innerHTML = `<i class="bi bi-hourglass-split me-2 fs-5"></i> Please wait (${countdown})`;

                    const timer = setInterval(() => {
                        countdown--;
                        // Icon size correction maintained (fs-5)
                        resendBtn.innerHTML = `<i class="bi bi-hourglass-split me-2 fs-5"></i> Please wait (${countdown})`;
                        if (countdown <= 0) {
                            clearInterval(timer);
                            resendBtn.disabled = false;
                            // Icon size correction maintained (fs-5)
                            resendBtn.innerHTML = `<i class="bi bi-envelope-check-fill me-2 fs-5"></i> Resend Verification Link`;
                        }
                    }, 1000);
                });
            }


            // ✅ Automatically show modal when redirected with success or error message
            const params = new URLSearchParams(window.location.search);
            const success = params.get('registration_success');
            const error = params.get('registration_error');

            if (success || error) {
                const messageModal = new bootstrap.Modal(document.getElementById('messageModal'));
                const messageContent = document.getElementById('messageContent');
                const modalHeader = document.querySelector('#messageModal .modal-header');
                const modalTitle = document.getElementById('messageModalLabel');

                // Check for 'resend=success' to confirm it was a resend action
                const isResendSuccess = params.get('resend') === 'success';

                if (success) {
                    modalTitle.textContent = isResendSuccess ? "Link Sent" : "Success";
                    messageContent.textContent = success;
                    modalHeader.classList.remove('bg-danger', 'bg-primary');
                    modalHeader.classList.add('bg-success');
                } else {
                    modalTitle.textContent = "Error";
                    messageContent.textContent = error;
                    modalHeader.classList.remove('bg-success', 'bg-primary');
                    modalHeader.classList.add('bg-danger');
                }

                messageModal.show();
            }
        });
    </script>
</body>

</html>l