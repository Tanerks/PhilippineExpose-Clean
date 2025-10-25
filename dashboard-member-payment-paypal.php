<?php
session_start();

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$userId = $_SESSION['user_id'];

// Database connection
require 'assets/includes/database.php';
require_once "assets/includes/update_last_activity.php";

$latestInquiry = null;
$error = null;

try {
    // Fetch the latest inquiry for the logged-in user using the correct column name 'date_sent'
    $stmt = $con->prepare("SELECT subject, message, date_sent FROM inquiries WHERE user_id = :user_id ORDER BY date_sent DESC LIMIT 1");
    $stmt->bindParam(':user_id', $userId, PDO::PARAM_INT);
    $stmt->execute();
    $latestInquiry = $stmt->fetch(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $error = "Database error: " . $e->getMessage();
}

// Fetch user data for the welcome card
$user = null;
try {
    $stmt = $con->prepare("SELECT first_name, middle_name, last_name FROM users WHERE id = :user_id");
    $stmt->bindParam(':user_id', $userId, PDO::PARAM_INT);
    $stmt->execute();
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $error = $error ?: "Database error fetching user data: " . $e->getMessage();
}
?>


</html>
<!DOCTYPE html>
<html lang="en">
<!-- [Head] start -->

<head>
    <title> PHILPPINE EXPOSÉ</title>
    <!-- [Meta] -->
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />

    <meta
        name="description"
        content="Berry is made using Bootstrap 5 design framework. Download the free admin template & use it for your project." />
    <meta name="keywords" content="Berry, Dashboard UI Kit, Bootstrap 5, Admin Template, Admin Dashboard, CRM, CMS, Bootstrap Admin Template" />
    <meta name="author" content="CodedThemes" />

    <!-- [Favicon] icon -->
    <link rel="icon" href="dashboard0/dist/assets/images/icon1.jpg" type="image/x-icon" />
    <!-- [Google Font] Family -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" id="main-font-link" />
    <!-- [Tabler Icons] https://tablericons.com -->
    <link rel="stylesheet" href="dashboard0/dist/assets/fonts/tabler-icons.min.css" />
    <!-- [Material Icons] https://fonts.google.com/icons -->
    <link rel="stylesheet" href="dashboard0/dist/assets/fonts/material.css" />
    <!-- [Template CSS Files] -->
    <link rel="stylesheet" href="dashboard0/dist/assets/css/style.css" id="main-style-link" />
    <!-- <link rel="stylesheet" href="dashboard0/dist/assets/css/style-preset.css" id="preset-style-link" /> -->

    <script src="https://apis.google.com/js/platform.js" async defer></script>
    <script>
        function onLoad() {
            gapi.load('auth2', () => {
                gapi.auth2.init({
                    client_id: 'YOUR_GOOGLE_CLIENT_ID.apps.googleusercontent.com',
                    prompt: 'none' // Add this line to attempt silent sign-in
                }).then(() => {
                    const authInstance = gapi.auth2.getAuthInstance();
                    if (authInstance.isSignedIn.get()) {
                        console.log('User is already signed in.');
                        // Redirect to dashboard or logged-in area
                        window.location.href = 'dashboard.php'; // Replace with your actual dashboard URL
                    } else {
                        console.log('No user signed in or silent sign-in failed.');
                        // Optionally, you can trigger the display of your sign-in button here
                    }
                });
            });
        }

        // Function to handle successful sign-in (you might already have this)
        function onSignIn(googleUser) {
            const id_token = googleUser.getAuthResponse().id_token;
            console.log('ID Token: ' + id_token);
            // Send the ID token to your server for verification and session creation
            // Example using fetch API:
            fetch('verify_google_login.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: 'id_token=' + encodeURIComponent(id_token)
                })
                .then(response => response.json())
                .then(data => {
                    console.log('Login response:', data);
                    if (data.status === 'success') {
                        window.location.href = 'dashboard.php'; // Redirect on successful login
                    } else {
                        // Handle login error (display message to user)
                        console.error('Google login failed:', data.message);
                    }
                });
        }

        document.addEventListener('DOMContentLoaded', onLoad);
    </script>
    <style>
        .payment-card {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            height: 100%;
            text-align: center;
            padding: 20px;
        }

        .payment-logo {
            height: 120px;
            /* Fixed height for logos */
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 15px;
        }

        .payment-logo img {
            max-height: 100%;
            max-width: 100%;
            object-fit: contain;
        }

        .payment-description {
            flex-grow: 1;
        }

        .welcome-card,
        .inquiry-card {
            max-width: 400px;
            margin: 20px auto;
            border: 1px solid #f0f0f0;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            background-color: #fff;
        }

        .card-body {
            padding: 20px;
            text-align: center;
        }

        .welcome-text {
            font-size: 1.5rem;
            color: #333;
            margin-bottom: 10px;
        }

        .full-name {
            font-size: 1.8rem;
            color: #007bff;
            font-weight: bold;
            margin-bottom: 15px;
        }

        .inquiry-title {
            font-size: 1.2rem;
            color: #555;
            margin-bottom: 8px;
            font-weight: bold;
        }

        .inquiry-subject {
            font-size: 1rem;
            color: #333;
            margin-bottom: 5px;
        }

        .inquiry-message {
            font-size: 0.9rem;
            color: #666;
            text-align: left;
            margin-bottom: 10px;
            border: 1px solid #eee;
            padding: 10px;
            border-radius: 5px;
        }

        .inquiry-date {
            font-size: 0.8rem;
            color: #777;
        }

        .error-message {
            color: red;
            text-align: center;
            margin-top: 20px;
        }
    </style>
</head>
<!-- [Head] end -->
<!-- [Body] Start -->

<body>
    <!-- [ Pre-loader ] start -->
    <div class="loader-bg">
        <div class="loader-track">
            <div class="loader-fill"></div>
        </div>
    </div>
    <!-- [ Pre-loader ] End -->
    <!-- [ Header Topbar ] start -->
    <header class="pc-header">
        <div class="m-header">
            <a href="dashboard-member.php" class="b-brand">
                <!-- ========   change your logo hear   ============ -->
                <img src="dashboard0/dist/assets/images/p2.jpg" alt="" class="logo logo-lg" />
            </a>
            <!-- ======= Menu collapse Icon ===== -->
            <div class="pc-h-item">
                <a href="#" class="pc-head-link head-link-secondary m-0" id="sidebar-hide">
                    <i class="ti ti-menu-2"></i>
                </a>
            </div>
        </div>
        <div class="header-wrapper"> <!-- [Mobile Media Block] start -->
            <div class="me-auto pc-mob-drp">
                <ul class="list-unstyled">
                    <li class="pc-h-item header-mobile-collapse">
                        <a href="#" class="pc-head-link head-link-secondary ms-0" id="mobile-collapse">
                            <i class="ti ti-menu-2"></i>
                        </a>
                    </li>
                    <li class="dropdown pc-h-item d-inline-flex d-md-none">
                        <a class="pc-head-link head-link-secondary dropdown-toggle arrow-none m-0" data-bs-toggle="dropdown" href="#"
                            role="button" aria-haspopup="false" aria-expanded="false">
                            <i class="ti ti-search"></i>
                        </a>
                        <div class="dropdown-menu pc-h-dropdown drp-search">
                            <form class="px-3">
                                <div class="form-group mb-0 d-flex align-items-center">
                                    <i class="ti ti-search"></i>
                                    <input type="search" class="form-control border-0 shadow-none" placeholder="Search here..." />
                                </div>
                            </form>
                        </div>
                    </li>

                </ul>
            </div>
            <!-- [Mobile Media Block end] -->
            <div class="ms-auto">
                <ul class="list-unstyled">


                    <form class="d-flex align-items-center" action="dashboard-member-search.php" method="GET">
                        <input class="form-control me-2" type="search" name="query" placeholder="Search..." aria-label="Search">
                        <button class="btn btn-primary" type="submit">Search</button>
                    </form>


                    <li class="dropdown pc-h-item header-user-profile">
                        <?php include "assets/includes/name_profilepic.php" ?>
                        <div class="dropdown-menu dropdown-user-profile dropdown-menu-end pc-h-dropdown">
                            <div class="dropdown-header">


                                <hr />
                                <div class="profile-notification-scroll position-relative" style="max-height: calc(100vh - 280px)">
                                    <div class="upgradeplan-block bg-light-warning rounded">

                                        <hr />
                                        <a href="dashboard-member-account.php" class="dropdown-item">
                                            <i class="ti ti-settings"></i>
                                            <span>Account Settings</span>
                                        </a>

                                        <form id="logoutForm" action="logout_process.php" method="post" onsubmit="handleLogout(event)">
                                            <button type="submit" class="dropdown-item">
                                                <i class="ti ti-logout"></i>
                                                <span>Logout</span>
                                            </button>
                                        </form>
                                    </div>
                                </div>

                            </div>
                    </li>
                </ul>
            </div>
        </div>
    </header>
    <!-- [ Header ] end -->
    <!-- [ Sidebar Menu ] start -->
    <nav class="pc-sidebar">
        <div class="navbar-wrapper">
            <div class="m-header">
                <a href="index.html" class="b-brand">
                    <!-- ========   Change your logo from here   ============ -->
                    <img src="dashboard0/dist/assets/images/logo-dark.svg" alt="" class="logo logo-lg" />
                </a>
            </div>
            <div class="navbar-content">
                <ul class="pc-navbar">
                    <li class="pc-item pc-caption">
                        <label>Dashboard</label>
                        <i class="ti ti-dashboard"></i>
                    </li>
                    <li class="pc-item nav-link ">
                        <a href="dashboard-member.php" class="nav-link pc-link"><span class="pc-micon"><i class="ti ti-dashboard"></i></span><span
                                class="pc-mtext">Dashboard</span></a>
                    </li>
                    <li class="pc-item pc-caption">
                        <label>Legal Notice</label>
                        <i class="ti ti-newspaper"></i>
                    </li>

                    <li class="pc-item">
                        <a href="dashboard-member-legalnotice.php" class="pc-link"><span class="pc-micon"><i class="ti ti-file"></i></span><span
                                class="pc-mtext">Legal Notice</span></a>
                    </li>

                    <li class="pc-item pc-caption active">
                        <label>Transaction</label>
                        <i class="ti ti-currency-dollar"></i>
                    </li>

                    <!-- Payment Methods -->
                    <li class="pc-item active">
                        <a href="dashboard-member-payment-methods.php" class="pc-link">
                            <span class="pc-micon"><i class="ti ti-credit-card"></i></span>
                            <span class="pc-mtext">Payment Methods</span>
                        </a>
                    </li>

                    <!-- Payment History -->
                    <li class="pc-item">
                        <a href="dashboard-member-transaction-history.php" class="pc-link">
                            <span class="pc-micon"><i class="ti ti-history"></i></span>
                            <span class="pc-mtext">Payment History</span>
                        </a>
                    </li>

                    <!-- (Optional) Keep the main Payment option if you need it -->

                    <li class="pc-item">
                        <a href="dashboard-member-inquiries.php" class="pc-link"><span class="pc-micon"><i class="ti ti-help"></i></span><span class="pc-mtext">Inquiries</span></a>
                    </li>






                </ul>

            </div>
        </div>
    </nav>
    <!-- [ Sidebar Menu ] end -->



    <!-- [ Main Content ] start -->
    <div class="pc-container">

        <div class="pc-content">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="dashboard-member.php">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="dashboard-member-payment-methods.php">Payment Methods</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Paypal Payment</li>
                </ol>
            </nav>

            <div class="container mt-5">
                <h2 class="mb-4 text-center">PayPal Payment Form</h2>

                <div class="card shadow-sm p-4" style="max-width: 500px; margin: auto;">
                    <form id="paypal-form">
                        <!-- Subject -->
                        <div class="mb-3">
                            <label for="subject" class="form-label">Subject</label>
                            <input type="text" class="form-control" id="subject" name="subject" placeholder="Payment for services" required>
                        </div>

                        <!-- Message -->
                        <div class="mb-3">
                            <label for="message" class="form-label">Message</label>
                            <textarea class="form-control" id="message" name="message" rows="3" placeholder="Details about the payment" required></textarea>
                        </div>

                        <!-- Amount -->
                        <div class="mb-3">
                            <label for="amount" class="form-label">Amount (PHP)</label>
                            <input type="number" class="form-control" id="amount" name="amount" placeholder="10.00" step="0.01" min="0.01" required>
                        </div>

                        <!-- PayPal Button -->
                        <div id="paypal-button-container" class="mt-4"></div>
                    </form>
                </div>
            </div>
        </div>
    </div>


    <!-- Load PayPal SDK -->
    <!-- Load PayPal SDK with PHP currency -->



    <script>
        const amountInput = document.getElementById('amount');

        // Prevent invalid keys
        amountInput.addEventListener('keydown', function(e) {
            if (["e", "E", "+", "-"].includes(e.key)) {
                e.preventDefault();
            }
            if (e.key === "." && e.target.value.includes(".")) {
                e.preventDefault();
            }
        });

        // Clean pasted values
        amountInput.addEventListener('paste', function(e) {
            e.preventDefault();
            let pasteData = (e.clipboardData || window.clipboardData).getData('text');
            pasteData = pasteData.replace(/[^0-9.]/g, ''); // Remove all non-numeric/non-dot
            let parts = pasteData.split('.');
            if (parts.length > 2) {
                pasteData = parts[0] + '.' + parts.slice(1).join('');
            }
            amountInput.value = pasteData;
        });
    </script>

    <script src="https://www.paypal.com/sdk/js?client-id=AX3qRBPLb5xiv1yGJ0COyoIu5cdYQvqIUa2s5sujq3ikDFJncMPOirN54Yc25bmIu9R3w3MqQohwMGU3&currency=PHP"></script>


    <script>
        paypal.Buttons({
            createOrder: function(data, actions) {
                let amount = document.getElementById('amount').value;
                let subject = document.getElementById('subject').value;
                let message = document.getElementById('message').value;

                if (!amount || !subject || !message) {
                    alert('⚠️ Please fill out all fields before paying.');
                    return;
                }

                return actions.order.create({
                    purchase_units: [{
                        description: subject + " - " + message,
                        amount: {
                            currency_code: "PHP",
                            value: amount
                        }
                    }]
                });
            },
            onApprove: function(data, actions) {
                return actions.order.capture().then(function(details) {
                    // Alert payment success
                    alert('✅ Payment completed by ' + details.payer.name.given_name);

                    // Prepare data to send to PHP
                    let formData = new FormData();
                    formData.append("payer_name", details.payer.name.given_name + " " + details.payer.name.surname);
                    formData.append("subject", document.getElementById('subject').value);
                    formData.append("message", document.getElementById('message').value);
                    formData.append("amount", document.getElementById('amount').value);
                    formData.append("payment_method", "PayPal");

                    // Send data to PHP (userid will come from PHP session)
                    fetch("save_payments.php", {
                            method: "POST",
                            body: formData
                        })
                        .then(res => res.text())
                        .then(data => {
                            console.log(data);
                            alert(data); // Show save status

                            // Clear the form if saved successfully
                            if (data.includes("✅ Payment record saved.")) {
                                document.getElementById('paypal-form').reset();
                            }
                        })
                        .catch(err => console.error("Error saving payment:", err));
                });
            }
        }).render('#paypal-button-container');
    </script>









    <!-- [ Main Content ] end -->
    <?php include "footer.php" ?>
    <!-- Required Js -->
    <script src="dashboard0/dist/assets/js/plugins/popper.min.js"></script>
    <script src="dashboard0/dist/assets/js/plugins/simplebar.min.js"></script>
    <script src="dashboard0/dist/assets/js/plugins/bootstrap.min.js"></script>
    <script src="dashboard0/dist/assets/js/config.js"></script>
    <script src="dashboard0/dist/assets/js/pcoded.js"></script>
    <script src="dashboard0/dist/assets/js/layoutTheme.js"></script>


    <!-- [Page Specific JS] start -->
    <!-- Apex Chart -->

    <script src="dashboard0/dist/assets/js/plugins/apexcharts.min.js"></script>
    <script src="dashboard0/dist/assets/js/pages/dashboard-default.js"></script>
    <!-- [Page Specific JS] end -->

    <script>
        function signOutAndSubmit() {
            const auth2 = gapi.auth2.getAuthInstance();
            if (auth2) {
                auth2.signOut().then(() => {
                    console.log('User signed out of Google.');
                    document.getElementById('logoutForm').submit(); // Submit the form after Google sign-out
                }).catch((error) => {
                    console.error('Error signing out of Google:', error);
                    document.getElementById('logoutForm').submit(); // Submit the form even if Google sign-out fails
                });
            } else {
                console.log('Google Auth instance not initialized.');
                document.getElementById('logoutForm').submit(); // Submit the form if Google Auth is not initialized
            }
        }

        function onLoad() {
            gapi.load('auth2', () => {
                gapi.auth2.init({
                    client_id: '1013224873425-2t7op3mg1ja4sc3sdnb7gre5kfndh7vu.apps.googleusercontent.com'
                }); // Replace with your actual client ID
            });
        }

        document.addEventListener('DOMContentLoaded', onLoad);

        function handleLogout(event) {
            event.preventDefault(); // Prevent the default form submission
            signOutAndSubmit(); // Call our combined function
        }

        document.getElementById('amount').addEventListener('keydown', function(e) {
            // Disallow: e, E, +, -, .
            if (["e", "E", "+", "-"].includes(e.key)) {
                e.preventDefault();
            }
        });
    </script>

</body>
<!-- [Body] end -->

</html>