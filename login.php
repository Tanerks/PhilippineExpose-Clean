<?php
session_start();
$verifyEmail = $_SESSION['verify_email'] ?? '';
// --- 1. INITIAL REDIRECT CHECK (For already logged-in users) ---
if (isset($_SESSION['user_id']) && isset($_SESSION['user_type'])) {
    if ($_SESSION['user_type'] === 'ADMIN') {
        header("Location: dashboard-admin.php");
        exit();
    } elseif ($_SESSION['user_type'] === 'MEMBER') {
        header("Location: dashboard-member.php");
        exit();
    }
}

date_default_timezone_set('Asia/Manila');
$philippine_datetime = date('l, F j, Y h:i:s A');

include 'assets/includes/database.php'; // PDO connection

// $login_error is no longer needed for new errors, but kept for legacy/empty fields
$login_error = "";
$registration_error = "";
$registration_success = false;

// Initialize modal variables for email verification/errors
$modal_title = "";
$modal_message = "";
$modal_type = ""; // Used for styling/scripting (e.g., 'success', 'error', 'warning')


// --- 2. CHECK URL PARAMETERS FOR STATUS (Verification Success) ---
if (isset($_GET['status']) && $_GET['status'] === 'verified') {
    $modal_title = "Success! 🎉";
    $modal_message = "Your email has been successfully verified! You can now sign in.";
    $modal_type = "success";

    // IMPORTANT: Allowing execution to continue without redirecting or exiting
    // ensures the modal trigger script executes and the status is visible in the URL.

    // --- 3. CHECK URL PARAMETERS FOR ERRORS (Verification Errors) ---
} elseif (isset($_GET['error'])) {
    // NOTE: This now ONLY handles errors from the verification flow (verify_email.php)
    $modal_type = "error";

    if ($_GET['error'] === 'invalid_token') {
        $modal_title = "Verification Failed ❌";
        $modal_message = "The verification link is invalid, expired, or your account is already verified. Please try registering again if you believe this is an error.";
    } elseif ($_GET['error'] === 'dberror') {
        $modal_title = "System Error 🛑";
        $modal_message = "A system error occurred during the verification process. Please contact support.";
    } elseif ($_GET['error'] === 'notverified') {
        $modal_title = "Email Not Verified 🛑";
        $modal_message = "Your account was not verified.Kindly check your email to verify your account";
    }
}

// --- 4. SIGN UP LOGIC (POST request with signup) ---
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['signup'])) {
    // ... your registration logic ...

    if (empty($registration_error)) {
        // ... DB insert logic ...

        // If successful, show registration success modal
        $modal_title = "Registration Complete!";
        $modal_message = "You have successfully registered. Please check your email to verify your account before logging in.";
        $modal_type = "success";
    }

    if (!empty($registration_error)) {
        $_SESSION['show_reg_modal'] = true;
    }
}


// --- 5. SIGN IN LOGIC (POST request with signin) ---

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Philippine Expose - Login</title>
    <link rel="icon" href="dashboard0/dist/assets/images/icon1.jpg" type="image/x-icon" />
    <link href="assets/bootstrap-5.3.8-dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <!-- <link href="assets/aos/aos/aos.css" rel="stylesheet"> -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" integrity="sha512-9usAa10IRO0HhonpyAIVpjrylPvoDwiPUiKdWk5t3PyolY1cOd4DSE0Ga+ri4AuTroPR5aQvXU9xC6qOPnzFeg==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <style>
        /* CSS/Style Block */
        #password-match-error {
            /* Default (Desktop) style */
            margin-right: 100px;
        }

        @media (max-width: 768px) {
            #password-match-error {
                /* On small screens, remove the fixed margin */
                margin-right: 0;

                /* Optional: Add some inner padding if needed, or use margin-left: auto/margin-right: auto for centering */
                padding: 0 10px;
                font-size: 12px;
            }
        }

        @media (max-width: 540px) {


            .form-container .input-group,
            .form-container .select-group {
                width: 250px;
                font-size: 12px;
                margin: 0 auto;
            }

            .icon-right {
                font-size: 12px;
                left: 230px !important;
            }

            /* Ensure the input fields themselves take up the full width of the group */

        }


        @media (max-width: 480px) {

            #topheader1 {
                font-size: 1.4rem;
            }

            /* 1. Adjusted Button Fix for Mobile */
            .auth-button {
                /* CRITICAL CHANGE: Set width to 50% AND remove conflicting max-width */
                width: 100px !important;
                max-width: 50%;
                /* Set max-width to the same value to lock the size */

                /* Keep it centered */
                margin: 20px auto 10px;

                /* Font size adjustment */
                font-size: 12px !important;

            }

            .input-group {
                width: 150px !important;
                font-size: 10px;
            }

            .select-group {
                width: 150px !important;
                font-size: 10px;
            }

            .password-requirements {
                width: 320px !important;
                font-size: 10px !important;
            }

            .responsive-input {
                font-size: 10px !important;
            }

            .input-group .icon-right {
                font-size: 12px !important;
                position: absolute;
                /* CRITICAL: Positions the icon relative to .input-group */
                top: 70%;
                /* Vertically centers the icon */
                left: 135px !important;
                /* Adjust this value to set the distance from the right edge */
                transform: translateY(-50%);
                /* Fine-tunes the vertical centering */
                cursor: pointer;
                z-index: 10;
                /* Position from the right edge of the input field */
            }

            .input-group .password-toggle-icon {
                pointer-events: auto !important;
                /* Forces the browser to recognize clicks */
            }



            /* 2. Container and Form Sizing (Still necessary for proper centering) */

            /* 3. Toggle Panel (The blue side) Fix (Necessary for mobile layout) */

        }

        /* Make all auth buttons consistent — form and toggle panels */
        .auth-button {
            /* CRITICAL CHANGE: Increased Width for all auth buttons */
            width: 180px;
            max-width: 180px;

            /* Optional: Slightly increased font size */
            font-size: 1.3rem;

            /* Display and Alignment (Kept the same) */
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 20px auto 0;

            /* Aesthetics and Behavior (Kept the same) */
            height: 50px;
            background-color: #FFC72C;
            color: #1A1A1A;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            text-transform: uppercase;
            font-weight: 600;

            letter-spacing: 1px;
            transition: all 0.3s ease;

        }

        .auth-button:hover {
            background-color: #FFA812 !important;
            transform: scale(1.03) !important;
        }

        .auth-button i {
            font-size: 35px;
            color: #1A237E;
            ;

        }

        /* ================================================= */
        /* UPDATED & CONSISTENT STYLES - DESKTOP             */
        /* ================================================= */

        /* NEW: Style for the header label placed on the LEFT (Single-Row Layout for INPUTS) */
        .input-label {
            text-align: left;
            color: white;
            font-size: 14px;
            font-weight: bold;
            /* Default for .input-group (side-by-side) */
            width: 120px;
            min-width: 120px;
            /* Added for consistency and responsiveness */
            margin-right: 10px;
            flex-shrink: 0;
            white-space: nowrap;
            /* Prevents wrapping on long labels */
        }

        /* FIX: Standardize the container widths for desktop view and implement Flexbox ROW (for Text Fields) */
        .input-group {
            position: relative;
            width: 300px;
            /* Standardizing on 400px for better alignment with select-group */
            margin: 0 auto 10px auto;
            display: flex;
            flex-direction: row;
            /* KEEP: Side-by-side layout */
            align-items: center;
        }

        /* CRITICAL FIX: Styles for STACKED layout (Label on top of Select Fields) */
        .select-group {
            position: relative;
            width: 300px;
            margin: 0 auto 10px auto;
            display: flex;
            /* CRITICAL CHANGE: Use column to stack the label and the select field */
            flex-direction: column;
            align-items: flex-start;
            /* Aligns contents to the left edge of the 400px width */
        }

        /* CRITICAL FIX: Overrides for Label inside a STACKED select-group */
        .select-group .input-label {
            /* Reset width properties for column layout */
            width: auto;
            min-width: unset;
            margin-right: 0;
            margin-bottom: 5px;
            /* Add space between label and select field */
            flex-shrink: unset;
            white-space: normal;
        }

        /* Ensure the input/select itself takes the remaining space */
        .input-group input,
        .select-group select {
            flex-grow: 1;
            width: 100%;
            /* Ensures 100% width within the flex container */
            box-sizing: border-box;
            /* IMPORTANT: Include padding/border in the width */
        }

        /* Adjust the positioning of the icon */
        .input-group i {
            position: absolute;
            /* This calculation positions the icon inside the input field */
            left: 10px;
            top: 65%;
            transform: translateY(-50%);
            color: #555;
            font-size: 20px;
            transition: color 0.3s ease;
            z-index: 10;
        }

        /* Specific Fix for icons that are meant to be on the right edge (e.g., eye icons) */
        .input-group .icon-right {
            position: absolute;
            /* CRITICAL: Positions the icon relative to .input-group */
            top: 70%;
            /* Vertically centers the icon */
            left: 270px;
            /* Adjust this value to set the distance from the right edge */
            transform: translateY(-50%);
            /* Fine-tunes the vertical centering */

            z-index: 10;
            /* Position from the right edge of the input field */
        }

        .input-group i:hover {
            color: #2da0a8;
            cursor: pointer;
        }

        #password_match_error {
            color: yellow;
            font-size: 1px;
            left: 2000px;
            width: 400px;
            text-align: left;
            margin-left: -200px;


        }

        /* ================================================= */
        /* MOBILE RESPONSIVENESS FIXES (max-width: 767.98px) */
        /* ================================================= */



        /* ================================================= */
        /* Base Input/Select Styles (Kept for completeness)  */
        /* ================================================= */

        .input-group input {
            padding-left: 35px;
            border: none;
            outline: none;
            background-color: #f7f7f7;
            padding-top: 10px;
            padding-bottom: 10px;
        }

        .select-group select {
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            outline: none;
            background-color: #f7f7f7;
        }

        /* ... rest of your non-form-group styles are kept as-is ... */
        .navbar-nav {
            flex-direction: row;
            justify-content: center;
            align-items: center;
            flex-grow: 1;
        }



        .nav-links {
            display: flex;
            align-items: center;
        }

        .navbar-nav .nav-link {
            color: #000;
        }

        .navbar-nav .nav-link:hover {
            color: #dc3545;
        }

        .navbar-nav .nav-link.active {
            color: #dc3545;
            font-weight: 700;
        }

        .navbar-nav .nav-link.active {
            color: #ff0000 !important;
            font-weight: bold !important;

        }

        .container {
            margin-top: 20px;
            margin-bottom: 30px;
        }

        .responsive-logo {
            width: 100%;
            max-width: 550px;
            height: auto;
        }



        .responsive-input {
            width: 100%;
            max-width: 400px;
            padding: 10px;
            font-size: 16px;
            box-sizing: border-box;
        }



        /* NOTE: All mobile styles for form groups were moved to the top @media block */

        body {
            background-color: #c9d6ff;
            background: linear-gradient(to right, #e2e2e2, #c9d6ff);
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            padding-top: 130px;
        }

        .container {
            background: linear-gradient(to right, rgb(105, 155, 235), rgb(11, 163, 213));
            border-radius: 30px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.35);
            position: relative;
            overflow: hidden;
            width: 1400px;
            max-width: 100%;
            min-height: 1400px;
            margin-bottom: 20px;
        }

        .form-container {
            position: absolute;
            top: 0;
            height: 100%;
            transition: all 0.6s ease-in-out;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .sign-in {
            left: 0;
            width: 50%;
            z-index: 2;
        }

        .container.active .sign-in {
            transform: translateX(100%);
        }

        .sign-up {
            left: 0;
            width: 50%;
            opacity: 0;
            z-index: 1;
        }

        .container.active .sign-up {
            transform: translateX(100%);
            opacity: 1;
            z-index: 5;
            animation: move 0.6s;
        }

        @keyframes move {

            0%,
            49.99% {
                opacity: 0;
                z-index: 1;
            }

            50%,
            100% {
                opacity: 1;
                z-index: 5;
            }
        }

        .form-container form {
            background: linear-gradient(to right, rgb(207, 57, 57), rgb(236, 119, 119));
            display: flex;
            flex-direction: column;
            padding: 0 40px;
            height: 100%;
            justify-content: center;
            align-items: center;
            text-align: center;
            width: 100%;
            box-sizing: border-box;
        }

        .form-container h1 {
            color: white;
            margin-bottom: 20px;
        }



        .form-container button:active {
            transform: scale(0.95);
        }

        .form-container a {
            color: white;
            font-size: 14px;
            text-decoration: none;
            margin: 15px 0;
        }

        .toggle-container {
            position: absolute;
            top: 0;
            left: 50%;
            width: 50%;
            height: 100%;
            overflow: hidden;
            transition: all 0.6s ease-in-out;
            z-index: 1000;
        }

        .container.active .toggle-container {
            transform: translateX(-100%);
        }

        .toggle {
            background-color: #2da0a8;
            background: linear-gradient(to right, rgb(159, 186, 230), rgb(15, 3, 233));
            color: #fff;
            position: relative;
            left: -100%;
            height: 100%;
            width: 200%;
            transform: translateX(0);
            transition: all 0.6s ease-in-out;
        }

        .container.active .toggle {
            transform: translateX(50%);
        }

        .toggle-panel {
            position: absolute;
            width: 50%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            padding: 0 30px;
            text-align: center;
            top: 0;
            transform: translateX(0);
            transition: all 0.6s ease-in-out;
        }

        .toggle-left {
            transform: translateX(-200%);
        }

        .container.active .toggle-left {
            transform: translateX(0);
        }

        .toggle-right {
            right: 0;
            transform: translateX(0);
        }

        .container.active .toggle-right {
            transform: translateX(200%);
        }

        .error-message {
            color: black;
            font-size: 14px;
            margin-top: 10px;
        }

        .success-message {
            color: green;
            font-size: 14px;
            margin-top: 10px;
        }

        .social-container {
            margin: 20px 0;
        }

        .social-container a {
            border: 1px solid #ddd;
            border-radius: 50%;
            display: inline-flex;
            justify-content: center;
            align-items: center;
            margin: 0 5px;
            height: 40px;
            width: 40px;
        }

        .social-container i {
            margin: 0;
        }

        .password-requirements {
            list-style: none;
            padding-left: 80px;
            margin-top: 10px;
            text-align: left;
            color: #fff;
            font-size: 12px;

            /* CRITICAL FIX: Align with input fields */
            /* Set the same width as your .input-group and .select-group */
            width: 400px;
            /* Center the list horizontally, matching the 'margin: 0 auto 10px auto;' on your input groups */
            margin: 10px auto;
        }

        /* Mobile Fix for password requirements list */



        .password-requirements li {
            display: flex;
            align-items: center;
            margin-bottom: 5px;
        }

        .password-requirements li::before {
            content: "☐";
            margin-right: 5px;
            color: #ccc;
            font-size: 14px;
        }

        .password-requirements li.valid::before {
            content: "✓";
            color: green;
        }

        .btn-login-active {
            color: #ff0000 !important;
            font-weight: bold !important;
        }
    </style>


</head>

<body>


    <?php include "assets/includes/navbar-login.php" ?>

    <main>
        <div class="container" id="container">
            <!-- REGISTER FORM -->
            <div class="form-container sign-up">
                <form id="signupForm" method="post" action="register.php" style="width: 900px;">
                    <h1 style="color:white" id="topheader1">Create Account</h1>

                    <?php if (!empty($registration_error)): ?>
                        <p class="error-message"><?php echo $registration_error; ?></p>
                    <?php endif; ?>
                    <?php if ($registration_success): ?>
                        <p class="success-message"><?php echo $registration_message; ?></p>
                    <?php endif; ?>

                    <div class="input-group">
                        <label for="signup-email" class="input-label">Email</label>
                        <input type="email" id="signup-email" placeholder="Email" name="email" required>
                        <i class='bx bxs-user-circle'></i>
                    </div>

                    <div class="input-group">
                        <label for="password" class="input-label">Password</label>
                        <input type="password" id="password" placeholder="Password" name="password" required>
                        <i class='bx bx-lock-alt'></i>
                        <i class='bx bx-show-alt icon-right' id="toggle-password" onclick="togglePasswordVisibility()"></i>
                    </div>

                    <ul class="password-requirements">
                        <li id="req-upper">At least one uppercase letter</li>
                        <li id="req-number">At least one number</li>
                        <li id="req-special">At least one special character</li>
                        <li id="req-length">Minimum 8 characters</li>
                    </ul>

                    <div class="input-group">
                        <label for="confirmpassword" class="input-label">Confirm Password</label>
                        <input type="password" id="confirmpassword" placeholder="Confirm Password" name="confirm_password" required>
                        <i class='bx bx-lock-alt'></i>
                        <i class='bx bx-show-alt icon-right' id="toggle-confirmpassword" onclick="togglePasswordVisibilityconfirm()"></i>
                    </div>

                    <div id="password-match-error"></div>

                    <div class="input-group">
                        <label for="first_name" class="input-label">First Name</label>
                        <input type="text" id="first_name" placeholder="First Name" name="first_name" required>
                        <i class='bx bxs-user-circle'></i>
                    </div>

                    <div class="input-group">
                        <label for="middle_name" class="input-label">Middle Name</label>
                        <input type="text" id="middle_name" placeholder="Middle Name" name="middle_name">
                        <i class='bx bxs-user-circle'></i>
                    </div>

                    <div class="input-group">
                        <label for="last_name" class="input-label">Last Name</label>
                        <input type="text" id="last_name" placeholder="Last Name" name="last_name" required>
                        <i class='bx bxs-user-circle'></i>
                    </div>

                    <div class="input-group">
                        <label for="contact_number" class="input-label">Contact Number</label>
                        <input
                            type="tel"
                            id="contact_number"
                            placeholder="Contact Number"
                            name="contact_number"
                            required
                            maxlength="12"
                            onkeypress="return isNumberKeyOrHyphen(event)"
                            oninput="this.value = this.value.replace(/[^0-9-]/g, '').slice(0, 12);">
                        <i class='bx bx-phone'></i>
                    </div>

                    <div class="input-group">
                        <label for="street_address" class="input-label">Street Address</label>
                        <input type="text" id="street_address" placeholder="Street Address" name="street_address" required>
                        <i class='bx bx-home'></i>
                    </div>

                    <div class="select-group">
                        <label for="region" class="input-label">Region</label>
                        <select id="region" name="region_id" required>
                            <option value="" disabled selected>Select Region</option>
                            <?php
                            require_once 'assets/includes/database.php';
                            try {
                                $stmt = $con->prepare("SELECT regCode, regDesc FROM refregion ORDER BY regDesc");
                                $stmt->execute();
                                $regions = $stmt->fetchAll(PDO::FETCH_ASSOC);
                                foreach ($regions as $region) {
                                    echo '<option value="' . $region["regCode"] . '">' . htmlspecialchars($region["regDesc"]) . '</option>';
                                }
                            } catch (PDOException $e) {
                                echo '<option value="" disabled>Error fetching regions</option>';
                            }
                            ?>
                        </select>
                    </div>

                    <div class="select-group">
                        <label for="province" class="input-label" id="province-label">Province</label>
                        <select id="province" name="province_id" disabled required>
                            <option value="" disabled selected>Select Province</option>
                        </select>
                    </div>

                    <div class="select-group">
                        <label for="city" class="input-label">City/Mun.</label>
                        <select id="city" name="city_id" disabled required>
                            <option value="" disabled selected>Select Municipality</option>
                        </select>
                    </div>

                    <div class="select-group">
                        <label for="barangay" class="input-label">Barangay</label>
                        <select id="barangay" name="barangay_id" disabled required>
                            <option value="" disabled selected>Select Barangay</option>
                        </select>
                    </div>

                    <!-- ✅ Uniform Register button -->
                    <button type="submit" name="signup" class="auth-button"><i class='bx bxs-user-plus'></i>Register</button>
                </form>
            </div>

            <!-- LOGIN FORM -->
            <div class="form-container sign-in">
                <form id="loginForm" method="post" action="login_auth.php" style="width: 900px;">
                    <h1 style="color:white">Login</h1>

                    <?php if (isset($_GET['error'])): ?>
                        <p class="error-message">
                            <?php
                            switch ($_GET['error']) {
                                case 'emptyfields':
                                    echo "Please fill in all fields.";
                                    break;
                                case 'wrongcredentials':
                                    echo "Invalid email or password.";
                                    break;
                                case 'databaseerror':
                                    echo "Database error occurred. Please try again later.";
                                    break;
                                case 'notverified':
                                    echo "Email not verified";
                                    break;
                                default:
                                    echo "An error occurred during login.";
                            }
                            ?>
                        </p>
                    <?php endif; ?>

                    <div class="input-group">
                        <label for="login-email" class="input-label">Email</label>
                        <i class='bx bxs-user-circle'></i>
                        <input type="email" id="login-email" placeholder="Email" name="email" required>
                    </div>

                    <div class="input-group">
                        <label for="loginPassword" class="input-label">Password</label>
                        <i class='bx bx-lock-alt'></i>

                        <i class='bx bx-show-alt icon-right' id="toggle-password" onclick="toggleLoginPasswordVisibility()"></i>

                        <input type="password" class="responsive-input" placeholder="Password" name="password" id="loginPassword" required>


                    </div>

                    <a href="forgot_password.php" style="color:white">Forgot Your Password?</a>

                    <!-- ✅ Uniform Login button -->
                    <button type="submit" name="signin" class="auth-button"><i class='bx bx-log-in-circle'></i>Login</button>
                </form>
            </div>

            <!-- TOGGLE SECTION -->
            <div class="toggle-container">
                <div class="toggle">
                    <div class="toggle-panel toggle-left">
                        <h1>Welcome to</h1>
                        <img src="assets/images/p2.jpg" alt="Logo" class="responsive-logo">
                        <p>Enter your personal details to use all of site features</p>
                        <button class="auth-button" id="login"><i class='bx bx-log-in-circle'></i>
                            Login</button>
                    </div>
                    <div class="toggle-panel toggle-right">
                        <h1>Welcome to</h1>
                        <img src="assets/images/p2.jpg" alt="Logo" class="responsive-logo">
                        <p>To access all of the site's features, please register with your personal information.</p>
                        <button class="auth-button signup" id="register"> <i class='bx bxs-user-plus'></i>Register</button>


                        </button>
                    </div>
                </div>
            </div>
        </div>
    </main>


    <?php
    include "assets/includes/footer.php"
    ?>
    <div class="modal fade" id="statusModal" tabindex="-1" aria-labelledby="statusModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="statusModalLabel"></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p id="modal-message-text"></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    <script>
        // PHP-injected logic to trigger the modal based on server-side variables
        <?php if (!empty($modal_message)): ?>

            document.addEventListener('DOMContentLoaded', function() {
                const modalElement = document.getElementById('statusModal');
                const modalTitle = document.getElementById('statusModalLabel');
                const modalBody = document.getElementById('modal-message-text');

                // 1. Set the content using the PHP variables
                modalTitle.textContent = "<?php echo addslashes($modal_title); ?>";
                modalBody.textContent = "<?php echo addslashes($modal_message); ?>";

                // Optional: Apply dynamic class for styling (e.g., success/error headers)
                // You would need CSS rules for .modal-header.modal-success etc.
                const modalHeader = modalElement.querySelector('.modal-header');
                modalHeader.classList.add('modal-' + "<?php echo $modal_type; ?>");

                // 2. Ensure the correct view is shown (login form)
                // If the modal is related to verification or registration, default to the login panel.
                $('.container').removeClass("active");

                // 3. Instantiate and show the Bootstrap Modal
                // NOTE: This requires the Bootstrap JS bundle to be loaded first!
                if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
                    const statusModal = new bootstrap.Modal(modalElement);
                    statusModal.show();
                } else {
                    console.error("Bootstrap JavaScript not loaded or initialized correctly.");
                }
            });

        <?php endif; ?>
    </script>
    <!-- <script>
        function togglePasswordVisibility(inputId, checkboxId) {
            const passwordInput = document.getElementById(inputId);
            const showPasswordCheckbox = document.getElementById(checkboxId);
            if (showPasswordCheckbox.checked) {
                passwordInput.type = "text";
            } else {
                passwordInput.type = "password";
            }
        }
    </script> -->
    <script>
        /**
         * Prevents keypresses that are NOT numbers (0-9) or a hyphen (-).
         */
        function isNumberKeyOrHyphen(evt) {
            const charCode = (evt.which) ? evt.which : evt.keyCode;

            // 48-57 are numbers 0-9; 45 is the hyphen (-)
            if (charCode > 31 && (charCode < 48 || charCode > 57) && charCode !== 45) {
                return false;
            }

            return true;
        }

        function toggleLoginPasswordVisibility() {
            // 1. Target the input field using the ID from the HTML snippet
            const passwordInput = document.getElementById('loginPassword');
            // 2. Target the icon using the ID from the HTML snippet
            const toggleIcon = document.getElementById('toggle-password');

            if (!passwordInput || !toggleIcon) {
                // This is a safety check; remove it if you don't need the console error
                console.error("Input or icon not found for Login form.");
                return;
            }

            // Toggle the input type and change the icon class
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                // Change icon to 'hide' (assuming 'bx-hide' is the correct class)
                toggleIcon.classList.remove('bx-show-alt');
                toggleIcon.classList.add('bx-hide');
            } else {
                passwordInput.type = 'password';
                // Change icon back to 'show'
                toggleIcon.classList.remove('bx-hide');
                toggleIcon.classList.add('bx-show-alt');
            }
        }

        function toggleVisibility(inputId) {
            // 1. Target the input field using the passed ID
            const passwordInput = document.getElementById(inputId);
            // 2. Target the icon using its related ID (e.g., 'password' -> 'toggle-password')
            const toggleIcon = document.getElementById('toggle-' + inputId);

            if (!passwordInput || !toggleIcon) {
                console.error("Input or icon not found for ID:", inputId);
                return; // Stop if elements aren't found
            }

            // Toggle the input type and change the icon class
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                // Change icon to 'hide' (slashed eye)
                toggleIcon.classList.remove('bx-show-alt');
                toggleIcon.classList.add('bx-hide');
            } else {
                passwordInput.type = 'password';
                // Change icon back to 'show' (eye)
                toggleIcon.classList.remove('bx-hide');
                toggleIcon.classList.add('bx-show-alt');
            }
        }

        function togglePasswordVisibility() {
            // 1. Target the input field using its ID
            const passwordInput = document.getElementById('password');
            // 2. Target the icon using its ID
            const toggleIcon = document.getElementById('toggle-password');

            // Toggle the input type and change the icon class
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                // Change icon to 'hide' (slashed eye)
                toggleIcon.classList.remove('bx-show-alt');
                toggleIcon.classList.add('bx-hide');
            } else {
                passwordInput.type = 'password';
                // Change icon back to 'show' (eye)
                toggleIcon.classList.remove('bx-hide');
                toggleIcon.classList.add('bx-show-alt');
            }
        }


        function togglePasswordVisibilityconfirm() {
            // 1. Target the input field using its ID
            const passwordInput = document.getElementById('confirmpassword');
            // 2. Target the icon using its ID
            const toggleIcon = document.getElementById('toggle-confirmpassword');

            // Toggle the input type and change the icon class
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                // Change icon to 'hide' (slashed eye)
                toggleIcon.classList.remove('bx-show-alt');
                toggleIcon.classList.add('bx-hide');
            } else {
                passwordInput.type = 'password';
                // Change icon back to 'show' (eye)
                toggleIcon.classList.remove('bx-hide');
                toggleIcon.classList.add('bx-show-alt');
            }
        }
    </script>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="assets/bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/aos/aos/aos.js"></script>
    <script>
        AOS.init();
    </script>

    <script>
        $(document).ready(function() {
            var isSignUpMode = true; // 🌟 ASSUMPTION: Set to true if this form is immediately visible.

            // Assuming this toggles the container, but setting isSignUpMode to true
            // immediately if the user is already on the signup page helps.
            $('#register').click(function() {
                isSignUpMode = true;
                $('.container').addClass("active");
            });

            $('#login').click(function() {
                isSignUpMode = false;
                $('.container').removeClass("active");
            });

            // --- PASSWORD MATCHING FUNCTION ---
            function checkPasswordMatchAndDisplay() {
                let password = $('#password').val();
                let confirmPassword = $('#confirmpassword').val();
                let matchErrorDiv = $('#password-match-error');

                if (confirmPassword.length > 0) {
                    if (password === confirmPassword) {
                        matchErrorDiv.text("✓ Passwords match!").css('color', '#7CFC00');
                    } else {
                        matchErrorDiv.text("✕ Passwords do not match.").css('color', 'yellow');
                    }
                } else {
                    matchErrorDiv.text("");
                }
            }

            // --- PASSWORD REQUIREMENTS ---
            $('#password').on('input', function() {
                if (isSignUpMode) {
                    let password = $(this).val();
                    let hasUpperCase = /[A-Z]/.test(password);
                    let hasNumber = /\d/.test(password);
                    let hasSpecial = /[^a-zA-Z0-9\s]/.test(password);
                    let hasLength = password.length >= 8;

                    $('#req-upper').toggleClass('valid', hasUpperCase);
                    $('#req-number').toggleClass('valid', hasNumber);
                    $('#req-special').toggleClass('valid', hasSpecial);
                    $('#req-length').toggleClass('valid', hasLength);

                    checkPasswordMatchAndDisplay();
                }
            });

            $('#confirmpassword').on('blur input', function() {
                if (isSignUpMode) {
                    checkPasswordMatchAndDisplay();
                }
            });

            // --- SIGNUP FORM SUBMISSION ---
            $('#signupForm').submit(function(e) {
                let password = $('#password').val();
                let confirmPassword = $('#confirmpassword').val();
                let isValid = true;

                if (password !== confirmPassword) {
                    $('#password-match-error').text("Passwords do not match!").css('color', 'yellow');
                    isValid = false;
                } else {
                    $('#password-match-error').text("");
                }

                let hasUpperCase = /[A-Z]/.test(password);
                let hasNumber = /\d/.test(password);
                let hasSpecial = /[^a-zA-Z0-9\s]/.test(password);
                let hasLength = password.length >= 8;

                $('#req-upper').toggleClass('valid', hasUpperCase);
                $('#req-number').toggleClass('valid', hasNumber);
                $('#req-special').toggleClass('valid', hasSpecial);
                $('#req-length').toggleClass('valid', hasLength);

                if (!hasUpperCase || !hasNumber || !hasSpecial || !hasLength) {
                    isValid = false;
                }

                if (!isValid) {
                    e.preventDefault();
                }
            });

            // --- REGION → PROVINCE/DISTRICT → CITY → BARANGAY FIXES ---
            // --- REGION → PROVINCE/DISTRICT → CITY → BARANGAY FIXES ---
            const regionDropdown = document.getElementById('region');
            const provinceDropdown = document.getElementById('province');
            const cityDropdown = document.getElementById('city');
            const barangayDropdown = document.getElementById('barangay');
            const provinceLabel = document.getElementById('province-label'); // ✅ THIS IS THE FIX

            // This function is defined globally for the inline event in the HTML
            window.isNumberKeyOrHyphen = function(evt) {
                var charCode = (evt.which) ? evt.which : event.keyCode;
                if (charCode > 31 && (charCode < 48 || charCode > 57) && charCode !== 45) {
                    return false;
                }
                return true;
            }

            regionDropdown.addEventListener('change', function() {
                const selectedRegionCode = this.value;


                // Define label text once and use consistently
                // '130000000' is the PSGC code for NCR
                const provinceOrDistrictLabel = selectedRegionCode == "13" ? "District" : "Province";


                // Set the visible label text
                provinceLabel.textContent = provinceOrDistrictLabel;

                provinceDropdown.disabled = false;
                provinceDropdown.innerHTML = `<option value="" disabled selected>Loading ${provinceOrDistrictLabel}s...</option>`;
                cityDropdown.disabled = true;
                cityDropdown.innerHTML = '<option value="" disabled selected>Select Municipality</option>';
                barangayDropdown.disabled = true;
                barangayDropdown.innerHTML = '<option value="" disabled selected>Select Barangay</option>';

                if (selectedRegionCode) {
                    fetch('get_provinces.php?regCode=' + selectedRegionCode)
                        .then(response => response.json())
                        .then(data => {
                            // Use the consistent variable for the placeholder option
                            provinceDropdown.innerHTML = `<option value="" disabled selected>Select ${provinceOrDistrictLabel}</option>`;
                            if (data.length > 0) {
                                data.forEach(province => {
                                    const option = document.createElement('option');
                                    option.value = province.provCode;
                                    option.textContent = province.provDesc;
                                    provinceDropdown.appendChild(option);
                                });
                            } else {
                                provinceDropdown.innerHTML = `<option value="" disabled selected>No ${provinceOrDistrictLabel.toLowerCase()}s found</option>`;
                            }
                        })
                        .catch(error => {
                            console.error('Error fetching provinces:', error);
                            provinceDropdown.innerHTML = '<option value="" disabled selected>Error loading data</option>';
                        });
                }
            });

            provinceDropdown.addEventListener('change', function() {
                const selectedProvinceCode = this.value;

                cityDropdown.disabled = false;
                cityDropdown.innerHTML = '<option value="" disabled selected>Loading...</option>';
                barangayDropdown.disabled = true;
                barangayDropdown.innerHTML = '<option value="" disabled selected>Select Barangay</option>';

                if (selectedProvinceCode) {
                    fetch('get_cities.php?provCode=' + selectedProvinceCode)
                        .then(response => response.json())
                        .then(data => {
                            cityDropdown.innerHTML = '<option value="" disabled selected>Select Municipality</option>';
                            if (data.length > 0) {
                                data.forEach(city => {
                                    const option = document.createElement('option');
                                    option.value = city.citymunCode;
                                    option.textContent = city.citymunDesc;
                                    cityDropdown.appendChild(option);
                                });
                            } else {
                                cityDropdown.innerHTML = '<option value="" disabled selected>No municipalities found</option>';
                            }
                        })
                        .catch(error => {
                            console.error('Error fetching municipalities:', error);
                            cityDropdown.innerHTML = '<option value="" disabled selected>Error loading municipalities</option>';
                        });
                }
            });

            cityDropdown.addEventListener('change', function() {
                const selectedCityCode = this.value;

                barangayDropdown.disabled = false;
                barangayDropdown.innerHTML = '<option value="" disabled selected>Loading...</option>';

                if (selectedCityCode) {
                    fetch('get_barangays.php?citymunCode=' + selectedCityCode)
                        .then(response => response.json())
                        .then(data => {
                            barangayDropdown.innerHTML = '<option value="" disabled selected>Select Barangay</option>';
                            if (data.length > 0) {
                                data.forEach(barangay => {
                                    const option = document.createElement('option');
                                    option.value = barangay.brgyCode;
                                    option.textContent = barangay.brgyDesc;
                                    barangayDropdown.appendChild(option);
                                });
                            } else {
                                barangayDropdown.innerHTML = '<option value="" disabled selected>No barangays found</option>';
                            }
                        })
                        .catch(error => {
                            console.error('Error fetching barangays:', error);
                            barangayDropdown.innerHTML = '<option value="" disabled selected>Error loading barangays</option>';
                        });
                }
            });
        });
    </script>


</body>

</html>