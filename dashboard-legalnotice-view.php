<?php
session_start();
require_once "assets/includes/update_last_activity.php";
// Check if the user is logged in (if the 'user_id' session variable is NOT set)
if (!isset($_SESSION['user_id'])) {
    // If not logged in, redirect them to the login page
    header("Location: login.php");
    exit();
}

// If the user is logged in, you can retrieve their ID for use on this page
$userId = $_SESSION['user_id'];

// You can also access the user's role if you stored it in the session
if (isset($_SESSION['user_role']) && $_SESSION['user_role'] !== 'admin') {
    // If the logged-in user is not a member, you might want to redirect them elsewhere
    // For example, to an admin dashboard or an access denied page
    header("Location: login.php"); // Replace with your desired page
    exit();
}

// Now the rest of your dashboard-member.php content can go here,
// and you can use the $userId variable.
?>

<?php
// view.php

// Include the database connection file
require 'assets/includes/database.php'; // Adjust the path if necessary

// Check if the form was submitted using the POST method
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Check if the 'id' parameter exists in the POST data
    if (isset($_POST['id']) && is_numeric($_POST['id'])) {
        // Sanitize the ID to prevent SQL injection
        $id = (int)$_POST['id'];

        try {
            // SQL query to select the legal notice data based on the ID
            $sql = "SELECT * FROM legal_notices WHERE id = :id";

            // Prepare the SQL statement
            $stmt = $con->prepare($sql);

            // Bind the parameter
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);

            // Execute the statement
            $stmt->execute();

            // Fetch the data as an associative array
            $legalNoticeData = $stmt->fetch(PDO::FETCH_ASSOC);

            // Check if the legal notice exists
            if ($legalNoticeData) {
                // Function to convert a string to proper case
                function properCase($text)
                {
                    return ucwords(strtolower(trim($text)));
                }

                // Combine and format the full name
                $firstName = isset($legalNoticeData['first_name']) ? $legalNoticeData['first_name'] : '';
                $middleName = isset($legalNoticeData['middle_name']) ? $legalNoticeData['middle_name'] : '';
                $lastName = isset($legalNoticeData['last_name']) ? $legalNoticeData['last_name'] : '';

                $fullNameParts = array_filter([$firstName, $middleName, $lastName]);
                $formattedFullNameParts = array_map('properCase', $fullNameParts);
                $fullName = implode(' ', $formattedFullNameParts);

                // Format the legal notice type to proper case
                $legalNoticeTypeProper = properCase($legalNoticeData['legal_notice_type']);

                // Display the legal notice data
?>

                <!DOCTYPE html>
                <html lang="en">

                <head>
                    <title> PHILPPINE EXPOSÉ</title>
                    <meta charset="utf-8" />
                    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui" />
                    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
                    <meta name="description"
                        content="Berry is made using Bootstrap 5 design framework. Download the free admin template & use it for your project." />
                    <meta name="keywords"
                        content="Berry, Dashboard UI Kit, Bootstrap 5, Admin Template, Admin Dashboard, CRM, CMS, Bootstrap Admin Template" />
                    <meta name="author" content="CodedThemes" />
                    <link rel="icon" href="dashboard0/dist/assets/images/icon1.jpg" type="image/x-icon" />
                    <link rel="stylesheet"
                        href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap"
                        id="main-font-link" />
                    <link rel="stylesheet" href="dashboard0/dist/assets/fonts/tabler-icons.min.css" />
                    <link rel="stylesheet" href="dashboard0/dist/assets/fonts/material.css" />
                    <link rel="stylesheet" href="dashboard0/dist/assets/css/style.css" id="main-style-link" />
                    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
                    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-lite.min.css"
                        rel="stylesheet">
                    <style>
                        .legal-notice-image {
                            max-width: 100%;
                            height: auto;
                            border-radius: 8px;
                            margin-bottom: 20px;
                            display: block;
                            /* Add this */
                            margin-left: auto;
                            /* Add this */
                            margin-right: auto;
                            /* Add this */
                        }

                        body {
                            font-family: 'Inter', sans-serif;
                        }

                        .container {
                            max-width: 800px;
                            margin: auto;
                            padding: 20px;
                            background-color: #f8f9fa;
                            border-radius: 10px;
                            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
                        }

                        h1 {
                            color: #0c4da2;
                            text-align: center;
                            margin-bottom: 20px;
                            font-weight: 600;
                        }

                        .form-label {
                            font-weight: 500;
                            color: #343a40;
                            margin-bottom: 5px;
                        }

                        .form-control,
                        .form-select {
                            border: 2px solid #e9ecef;
                            border-radius: 8px;
                            padding: 10px;
                            transition: border-color 0.2s ease;
                        }

                        .form-control:focus,
                        .form-select:focus {
                            border-color: #4299e1;
                            box-shadow: 0 0 0 3px rgba(66, 153, 225, 0.15);
                            outline: none;
                        }

                        .mt-4 {
                            margin-top: 25px;
                        }

                        .btn-secondary {
                            background-color: #e2e3e4;
                            border-color: #e2e3e4;
                            color: #343a40;
                            padding: 10px 20px;
                            border-radius: 8px;
                            transition: all 0.2s ease;
                            font-weight: 500;
                        }

                        .btn-secondary:hover {
                            background-color: #d3d4d5;
                            border-color: #d3d4d5;
                            color: #343a40;
                        }

                        #editor-section {
                            background-color: white;
                            padding: 20px;
                            border-radius: 10px;
                            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
                            margin-bottom: 20px;
                        }

                        #preview-content {
                            padding: 15px;
                            border: 1px solid #ddd;
                            border-radius: 8px;
                            background-color: #f5f5f5;
                            margin-top: 10px;
                            line-height: 1.7;
                            color: #555;
                        }

                        .legal-notice-image {
                            max-width: 100%;
                            height: auto;
                            border-radius: 8px;
                            margin-bottom: 20px;
                        }
                    </style>
                </head>

                <body>
                    <div class="loader-bg">
                        <div class="loader-track">
                            <div class="loader-fill"></div>
                        </div>
                    </div>
                    <header class="pc-header">
                        <div class="m-header">
                            <a href="dashboard-admin.php" class="b-brand">
                                <img src="dashboard0/dist/assets/images/p2.jpg" alt="" class="logo logo-lg" />
                            </a>
                            <div class="pc-h-item">
                                <a href="#" class="pc-head-link head-link-secondary m-0" id="sidebar-hide">
                                    <i class="ti ti-menu-2"></i>
                                </a>
                            </div>
                        </div>
                        <div class="header-wrapper">
                            <div class="me-auto pc-mob-drp">
                                <ul class="list-unstyled">
                                    <li class="pc-h-item header-mobile-collapse">
                                        <a href="#" class="pc-head-link head-link-secondary ms-0" id="mobile-collapse">
                                            <i class="ti ti-menu-2"></i>
                                        </a>
                                    </li>
                                    <li class="dropdown pc-h-item d-inline-flex d-md-none">
                                        <a class="pc-head-link head-link-secondary dropdown-toggle arrow-none m-0"
                                            data-bs-toggle="dropdown" href="#" role="button" aria-haspopup="false"
                                            aria-expanded="false">
                                            <i class="ti ti-search"></i>
                                        </a>
                                        <div class="dropdown-menu pc-h-dropdown drp-search">
                                            <form class="px-3">
                                                <div class="form-group mb-0 d-flex align-items-center">
                                                    <i class="ti ti-search"></i>
                                                    <input type="search" class="form-control border-0 shadow-none"
                                                        placeholder="Search here..." />
                                                </div>
                                            </form>
                                        </div>
                                    </li>

                                </ul>
                            </div>
                            <div class="ms-auto">
                                <ul class="list-unstyled">





                                    <li class="dropdown pc-h-item header-user-profile">
                                        <a class="pc-head-link head-link-primary dropdown-toggle arrow-none me-0"
                                            data-bs-toggle="dropdown" href="#" role="button" aria-haspopup="false"
                                            aria-expanded="false">
                                            <?php include "assets/includes/member-profile-picture.php" ?>
                                            <img src="<?php echo htmlspecialchars($profile_picture_path); ?>"
                                                alt="user-image" class="user-avtar" />
                                            <span>
                                                <i class="ti ti-settings"></i>
                                            </span>
                                        </a>
                                        <div
                                            class="dropdown-menu dropdown-user-profile dropdown-menu-end pc-h-dropdown">
                                            <div class="dropdown-header">


                                                <hr />
                                                <div class="profile-notification-scroll position-relative"
                                                    style="max-height: calc(100vh - 280px)">
                                                    <div class="upgradeplan-block bg-light-warning rounded">

                                                        <hr />
                                                        <a href="dashboard-admin-account.php" class="dropdown-item">
                                                            <i class="ti ti-settings"></i>
                                                            <span>Account Settings</span>
                                                        </a>

                                                        <form id="logoutForm" action="logout_process.php" method="post"
                                                            onsubmit="handleLogout(event)">
                                                            <button type="submit" class="dropdown-item">
                                                                <i class="ti ti-logout"></i>
                                                                <span>Logout</span>
                                                            </button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </header>
                    <nav class="pc-sidebar">
                        <div class="navbar-wrapper">
                            <div class="m-header">
                                <a href="index.html" class="b-brand">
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
                                        <a href="dashboard-admin.php" class="nav-link pc-link"><span class="pc-micon"><i
                                                    class="ti ti-dashboard"></i></span><span
                                                class="pc-mtext">Dashboard</span></a>
                                    </li>
                                    <li class="pc-item pc-caption">
                                        <label>Newspaper</label>
                                        <i class="ti ti-newspaper"></i>
                                    </li>
                                    <li class="pc-item">
                                        <a href="dashboard-headline.php" class="pc-link"><span class="pc-micon"><i
                                                    class="ti ti-news"></i></span><span class="pc-mtext">Head
                                                Line</span></a>
                                    </li>
                                    <li class="pc-item active">
                                        <a href="dashboard-legalnotice.php" class="pc-link"><span class="pc-micon"><i
                                                    class="ti ti-file"></i></span><span class="pc-mtext">Legal
                                                Notice</span></a>
                                    </li>

                                    <li class="pc-item pc-caption">
                                        <label>Transaction</label>
                                        <i class="ti ti-currency-dollar"></i>
                                    </li>
                                    <li class="pc-item">
                                        <a href="dashboard-admin-transaction-history.php" class="pc-link"><span class="pc-micon"><i
                                                    class="ti ti-credit-card"></i></span><span
                                                class="pc-mtext">Transaction History</span></a>
                                    </li>
                                    <li class="pc-item ">
                                        <a href="dashboard-admin-inquiries.php" class="pc-link"><span class="pc-micon"><i
                                                    class="ti ti-help"></i></span><span
                                                class="pc-mtext">Inquiries</span></a>
                                    </li>

                                    <li class="pc-item pc-caption">
                                        <label>User Management</label>
                                        <i class="ti ti-users"></i>
                                    </li>
                                    <li class="pc-item">
                                        <a href="dashboard-usermanagement.php" class="pc-link"><span class="pc-micon"><i
                                                    class="ti ti-user"></i></span><span class="pc-mtext">Users
                                                Management</span></a>
                                    </li>


                                    <li class="pc-item pc-caption">
                                        <label>Other</label>
                                        <i class="ti ti-dots-vertical"></i>
                                    </li>
                                    <li class="pc-item"><a href="#" class="pc-link"><span class="pc-micon"><i
                                                    class="ti ti-lifebuoy"></i></span><span class="pc-mtext">Help &
                                                Support</span></a></li>
                                    <li class="pc-item"><a href="#" target="_blank" class="pc-link"><span
                                                class="pc-micon"><i class="ti ti-settings"></i></span><span
                                                class="pc-mtext">Setting</span></a></li>

                                </ul>

                            </div>
                        </div>
                    </nav>

                    <div class="pc-container">
                        <div class="pc-content">
                            <div class="container mt-5">
                                <h1><?php echo htmlspecialchars($legalNoticeData['title']); ?></h1>
                                <?php if (!empty($legalNoticeData['file_path'])): ?>
                                    <img src="<?php echo htmlspecialchars($legalNoticeData['file_path']); ?>"
                                        alt="Legal Notice Image" class="legal-notice-image">
                                <?php endif; ?>


                                <div id="editor-section">
                                    <h2 class="form-label">Content</h2>
                                    <div id="preview-content">
                                        <?php echo $legalNoticeData['content']; ?>
                                    </div>
                                </div>

                                <div class="mt-4">
                                    <label for="publishDate" class="form-label">Published Date</label>
                                    <input type="text" class="form-control"
                                        value="<?php echo htmlspecialchars($legalNoticeData['publish_date']); ?>"
                                        id="publishDate" readonly>
                                </div>

                                <div class="mt-4">
                                    <label for="fullName" class="form-label">Full Name</label>
                                    <input type="text" class="form-control"
                                        value="<?php echo htmlspecialchars($fullName); ?>" id="fullName" readonly>
                                </div>

                                <div class="mt-4">
                                    <label for="contactNumber" class="form-label">Contact Number</label>
                                    <input type="text" class="form-control"
                                        value="<?php echo htmlspecialchars($legalNoticeData['contact_number']); ?>"
                                        id="contactNumber" readonly>
                                </div>

                                <div class="mt-4">
                                    <label for="rtc" class="form-label">Location</label>
                                    <input type="text" class="form-control"
                                        value="<?php echo htmlspecialchars($legalNoticeData['rtc']); ?>" id="rtc"
                                        readonly>
                                </div>


                                <div class="mt-4">
                                    <a href="dashboard-legalnotice.php" class="btn btn-secondary">Back to Legal
                                        Notices</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php include "footer.php" ?>
                    <script src="dashboard0/dist/assets/js/plugins/popper.min.js"></script>
                    <script src="dashboard0/dist/assets/js/plugins/simplebar.min.js"></script>
                    <script src="dashboard0/dist/assets/js/plugins/bootstrap.min.js"></script>
                    <script src="dashboard0/dist/assets/js/config.js"></script>
                    <script src="dashboard0/dist/assets/js/pcoded.js"></script>
                    <script src="dashboard0/dist/assets/js/layoutTheme.js"></script>


                    <script src="dashboard0/dist/assets/js/plugins/apexcharts.min.js"></script>
                    <script src="dashboard0/dist/assets/js/pages/dashboard-default.js"></script>
                    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
                    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
                    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-lite.min.js"></script>
                    <script>
                        $(document).ready(function() {
                            $('#summernote').summernote({
                                placeholder: 'Type here...',
                                height: 300,
                                toolbar: [
                                    ['font', ['bold', 'italic', 'underline']],

                                    ['fontsize', ['fontsize']],

                                    ['para', ['paragraph']],
                                    ['height', ['height']],


                                ],
                                callbacks: {
                                    onChange: function(contents, $editable) {
                                        $('#preview-content').html(contents);
                                    },
                                    onInit: function() {
                                        $('#preview-content').html($('#summernote').summernote('code'));
                                        applySummernoteStylesToPreview();
                                    },
                                    onBlur: function() {
                                        applySummernoteStylesToPreview();
                                    }
                                }
                            });

                            function applySummernoteStylesToPreview() {
                                var $summernoteEditable = $('.note-editor .note-editable');
                                var $previewContent = $('#preview-content');

                                if ($summernoteEditable.length && $previewContent.length) {
                                    var styles = $summernoteEditable.prop('style');
                                    var newStyles = '';
                                    for (const property in styles) {
                                        if (styles.hasOwnProperty(property) && property !== 'height') { // Exclude height
                                            newStyles += `${property}: ${styles[property]}; `;
                                        }
                                    }
                                    $previewContent.attr('style', newStyles);
                                }
                            }

                            $('form').on('submit', function() {
                                var styledContent = $('#preview-content').prop('outerHTML');
                                $('#summernote').val(styledContent);
                            });
                        });
                    </script>
                    </script>

                </body>

                </html>
<?php
            } else {
                echo "Error: Legal notice not found.";
                header("Location: dashboard-legalnotice.php");
                exit();
            }
        } catch (PDOException $e) {
            // Handle database errors
            die("Database error: " . $e->getMessage());
        } finally {
            // Close the database connection
            $stmt = null;
            $con = null;
        }
    } else {
        // If the 'id' parameter is missing or invalid, display an error message
        echo "Error: Invalid request. Missing or invalid ID.";
        header("Location: dashboard-legalnotice.php");
        exit();
    }
} else {
    // If the request method is not POST, display an error message
    echo "Error: Invalid request method.";
    header("Location: dashboard-legalnotice.php");
    exit();
}
?>