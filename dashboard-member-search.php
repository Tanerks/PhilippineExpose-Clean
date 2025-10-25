<?php
// dashboard-member-inquiries.php (for displaying inquiries to members)
session_start();

//  pang stored proc to send the last activity in the database
try {

    $updateActivity = $con->prepare("CALL UpdateUserActivity(?)");
    $updateActivity->execute([$userId]);
} catch (PDOException $e) {

    error_log("Error updating user activity via SP: " . $e->getMessage());
}

// Check if the user is logged in and is a member
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'member') {
    header("Location: login.php");
    exit();
}

$userId = $_SESSION['user_id'];

// Include database connection
// Get the search term
$search = $_GET['query'] ?? '';

require_once "assets/includes/database.php";
require_once "assets/includes/update_last_activity.php";

if ($search !== '') {
    // Use prepared statement to avoid SQL injection
    $sql = "SELECT id, content 
            FROM legal_notices 
            WHERE content LIKE :search 
            ORDER BY created_at DESC";

    // Prepare the SQL statement
    $stmt = $con->prepare($sql);

    // Bind the parameter
    $likeSearch = '%' . $search . '%';
    $stmt->bindParam(':search', $likeSearch, PDO::PARAM_STR);

    // Execute the query
    $stmt->execute();

    // Fetch the results
    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
} else {
    // If no search term is provided, fetch all or return empty depending on your need
    $result = [];
}
?>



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
    <style>
        .container {
            margin-top: 20px;
            margin-bottom: 30px;
        }

        .card-equal-height {
            display: flex;
            flex-direction: column;
            height: 100%;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }

        .card-body-equal-height {
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            max-height: 400px;
            /* Adjust this value as needed */
            overflow-y: auto;
            /* Enable vertical scrolling */
        }

        .row-cols-md-2>* {
            flex-basis: calc(50% - 1rem);
            /* Adjust for margin */
        }

        .preview-content {
            overflow: visible;
            /* Let content flow within the scrollable area */
            position: relative;


        }

        #previewBox {
            width: <?php echo $previewBoxWidth; ?>;
            height: <?php echo $previewBoxHeight; ?>;
            border: 1px solid #333;
            position: relative;
            background-color: #f0f0f0;
            margin-bottom: 2000px;
            margin: 20px auto;
            overflow: hidden;

        }

        .preview-image {
            position: absolute;
            display: block;
            z-index: 2;
            /* Ensure uploaded images are on top */
        }

        .border-image {
            position: absolute;
            display: block;
            z-index: 1;
            /* Ensure border images are behind uploaded images */
        }

        .content-preview {
            position: absolute;
            white-space: pre-wrap;
            overflow: hidden;
            z-index: 3;
            /* Ensure text is on top of images */

        }

        <?php foreach ($contentBoxes as $index => $content): ?>#content_<?php echo $index; ?> {
            top: <?php echo htmlspecialchars($content['top_position']); ?>;
            left: <?php echo htmlspecialchars($content['left_position']); ?>;
            width: <?php echo htmlspecialchars($content['width']); ?>;
            height: <?php echo htmlspecialchars($content['height']); ?>;
            font-size: <?php echo htmlspecialchars($content['font_size']); ?>;
            font-weight: <?php echo htmlspecialchars($content['font_weight']); ?>;
            font-style: <?php echo htmlspecialchars($content['font_style']); ?>;
            text-decoration: <?php echo htmlspecialchars($content['text_decoration']); ?>;
        }

        <?php endforeach; ?>@media (max-width: 767px) {

            /* Adjust breakpoint if needed */
            .col-md-2 .card-body {
                display: flex;
                flex-direction: row;
                /* Stack the items within the card-body */
            }

            .container-fluid.mt-5.d-flex.justify-content-center.align-items-center {
                flex-direction: column;
                align-items: center;
                /* Keep items centered horizontally */
            }

            .container-fluid.mt-5.d-flex.justify-content-center.align-items-center img {
                margin-right: 0 !important;
                /* Remove right margin on small screens */
                margin-bottom: 15px;
                /* Add some vertical space between images */
            }

            .col-md-2 .card-body>div:nth-child(1) {
                /* Target the "Publication Date" container */
                order: 0;
                /* Keep it at the top */
            }

            .col-md-2 .card-body>div:nth-child(2) {
                /* Target the "other news 1" container */
                order: 2;
                /* Move it to the bottom */
            }

            .col-md-2 .card-body>div:nth-child(3) {
                /* Target the "other news 2" container */
                order: 1;
                /* Move it above "other news 1" */
            }
        }



        .card2 {
            display: inline-block;
            width: var(--card2_width);
            margin: 0;
            /* Ensure no margins are interfering with packing */
            margin-bottom: var(--gap);
            /* Use the gap variable for vertical spacing if needed */
            vertical-align: top;
            box-sizing: border-box;
            /* Add a border for visualization during debugging if needed */
            /* border: 1px solid #ccc; */
        }

        .card2 img {
            display: block;
            width: 100%;
            height: auto;
        }

        .card2-content {
            padding: 15px;
        }

        .card2-title {
            margin-top: 0;
            margin-bottom: 8px;
            font-size: 1em;
            font-weight: bold;
            color: #333;
        }

        .card2-description {
            font-size: 0.85em;
            color: #666;
        }

        .issue-dates-list {
            list-style: none;
            padding: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .issue-dates-list li form button {
            border: none;
            padding: 5px 10px;
            margin-bottom: 3px;
            text-align: center;
            text-decoration: none;
            color: inherit;
            width: auto;
        }

        #searchDate {
            margin-bottom: 5px;
            width: 80%;
            margin-left: auto;
            margin-right: auto;
            display: block;
        }

        .issue-dates-list li form button:hover {
            background-color: #f9f9f9;
            color: #FF6666;
        }

        .issue-dates-list-container {
            border: 1px solid #eee;
            border-radius: 5px;
            padding: 10px;
        }

        .card-body>.mb-2 {
            border: 1px solid #ccc;
            padding: 10px;
            border-radius: 5px;
            display: flex;
            flex-direction: column;
            align-items: stretch;
        }

        #searchDate {
            margin-bottom: 5px;
        }

        .card-footer a {
            display: block;
            padding: 8px 0;
            text-decoration: none;
            color: black;
        }

        .card-footer a:hover {
            border-top: 1px solid #eee;
            border-radius: 0 0 5px 5px;
            text-decoration: none;
            color: black;
            display: block;
            text-align: center;
            padding: 8px 0;
        }

        .card-header {
            background-color: #f8f9fa;
            /* A light background color */
            color: #333;
            /* Darker text color */
            padding: 12px 15px;
            /* Add some padding around the text */
            border-bottom: 2px solid #ddd;
            /* A subtle bottom border */
            text-align: center;
            /* Center the text */
            font-size: 1.1em;
            /* Slightly larger font size */
            font-weight: bold;
            /* Make it bold */
            border-radius: 5px 5px 0 0;
            /* Rounded top corners to match the card */
            margin-bottom: 10px;
            /* Add some space below the header */
        }

        .mb-2 .card-header img {
            height: 150px;
            /* Example fixed height */
            width: 100%;
            /* Make it take the full width of the header */
            object-fit: contain;
            /* Maintain aspect ratio and cover the container */

        }

        .mb-2 .card-body img {
            height: 300px;
            /* Example fixed height */
            width: 100%;
            /* Example percentage width */
            display: block;
            /* To center the image using margin auto */
            margin: 0 auto;
            /* Center the image horizontally */
            object-fit: contain;
            /* Maintain aspect ratio and fit within the container */
        }

        /* Styles for the banner */
        .banner {
            background-color: #e9ecef;
            /* Light gray background */
            padding: 20px;
            text-align: center;
            margin-top: 20px;
            /* Add some space above the banner */
            margin-bottom: 20px;
            /* Add some space below the banner */
            border-radius: 8px;
        }

        .banner h2 {
            color: #007bff;
            /* Blue heading */
            margin-bottom: 10px;
        }

        .banner p {
            color: #555;
            font-size: 1em;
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
                <a href="dashboard-member.php" class="b-brand">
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

                    <li class="pc-item pc-caption ">
                        <label>Transaction</label>
                        <i class="ti ti-currency-dollar"></i>
                    </li>
                    <li class="pc-item">
                        <a href="#" class="pc-link"><span class="pc-micon"><i
                                    class="ti ti-credit-card"></i></span><span class="pc-mtext">Payment</span></a>
                    </li>
                    <li class="pc-item ">
                        <a href="dashboard-member-inquiries.php" class="pc-link"><span class="pc-micon"><i class="ti ti-help"></i></span><span class="pc-mtext">Inquiries</span></a>
                    </li>






                </ul>

            </div>
        </div>
    </nav>
    <!-- [ Sidebar Menu ] end -->



    <!-- [ Main Content ] start -->
    <div class="pc-container py-4">

        <div class="pc-content ">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="dashboard-member.php">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="dashboard-member-legalnotice.php">Legal Notices</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Search</li>
                </ol>
            </nav>
            <!-- [ Main Content ] start -->
            <div class="container-fluid mt-4 ">
                <div style="border-bottom: 1px solid black;"></div>
            </div>

            <div class="banner">
                <h2 style="color:black;">Legal Notice Published</h2>
                <p>Your Official Source for Legal Updates</p>
            </div>

            <?php
            require 'assets/includes/database.php';

            $query = isset($_GET['query']) ? trim($_GET['query']) : '';

            ?>
            <section id="legalnotice">
                <div class="pin_container">
                    <div class="container">
                        <h1>
                            <?php
                            if (isset($_GET['query']) && !empty($_GET['query'])) {
                                echo 'Search Results';
                            } else {
                                echo 'Latest Legal Notices';
                            }
                            ?>
                        </h1>
                        <?php
                        require 'assets/includes/database.php';

                        try {
                            if (isset($_GET['query']) && !empty($_GET['query'])) {
                                // Perform search
                                $search = $_GET['query'];
                                $sql = "SELECT id, content
                            FROM legal_notices
                            WHERE content LIKE :search
                            ORDER BY created_at DESC";
                                $stmt = $con->prepare($sql);
                                $stmt->execute(['search' => '%' . $search . '%']);
                                $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

                                if ($results) {
                                    echo '<div class="row row-cols-1 row-cols-md-2 g-4">';
                                    foreach ($results as $row) {
                        ?>
                                        <div class="col">
                                            <div class="card card-equal-height">
                                                <div class="card-body card-body-equal-height">
                                                    <div class="preview-content">
                                                        <?php echo $row['content']; ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    <?php
                                    }
                                    echo '</div>';
                                } else {
                                    echo '<p class="alert alert-warning">No results found for "<strong>' . htmlspecialchars($search) . '</strong>".</p>';
                                }
                            } else {
                                // Fetch latest legal notices
                                $sql = "SELECT id, content
                            FROM legal_notices
                            ORDER BY created_at DESC";
                                $stmt = $con->prepare($sql);
                                $stmt->execute();
                                $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

                                if ($results) {
                                    echo '<div class="row row-cols-1 row-cols-md-2 g-4">';
                                    foreach ($results as $row) {
                                    ?>
                                        <div class="col">
                                            <div class="card card-equal-height">
                                                <div class="card-body card-body-equal-height">
                                                    <div class="preview-content">
                                                        <?php echo $row['content']; ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                        <?php
                                    }
                                    echo '</div>';
                                } else {
                                    echo '<p class="alert alert-info">No legal notices found.</p>';
                                }
                            }
                        } catch (PDOException $e) {
                            die("Database error: " . $e->getMessage());
                        } finally {
                            $stmt = null;
                            $con = null;
                        }
                        ?>
                    </div>
                </div>
            </section>
            <!-- [ Main Content ] end -->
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
    <script src="dashboard0/dist/assets/js/layoutTheme.js"></script>


    <!-- [Page Specific JS] start -->
    <!-- Apex Chart -->

    <script src="dashboard0/dist/assets/js/plugins/apexcharts.min.js"></script>
    <script src="dashboard0/dist/assets/js/pages/dashboard-default.js"></script>
    <!-- [Page Specific JS] end -->



</body>
<!-- [Body] end -->

</html>