<?php
session_start();
require_once "assets/includes/update_last_activity.php";
// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$userId = $_SESSION['user_id'];

// Database connection
require 'assets/includes/database.php';

$latestInquiry = null;
$user = null;
$error = null;
$profile_picture_path = 'default-profile.png'; // Default image path

try {
    // Fetch the latest inquiry for the logged-in user
    $stmtInquiry = $con->prepare("SELECT subject, message, date_sent FROM inquiries WHERE user_id = :user_id ORDER BY date_sent DESC LIMIT 1");
    $stmtInquiry->bindParam(':user_id', $userId, PDO::PARAM_INT);
    $stmtInquiry->execute();
    $latestInquiry = $stmtInquiry->fetch(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $error = "Database error fetching inquiry: " . $e->getMessage();
}

try {
    // Fetch user details and join with location tables to get descriptions, and profile_picture_id
    $stmtUser = $con->prepare("
        SELECT
            u.first_name,
            u.middle_name,
            u.last_name,
            u.contact_number,
            u.street_address,
            u.region_id,
            u.province_id,
            u.city_id,
            u.barangay_id,
            u.profile_picture_id,
            rr.regDesc AS region_desc,
            rp.provDesc AS province_desc,
            rc.citymunDesc AS city_desc,
            rb.brgyDesc AS barangay_desc
        FROM users u
        LEFT JOIN refregion rr ON u.region_id = rr.regCode
        LEFT JOIN refprovince rp ON u.province_id = rp.provCode
        LEFT JOIN refcitymun rc ON u.city_id = rc.citymunCode
        LEFT JOIN refbrgy rb ON u.barangay_id = rb.brgyCode
        WHERE u.id = :user_id
    ");
    $stmtUser->bindParam(':user_id', $userId, PDO::PARAM_INT);
    $stmtUser->execute();
    $user = $stmtUser->fetch(PDO::FETCH_ASSOC);

    // Retrieve profile picture path if profile_picture_id exists
    if ($user && $user['profile_picture_id']) {
        $stmtPic = $con->prepare("SELECT filepath FROM profile_pictures WHERE id = :profile_picture_id");
        $stmtPic->bindParam(':profile_picture_id', $user['profile_picture_id'], PDO::PARAM_INT);
        $stmtPic->execute();
        $profile_picture = $stmtPic->fetch(PDO::FETCH_ASSOC);

        if ($profile_picture && $profile_picture['filepath']) {
            $profile_picture_path = $profile_picture['filepath'];
        }
    }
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

        .profile-update-container {
            display: flex;
            gap: 30px;
            align-items: flex-start;
            max-width: 900px;
            margin: auto;
        }

        .profile-picture-section {
            width: 180px;
            text-align: center;
        }

        .profile-picture-section img {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            /* makes the image circular */
            object-fit: cover;
            border: 3px solid #ccc;
            margin-bottom: 10px;
        }

        .profile-picture-section input[type="file"] {
            width: 100%;
        }

        form#signupForm {
            flex: 1;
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
                        <a class="pc-head-link head-link-primary dropdown-toggle arrow-none me-0" data-bs-toggle="dropdown" href="#"
                            role="button" aria-haspopup="false" aria-expanded="false">
                            <img src="<?php echo htmlspecialchars($profile_picture_path); ?>" alt="user-image" class="user-avtar" />

                            <span>
                                <i class="ti ti-settings"></i>
                            </span>
                        </a>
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
                    <li class="pc-item nav-link ">
                        <a href="dashboard-member.php" class="nav-link pc-link"><span class="pc-micon"><i class="ti ti-dashboard"></i></span><span class="pc-mtext">Dashboard</span></a>
                    </li>
                    <li class="pc-item pc-caption">
                        <label>Legal Notice</label>
                        <i class="ti ti-newspaper"></i>
                    </li>
                    <li class="pc-item">
                        <a href="dashboard-member-legalnotice.php" class="pc-link"><span class="pc-micon"><i class="ti ti-file"></i></span><span class="pc-mtext">Legal Notice</span></a>
                    </li>
                    <li class="pc-item pc-caption ">
                        <label>Transaction</label>
                        <i class="ti ti-currency-dollar"></i>
                    </li>
                    <li class="pc-item ">
                        <a href="dashboard-member-payment-methods.php" class="pc-link">
                            <span class="pc-micon"><i class="ti ti-credit-card"></i></span>
                            <span class="pc-mtext">Payment Methods</span>
                        </a>
                    </li>
                    <li class="pc-item">
                        <a href="dashboard-member-transaction-history.php" class="pc-link">
                            <span class="pc-micon"><i class="ti ti-history"></i></span>
                            <span class="pc-mtext">Payment History</span>
                        </a>
                    </li>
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
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body">

                        <?php if ($user): ?>

                            <h3 class="card-title text-center mb-4">Update Your Account Information</h3>

                            <form id="signupForm" method="post" action="member-update-account.php" enctype="multipart/form-data" style="max-width: 600px; margin: 0 auto;">

                                <div class="profile-picture-section text-center mb-4">
                                    <img src="<?php echo htmlspecialchars($profile_picture_path); ?>" id="profilePreview" alt="Profile Picture" class="rounded-circle mb-2" style="max-width: 150px; height: 150px; object-fit: cover; border: 3px solid #ddd;">
                                    <div class="custom-file-upload">
                                        <input type="file" id="profilePic" accept="image/*" onchange="previewImage(event)" name="profilePic" class="form-control-file" />
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 col-12">
                                        <div class="form-group">
                                            <label for="first_name">First Name</label>
                                            <input type="text" class="form-control" id="first_name" placeholder="First Name" name="first_name" value="<?php echo htmlspecialchars($user['first_name']); ?>" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-12">
                                        <div class="form-group">
                                            <label for="middle_name">Middle Name</label>
                                            <input type="text" class="form-control" id="middle_name" placeholder="Middle Name (Optional)" name="middle_name" value="<?php echo htmlspecialchars($user['middle_name']); ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-12">
                                        <div class="form-group">
                                            <label for="last_name">Last Name</label>
                                            <input type="text" class="form-control" id="last_name" placeholder="Last Name" name="last_name" value="<?php echo htmlspecialchars($user['last_name']); ?>" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-12">
                                        <div class="form-group">
                                            <label for="contact_number">Contact Number</label>
                                            <input type="tel" class="form-control" id="contact_number" placeholder="Contact Number" name="contact_number" value="<?php echo htmlspecialchars($user['contact_number']); ?>" required>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="street_address">Street Address</label>
                                    <input type="text" class="form-control" id="street_address" placeholder="Blk, Lot, or House Number" name="street_address" value="<?php echo htmlspecialchars($user['street_address']); ?>" required>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 col-12">
                                        <div class="form-group">
                                            <label for="region">Region</label>
                                            <select id="region" class="form-control" name="region_id" required>
                                                <option value="" disabled>Select Region</option>
                                                <?php
                                                // PHP code to fetch regions
                                                try {
                                                    $stmtRegions = $con->prepare("SELECT regCode, regDesc FROM refregion ORDER BY regDesc");
                                                    $stmtRegions->execute();
                                                    while ($row = $stmtRegions->fetch(PDO::FETCH_ASSOC)) {
                                                        $selected = ($row['regCode'] == $user['region_id']) ? 'selected' : '';
                                                        echo '<option value="' . $row["regCode"] . '" ' . $selected . '>' . htmlspecialchars($row["regDesc"]) . '</option>';
                                                    }
                                                } catch (PDOException $e) {
                                                    echo '<option value="" disabled>Error fetching regions</option>';
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-12">
                                        <div class="form-group">
                                            <label for="province">Province</label>
                                            <select id="province" class="form-control" name="province_id" required>
                                                <option value="" disabled>Select Province</option>
                                                <?php
                                                // PHP code to fetch provinces (using existing logic)
                                                try {
                                                    $stmtProvinces = $con->prepare("SELECT provCode, provDesc FROM refprovince WHERE regCode = :regCode ORDER BY provDesc");
                                                    $stmtProvinces->bindParam(':regCode', $user['region_id']);
                                                    $stmtProvinces->execute();
                                                    while ($row = $stmtProvinces->fetch(PDO::FETCH_ASSOC)) {
                                                        $selected = ($row['provCode'] == $user['province_id']) ? 'selected' : '';
                                                        echo '<option value="' . $row["provCode"] . '" ' . $selected . '>' . htmlspecialchars($row["provDesc"]) . '</option>';
                                                    }
                                                } catch (PDOException $e) {
                                                    echo '<option value="" disabled>Error fetching provinces</option>';
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-12">
                                        <div class="form-group">
                                            <label for="city">City/Municipality</label>
                                            <select id="city" class="form-control" name="city_id" required>
                                                <option value="" disabled>Select City/Municipality</option>
                                                <?php
                                                // PHP code to fetch cities
                                                try {
                                                    $stmtCities = $con->prepare("SELECT citymunCode, citymunDesc FROM refcitymun WHERE provCode = :provCode ORDER BY citymunDesc");
                                                    $stmtCities->bindParam(':provCode', $user['province_id']);
                                                    $stmtCities->execute();
                                                    while ($row = $stmtCities->fetch(PDO::FETCH_ASSOC)) {
                                                        $selected = ($row['citymunCode'] == $user['city_id']) ? 'selected' : '';
                                                        echo '<option value="' . $row["citymunCode"] . '" ' . $selected . '>' . htmlspecialchars($row["citymunDesc"]) . '</option>';
                                                    }
                                                } catch (PDOException $e) {
                                                    echo '<option value="" disabled>Error fetching cities</option>';
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-12">
                                        <div class="form-group">
                                            <label for="barangay">Barangay</label>
                                            <select id="barangay" class="form-control" name="barangay_id" required>
                                                <option value="" disabled>Select Barangay</option>
                                                <?php
                                                // PHP code to fetch barangays
                                                try {
                                                    $stmtBarangays = $con->prepare("SELECT brgyCode, brgyDesc FROM refbrgy WHERE citymunCode = :citymunCode ORDER BY brgyDesc");
                                                    $stmtBarangays->bindParam(':citymunCode', $user['city_id']);
                                                    $stmtBarangays->execute();
                                                    while ($row = $stmtBarangays->fetch(PDO::FETCH_ASSOC)) {
                                                        $selected = ($row['brgyCode'] == $user['barangay_id']) ? 'selected' : '';
                                                        echo '<option value="' . $row["brgyCode"] . '" ' . $selected . '>' . htmlspecialchars($row["brgyDesc"]) . '</option>';
                                                    }
                                                } catch (PDOException $e) {
                                                    echo '<option value="" disabled>Error fetching barangays</option>';
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="text-center mt-3">
                                    <button type="button" class="btn btn-primary" style="min-width: 200px;" data-bs-toggle="modal" data-bs-target="#confirmUpdateModal">
                                        Update Account
                                    </button>
                                </div>

                            </form>
                            <div class="modal fade" id="confirmUpdateModal" tabindex="-1" aria-labelledby="confirmUpdateModalLabel" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="confirmUpdateModalLabel">Confirm Update</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            Are you sure you want to update your account information with the changes you made?
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>

                                            <button type="submit" form="signupForm" name="update_account" class="btn btn-primary">
                                                Yes, Update
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>



                        <?php else: ?>
                            <p class="error-message text-center"><?php echo htmlspecialchars($error ?: 'Error loading user information.'); ?></p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
    <!-- [ Main Content ] end -->
    <?php include "footer.php" ?>
    <!-- ✅ Success Modal -->


    <!-- Required Js -->


    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="dashboard0/dist/assets/js/plugins/popper.min.js"></script>
    <script src="dashboard0/dist/assets/js/plugins/simplebar.min.js"></script>
    <!-- <script src="dashboard0/dist/assets/js/plugins/bootstrap.min.js"></script> -->
    <script src="dashboard0/dist/assets/js/config.js"></script>
    <script src="dashboard0/dist/assets/js/pcoded.js"></script>
    <script src="dashboard0/dist/assets/js/layoutTheme.js"></script>



    <!-- [Page Specific JS] start -->
    <!-- Apex Chart -->

    <div class="modal fade" id="successModal" tabindex="-1" aria-labelledby="successModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content text-center">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title w-100" id="successModalLabel">✅ Update Successful</h5>
                </div>
                <div class="modal-body">
                    <p>Your account information has been successfully updated!</p>
                </div>
                <div class="modal-footer justify-content-center">
                    <button type="button" class="btn btn-success" data-bs-dismiss="modal">OK</button>
                </div>
            </div>
        </div>
    </div>
    <script src="dashboard0/dist/assets/js/pages/dashboard-default.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>
    <?php if (isset($_GET['updated']) && $_GET['updated'] === 'true'): ?>
        <script>
            window.addEventListener('load', function() {
                const el = document.getElementById('successModal');
                if (el && typeof bootstrap !== 'undefined') {
                    const successModal = new bootstrap.Modal(el);
                    successModal.show();
                } else {
                    console.error("Modal element or Bootstrap is missing.");
                }
            });
        </script>
    <?php endif; ?>


    <!-- [Page Specific JS] end -->

    <script>
        $(document).ready(function() {
            const regionDropdown = document.getElementById('region');
            const provinceDropdown = document.getElementById('province');
            const cityDropdown = document.getElementById('city');
            const barangayDropdown = document.getElementById('barangay');

            regionDropdown.addEventListener('change', function() {
                const selectedRegionCode = this.value;

                provinceDropdown.disabled = false;
                provinceDropdown.innerHTML = '<option value="" disabled selected>Loading Provinces...</option>';
                cityDropdown.disabled = true;
                cityDropdown.innerHTML = '<option value="" disabled selected>Select Municipality</option>';
                barangayDropdown.disabled = true;
                barangayDropdown.innerHTML = '<option value="" disabled selected>Select Barangay</option>';

                if (selectedRegionCode) {
                    fetch('get_provinces.php?regCode=' + selectedRegionCode)
                        .then(response => response.json())
                        .then(data => {
                            provinceDropdown.innerHTML = '<option value="" disabled selected>Select Province</option>';
                            if (data.length > 0) {
                                data.forEach(province => {
                                    const option = document.createElement('option');
                                    option.value = province.provCode;
                                    option.textContent = province.provDesc;
                                    provinceDropdown.appendChild(option);
                                });
                            } else {
                                provinceDropdown.innerHTML = '<option value="" disabled selected>No provinces found</option>';
                            }
                        })
                        .catch(error => {
                            console.error('Error fetching provinces:', error);
                            provinceDropdown.innerHTML = '<option value="" disabled selected>Error loading provinces</option>';
                        });
                } else {
                    provinceDropdown.disabled = true;
                    provinceDropdown.innerHTML = '<option value="" disabled selected>Select Province</option>';
                    cityDropdown.disabled = true;
                    cityDropdown.innerHTML = '<option value="" disabled selected>Select Municipality</option>';
                    barangayDropdown.disabled = true;
                    barangayDropdown.innerHTML = '<option value="" disabled selected>Select Barangay</option>';
                }
            });

            provinceDropdown.addEventListener('change', function() {
                const selectedProvinceCode = this.value;

                cityDropdown.disabled = false;
                cityDropdown.innerHTML = '<option value="" disabled selected>Loading Municipalities...</option>';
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
                } else {
                    cityDropdown.disabled = true;
                    cityDropdown.innerHTML = '<option value="" disabled selected>Select Municipality</option>';
                    barangayDropdown.disabled = true;
                    barangayDropdown.innerHTML = '<option value="" disabled selected>Select Barangay</option>';
                }
            });

            cityDropdown.addEventListener('change', function() {
                const selectedCityCode = this.value;

                barangayDropdown.disabled = false;
                barangayDropdown.innerHTML = '<option value="" disabled selected>Loading Barangays...</option>';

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
                } else {
                    barangayDropdown.disabled = true;
                    barangayDropdown.innerHTML = '<option value="" disabled selected>Select Barangay</option>';
                }
            });
        });
    </script>


    <script>
        function previewImage(event) {
            const reader = new FileReader();
            reader.onload = function() {
                const output = document.getElementById('profilePreview');
                output.src = reader.result;
            };
            reader.readAsDataURL(event.target.files[0]);
        }
    </script>

    <!-- ✅ Move this block to very end -->


</body>

</html>