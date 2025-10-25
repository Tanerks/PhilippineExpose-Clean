<?php
require_once 'assets/includes/database.php';
session_start();
date_default_timezone_set('Asia/Manila');

// ✅ Extract email from either session or URL
$email = $_SESSION['verify_email'] ?? ($_GET['email'] ?? '');

// ✅ Handle verification submission
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action']) && $_POST['action'] == 'verify') {
    $code1 = filter_input(INPUT_POST, 'code1', FILTER_SANITIZE_NUMBER_INT);
    $code2 = filter_input(INPUT_POST, 'code2', FILTER_SANITIZE_NUMBER_INT);
    $code3 = filter_input(INPUT_POST, 'code3', FILTER_SANITIZE_NUMBER_INT);
    $code4 = filter_input(INPUT_POST, 'code4', FILTER_SANITIZE_NUMBER_INT);
    $code5 = filter_input(INPUT_POST, 'code5', FILTER_SANITIZE_NUMBER_INT);
    $code6 = filter_input(INPUT_POST, 'code6', FILTER_SANITIZE_NUMBER_INT);

    $verification_code = $code1 . $code2 . $code3 . $code4 . $code5 . $code6;
    $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);

    if (strlen($verification_code) != 6 || !is_numeric($verification_code)) {
        $error = "Invalid verification code format.";
    } else {
        try {
            $stmt = $con->prepare("SELECT id FROM subscribers WHERE email = :email AND verification_code = :code AND verified = 0 AND expiration > NOW()");
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':code', $verification_code);
            $stmt->execute();
            $subscription = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($subscription) {
                $stmt = $con->prepare("UPDATE subscribers SET verified = 1, verification_code = NULL, expiration = NULL WHERE id = :id");
                $stmt->bindParam(':id', $subscription['id']);
                $stmt->execute();

                unset($_SESSION['verify_email']);
                $success = "Your email has been successfully verified!";
            } else {
                $error = "The verification code is incorrect or expired.";
            }
        } catch (PDOException $e) {
            $error = "Database error: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="assets/bootstrap-5.3.8-dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background-color: #f8f9fa;
            margin-top: 100px;
        }

        .verification-card {
            max-width: 500px;
            margin: auto;
        }

        .verification-code-input-container {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-bottom: 1rem;
        }

        .verification-code-input {
            width: 45px;
            height: 55px;
            text-align: center;
            font-size: 1.5rem;
            border: 2px solid #ced4da;
            border-radius: 0.5rem;
            font-weight: bold;
        }

        .verification-code-input:focus {
            border-color: #0d6efd;
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
        }

        /* ✅ Added fix: keep footer at bottom even with short content */
        html,
        body {
            height: 100%;
        }

        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .container {
            flex: 1;
            /* pushes footer down */
        }

        .verification-card {
            margin-bottom: 80px;
            /* optional spacing */
        }
    </style>

</head>

<body>

    <?php include "assets/includes/navbar-login-verification.php"; ?>

    <div class="container">
        <div class="card shadow verification-card">
            <div class="card-header bg-danger text-white text-center rounded-top">
                <h4 class="mb-0">Verify Your Subscription</h4>
            </div>
            <div class="card-body text-center p-4">
                <?php if (!empty($success)): ?>
                    <div class="alert alert-success mb-4">
                        <?php echo htmlspecialchars($success); ?>
                    </div>
                <?php elseif (!empty($error)): ?>
                    <div class="alert alert-danger mb-4">
                        <?php echo htmlspecialchars($error); ?>
                    </div>
                <?php endif; ?>


                <?php if (empty($success)): ?>
                    <p class="mb-3">
                        A 6-digit verification code has been sent to your email:
                        <strong><?php echo htmlspecialchars($email ?: ''); ?></strong>
                    </p>

                    <form method="POST">
                        <input type="hidden" name="action" value="verify">
                        <input type="hidden" name="email" value="<?php echo htmlspecialchars($email); ?>">

                        <div class="verification-code-input-container">
                            <?php for ($i = 1; $i <= 6; $i++): ?>
                                <input type="text" name="code<?php echo $i; ?>" maxlength="1"
                                    class="verification-code-input" pattern="[0-9]" required>
                            <?php endfor; ?>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 rounded-pill mt-2">
                            Verify Subscription
                        </button>
                    </form>

                    <hr class="my-3">
                    <form method="POST" action="subscribe.php">
                        <input type="hidden" name="action" value="resend">
                        <input type="hidden" name="email" value="<?php echo htmlspecialchars($email); ?>">
                        <button type="submit" class="btn btn-link text-decoration-none">
                            Resend Verification Code
                        </button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <?php include "assets/includes/footer.php"; ?>
    <script src="assets/bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.querySelectorAll('.verification-code-input').forEach((input, index, inputs) => {
            input.addEventListener('input', e => {
                e.target.value = e.target.value.replace(/[^0-9]/g, '');
                if (e.target.value && index < inputs.length - 1) inputs[index + 1].focus();
            });
            input.addEventListener('keydown', e => {
                if (e.key === 'Backspace' && !e.target.value && index > 0) inputs[index - 1].focus();
            });
        });
    </script>

</body>

</html>