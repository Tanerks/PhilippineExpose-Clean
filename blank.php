<?php
include 'assets/includes/database.php';

// Enable error reporting for debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if (isset($_GET['token'])) {
    $token = $_GET['token'];

    try {
        // Prepare a query to find a user with the matching verification token
        $stmtSelect = $con->prepare("SELECT id, account_active FROM users WHERE verification_token = :token");
        $stmtSelect->bindParam(':token', $token, PDO::PARAM_STR);
        $stmtSelect->execute();
        $user = $stmtSelect->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            if ($user['account_active'] == 0) {
                // User found and account is not yet active, so activate it
                $stmtUpdate = $con->prepare("UPDATE users SET account_active = 1, verification_token = NULL WHERE id = :user_id");
                $stmtUpdate->bindParam(':user_id', $user['id'], PDO::PARAM_INT);
                if ($stmtUpdate->execute()) {
                    $verificationMessage = '<div style="font-family: sans-serif; text-align: center; padding: 20px; background-color: #f4f4f4;">';
                    $verificationMessage .= '<h2 style="color: #27ae60;">Email Verified!</h2>';
                    $verificationMessage .= '<p style="color: #333;">Your email address has been successfully verified. You can now log in to your account.</p>';
                    $verificationMessage .= '<p><a href="login.php" style="display: inline-block; padding: 10px 20px; background-color: #3498db; color: #fff; text-decoration: none; border-radius: 5px;">Log In</a></p>';
                    $verificationMessage .= '</div>';
                } else {
                    $verificationMessage = '<div style="font-family: sans-serif; text-align: center; padding: 20px; background-color: #f4f4f4;">';
                    $verificationMessage .= '<h2 style="color: #c0392b;">Verification Failed</h2>';
                    $verificationMessage .= '<p style="color: #333;">An error occurred while trying to activate your account. Please try again later or contact support.</p>';
                    $verificationMessage .= '</div>';
                }
            } else {
                $verificationMessage = '<div style="font-family: sans-serif; text-align: center; padding: 20px; background-color: #f4f4f4;">';
                $verificationMessage .= '<h2 style="color: #f39c12;">Account Already Active</h2>';
                $verificationMessage .= '<p style="color: #333;">This account has already been activated. You can proceed to log in.</p>';
                $verificationMessage .= '<p><a href="login.php" style="display: inline-block; padding: 10px 20px; background-color: #3498db; color: #fff; text-decoration: none; border-radius: 5px;">Log In</a></p>';
                $verificationMessage .= '</div>';
            }
        } else {
            $verificationMessage = '<div style="font-family: sans-serif; text-align: center; padding: 20px; background-color: #f4f4f4;">';
            $verificationMessage .= '<h2 style="color: #c0392b;">Invalid Verification Token</h2>';
            $verificationMessage .= '<p style="color: #333;">The verification token you provided is invalid or has expired.</p>';
            $verificationMessage .= '</div>';
        }
    } catch (PDOException $e) {
        $verificationMessage = '<div style="font-family: sans-serif; text-align: center; padding: 20px; background-color: #f4f4f4;">';
        $verificationMessage .= '<h2 style="color: #c0392b;">Database Error</h2>';
        $verificationMessage .= '<p style="color: #333;">An error occurred while accessing the database: ' . $e->getMessage() . '</p>';
        $verificationMessage .= '</div>';
    }
} else {
    $verificationMessage = '<div style="font-family: sans-serif; text-align: center; padding: 20px; background-color: #f4f4f4;">';
    $verificationMessage .= '<h2 style="color: #e74c3c;">Missing Verification Token</h2>';
    $verificationMessage .= '<p style="color: #333;">No verification token was provided in the URL.</p>';
    $verificationMessage .= '</div>';
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Phillipine Expose</title>

    <link rel="icon" href="dashboard0/dist/assets/images/icon1.jpg" type="image/x-icon" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" integrity="sha512-9usAa10IRO0HhonpyAIVpjrylPvoDwiPUiKdWk5t3PyolY1cOd4DSE0Ga+ri4AuTroPR5aQvXU9xC6qOPnzFeg==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <style>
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
        }

        .error {
            color: red;
        }

        .success {
            color: green;
        }
    </style>
</head>

<body>

    <?php
    date_default_timezone_set('Asia/Manila');
    $philippine_datetime = date('l, F j, Y h:i:s A');
    ?>

    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container-fluid d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center">
                <span class="navbar-text text-light me-3"><?php echo $philippine_datetime; ?></span>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                    aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
            </div>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link active" href="index.php">HOME</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="about.php">ABOUT US</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="contactus.php">CONTACT US</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="login.php">LOGIN</a>
                    </li>
                </ul>

            </div>
        </div>
    </nav>
    <main class="flex-grow-1 d-flex justify-content-center align-items-center">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-6 text-center">
                    <?php echo $verificationMessage; ?>
                </div>
            </div>
        </div>
    </main>

    <!-- Your NAVBAR and CONTENT go here -->

    <footer class="bg-dark text-light py-4 mt-auto">

        <div class="container">
            <div class="row justify-content-between align-items-center">
                <div class="col-md-6">
                    <h5 class="mb-3">Follow Us</h5>
                    <ul class="list-inline">
                        <li class="list-inline-item"><a href="#" class="text-light"><i class="fab fa-facebook-square fa-2x"></i></a></li>
                        <li class="list-inline-item"><a href="#" class="text-light"><i class="fab fa-twitter-square fa-2x"></i></a></li>
                        <li class="list-inline-item"><a href="#" class="text-light"><i class="fab fa-youtube-square fa-2x"></i></a></li>
                        <li class="list-inline-item"><a href="#" class="text-light"><i class="fab fa-instagram-square fa-2x"></i></a></li>
                        <li class="list-inline-item"><a href="#" class="text-light"><i class="fab fa-linkedin fa-2x"></i></a></li>
                    </ul>
                </div>

                <div class="col-md-6 text-md-end">
                    <p>&copy; <?php echo date("Y"); ?> Philippine Expose. All Rights Reserved.</p>
                </div>
            </div>
        </div>


        <!-- Footer content -->
    </footer>

    </div>


    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.min.css">


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init();
    </script>

</body>

</html>