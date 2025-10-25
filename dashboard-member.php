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
$openInquiriesCount = null;


try {
    // Fetch the full name AND the latest inquiry details in one statement
    $stmt = $con->prepare("
        SELECT
            full_name,
            subject,
            message,
            date_sent
        FROM
            user_inquiries_view
        WHERE
            user_id = :user_id
        ORDER BY
            date_sent DESC
        LIMIT 1
    ");
    $stmt->bindParam(':user_id', $userId, PDO::PARAM_INT);
    $stmt->execute();
    $latestDetails = $stmt->fetch(PDO::FETCH_ASSOC);

    // If successful, $latestDetails will contain all four columns.

} catch (PDOException $e) {
    $error = "Database error fetching user details: " . $e->getMessage();
}

// You can now access the name and inquiry from $latestDetails
// $userName = $latestDetails['full_name'];
// $inquirySubject = $latestDetails['subject'];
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

    <style>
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
                        <!-- <?php include "assets/includes/name_profilepic.php" ?> -->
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
                                        <form id="logoutForm" action="logout_process.php" method="post">
                                            <button type=" submit" class="dropdown-item">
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
                    <li class="pc-item nav-link active ">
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

                    <li class="pc-item pc-caption">
                        <label>Transaction</label>
                        <i class="ti ti-currency-dollar"></i>
                    </li>

                    <!-- Payment Methods -->
                    <li class="pc-item ">
                        <a href="dashboard-member-payment-methods.php" class="pc-link">
                            <span class="pc-micon"><i class="ti ti-credit-card"></i></span>
                            <span class="pc-mtext">Payment Methods</span>
                        </a>
                    </li>

                    <!-- Payment History -->
                    <li class="pc-item ">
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

            <!-- [ Main Content ] start -->
            <div class="container mt-5">
                <div class="row justify-content-center">
                    <div class="card">
                        <div class="card-body">

                            <div class="col-md-5 mb-4">
                                <div class="card shadow-sm border-0 welcome-card text-center">
                                    <div class="card-body py-4">
                                        <p class="text-muted mb-1 fs-6">Welcome,</p>
                                        <h4 class="text-primary fw-bold mb-0">
                                            <?php
                                            if ($user) {
                                                $firstName = htmlspecialchars(trim($user['first_name']));
                                                $middleName = htmlspecialchars(trim($user['middle_name']));
                                                $lastName = htmlspecialchars(trim($user['last_name']));
                                                echo $firstName . (empty($middleName) ? '' : ' ' . $middleName) . ' ' . $lastName;
                                            } else {
                                                echo "User Not Found";
                                            }
                                            ?>
                                        </h4>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-5 mb-4">
                                <?php
                                // Assume $openInquiriesCount holds the total number of open inquiries
                                // and $latestOpenInquiry holds the data for the most recent open inquiry
                                $hasOpenInquiries = ($openInquiriesCount > 0);
                                $cardClass = $hasOpenInquiries ? 'bg-warning text-dark' : 'bg-white border';
                                $titleText = $hasOpenInquiries ? 'Action Needed: ' . $openInquiriesCount . ' Open Inquir' . ($openInquiriesCount > 1 ? 'ies' : 'y') : 'Latest Inquiry Status';
                                $icon = $hasOpenInquiries ? '<i class="ti ti-alert-triangle me-2"></i>' : '<i class="ti ti-check me-2"></i>';
                                ?>

                                <div class="card shadow-sm inquiry-card <?php echo $cardClass; ?>">
                                    <div class="card-body">
                                        <h5 class="card-title fw-bold d-flex align-items-center mb-3">
                                            <?php echo $icon . $titleText; ?>
                                        </h5>

                                        <?php if ($hasOpenInquiries): ?>
                                            <p class="mb-2">Your **most recent open ticket** is:</p>
                                            <p class="fw-bold mb-3 truncate-text">
                                                <?php echo htmlspecialchars($latestOpenInquiry['subject']); ?>
                                            </p>
                                            <p class="small text-muted mb-3">
                                                Submitted on: <?php echo date("F j, Y", strtotime($latestOpenInquiry['date_sent'])); ?>
                                            </p>
                                            <a href="dashboard-member-inquiries.php" class="btn btn-dark btn-sm w-100">
                                                View All Open Inquiries (<?php echo $openInquiriesCount; ?>)
                                            </a>

                                        <?php elseif ($latestInquiry): ?>
                                            <p class="mb-2">Your **Latest Inquiry** was successfully sent:</p>
                                            <p class="fw-bold mb-3 truncate-text text-muted">
                                                <?php echo htmlspecialchars($latestInquiry['subject']); ?>
                                            </p>
                                            <p class="small text-muted mb-3">
                                                Sent on: <?php echo date("F j, Y, g:i a", strtotime($latestInquiry['date_sent'])); ?>
                                            </p>
                                            <a href="dashboard-member-inquiries.php" class="btn btn-outline-secondary btn-sm w-100">
                                                Check All Inquiries
                                            </a>
                                        <?php else: ?>
                                            <p class="mb-3">**No inquiries** have been sent yet.</p>
                                            <a href="dashboard-member-inquiries.php?action=new" class="btn btn-dark btn-sm w-100">
                                                Submit a New Inquiry
                                            </a>
                                        <?php endif; ?>

                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                    <!-- [ Main Content ] end -->
                </div>
            </div>
        </div>
    </div>
    <!-- [ Main Content ] end -->
    <?php include "footer.php" ?>
    <!-- Required Js -->
    <script src="dashboard0/dist/assets/js/plugins/popper.min.js"></script>
    <script src="dashboard0/dist/assets/js/plugins/simplebar.min.js"></script>
    <script src="dashboard0/dist/assets/js/plugins/bootstrap.min.js"></script>
    <script src="dashboard0/dist/assets/js/config.js"></script>
    <script src="dashboard0/dist/assets/js/pcoded.js"></script>
    <!-- <script src="dashboard0/dist/assets/js/layoutTheme.js"></script> -->


    <!-- [Page Specific JS] start -->
    <!-- Apex Chart -->

    <!-- <script src="dashboard0/dist/assets/js/plugins/apexcharts.min.js"></script> -->
    <!-- <script src="dashboard0/dist/assets/js/pages/dashboard-default.js"></script> -->
    <!-- [Page Specific JS] end -->



</body>
<!-- [Body] end -->

</html>