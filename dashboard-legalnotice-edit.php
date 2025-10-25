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
?>
<?php
// dashboard-legalnotice-view.php

// Check if the ID was sent via POST
if (isset($_POST['id']) && is_numeric($_POST['id'])) {
    $id = (int)$_POST['id']; // Sanitize the input
    require 'assets/includes/member-profile-picture.php';
    // Include the database connection file
    require 'assets/includes/database.php'; // Adjust the path if necessary

    try {
        // SQL query to select the legal notice data based on the ID
        $sql = "SELECT * FROM legal_notices
                WHERE id = :id";

        // Prepare the SQL statement
        $stmt = $con->prepare($sql);

        // Bind the parameter
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);

        // Execute the statement
        $stmt->execute();

        // Fetch the data as an associative array
        $legalNoticeData = $stmt->fetch(PDO::FETCH_ASSOC);

        // Extract data into individual variables
        if ($legalNoticeData) {
            $id = $legalNoticeData['id'];
            $publish_date = $legalNoticeData['publish_date'];
            $first_name = $legalNoticeData['first_name'];
            $middle_name = $legalNoticeData['middle_name'];
            $last_name = $legalNoticeData['last_name'];
            $rtc = $legalNoticeData['rtc'];
            $title = $legalNoticeData['title'];
            $content = $legalNoticeData['content'];
            $contact_number = $legalNoticeData['contact_number'];
            $file_path = $legalNoticeData['file_path']; // Retrieve the file path
            // Add other fields as needed
        } else {
            // If no data found for the ID, display an error or redirect
            echo "Legal notice not found.";
            exit;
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
    // If no ID was sent, redirect to the main page or display an error
    echo "Error: No ID provided."; // Or header("Location: dashboard-legalnotice.php");
    exit;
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
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-lite.min.css" rel="stylesheet">
    <style>
        .note-editable {
            background-color: #fff;
        }

        .note-btn.dropdown-toggle:after {
            content: none;
        }

        .note-btn[aria-label="Help"] {
            display: none;
        }

        #main-container {
            display: flex;
            gap: 20px;
            align-items: flex-start;
        }

        #editor-section {
            flex: none;
            width: 600px;
        }

        #preview-container {
            width: 600px;
            height: auto;
            /* Already set to auto */
            border: 1px solid #ccc;
            padding: 10px;
            /* Add some padding for better visual */
            background-color: #f8f9fa;
            /* Light background to distinguish */
        }

        .form-group {
            margin-bottom: 10px;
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
            <a href="dashboard-admin.php" class="b-brand">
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
                                        <a href="dashboard-admin-account.php" class="dropdown-item">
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
                        <a href="dashboard-admin.php" class="nav-link pc-link"><span class="pc-micon"><i class="ti ti-dashboard"></i></span><span
                                class="pc-mtext">Dashboard</span></a>
                    </li>
                    <li class="pc-item pc-caption">
                        <label>Newspaper</label>
                        <i class="ti ti-newspaper"></i>
                    </li>
                    <li class="pc-item">
                        <a href="dashboard-headline.php" class="pc-link"><span class="pc-micon"><i class="ti ti-news"></i></span><span
                                class="pc-mtext">Head Line</span></a>
                    </li>
                    <li class="pc-item active">
                        <a href="dashboard-legalnotice.php" class="pc-link"><span class="pc-micon"><i class="ti ti-file"></i></span><span
                                class="pc-mtext">Legal Notice</span></a>
                    </li>

                    <li class="pc-item pc-caption">
                        <label>Transaction</label>
                        <i class="ti ti-currency-dollar"></i>
                    </li>
                    <li class="pc-item">
                        <a href="dashboard-admin-transaction-history.php" class="pc-link"><span class="pc-micon"><i
                                    class="ti ti-credit-card"></i></span><span class="pc-mtext">Transaction History</span></a>
                    </li>
                    <li class="pc-item ">
                        <a href="dashboard-admin-inquiries.php" class="pc-link"><span class="pc-micon"><i class="ti ti-help"></i></span><span class="pc-mtext">Inquiries</span></a>
                    </li>

                    <li class="pc-item pc-caption">
                        <label>User Management</label>
                        <i class="ti ti-users"></i>
                    </li>
                    <li class="pc-item">
                        <a href="dashboard-usermanagement.php" class="pc-link"><span class="pc-micon"><i class="ti ti-user"></i></span><span class="pc-mtext">Users Management</span></a>
                    </li>


                    <li class="pc-item pc-caption">
                        <label>Other</label>
                        <i class="ti ti-dots-vertical"></i>
                    </li>
                    <li class="pc-item"><a href="#" class="pc-link"><span class="pc-micon"><i
                                    class="ti ti-lifebuoy"></i></span><span class="pc-mtext">Help & Support</span></a></li>
                    <li class="pc-item"><a href="#" target="_blank" class="pc-link"><span
                                class="pc-micon"><i class="ti ti-settings"></i></span><span class="pc-mtext">Setting</span></a></li>

                </ul>

            </div>
        </div>
    </nav>
    <!-- [ Sidebar Menu ] end -->



    <!-- [ Main Content ] start -->
    <div class="pc-container">
        <div class="pc-content">
            <div class="card-body">
                <h1>Edit Legal Notice</h1>
                <form action="legalnotice-edit-notice.php" method="post" enctype="multipart/form-data" onsubmit="return updateSummernoteContent();">
                    <div class="row">
                        <input type="hidden" name="id" value="<?php echo $id; ?>">
                        <div class="col-md-6">
                            <div id="editor-section">
                                <textarea id="summernote" name="editordata"><?php echo htmlspecialchars($content); ?></textarea>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="noticeTitle" class="form-label">Title</label>
                                <input type="text" class="form-control" id="noticeTitle" name="noticeTitle" required value="<?php echo htmlspecialchars($title); ?>">
                            </div>
                            <div class="mb-3 row align-items-center">
                                <label for="publishDate" class="col-md-4 col-form-label">Published Date</label>
                                <div class="col-md-8">
                                    <input type="date" class="form-control" id="publishDate" name="publishDate" value="<?php echo htmlspecialchars($publish_date); ?>">
                                </div>
                            </div>
                            <div class="mb-3 row">
                                <div class="col-md-4">
                                    <label for="firstName" class="form-label">First Name</label>
                                    <input type="text" class="form-control" id="firstName" name="firstName" required value="<?php echo htmlspecialchars($first_name); ?>">
                                </div>
                                <div class="col-md-4">
                                    <label for="middleName" class="form-label">Middle Name</label>
                                    <input type="text" class="form-control" id="middleName" name="middleName" required value="<?php echo htmlspecialchars($middle_name); ?>">
                                </div>
                                <div class=" col-md-4">
                                    <label for="lastName" class="form-label">Last Name</label>
                                    <input type="text" class="form-control" id="lastName" name="lastName" required value="<?php echo htmlspecialchars($last_name); ?>">
                                </div>
                            </div>
                            <div class=" mb-3 row align-items-center">
                                <label for="contactNumber" class="col-md-4 col-form-label">Contact Number</label>
                                <div class="col-md-8">
                                    <input type="text" class="form-control" id="contactNumber" name="contactNumber" pattern="[0-9\-]+" title="Only numbers and hyphens (-) are allowed." value="<?php echo htmlspecialchars($contact_number); ?>">
                                </div>
                            </div>
                            <div class="mb-3 row align-items-center">
                                <label for="rtc" class="col-md-4 col-form-label">Location</label>
                                <div class="col-md-8">
                                    <select class="form-select" id="rtc" name="rtc">
                                        <option value="Manila City" <?php if ($rtc === 'Manila City') echo 'selected'; ?>>Manila City</option>
                                        <option value="Quezon City" <?php if ($rtc === 'Quezon City') echo 'selected'; ?>>Quezon City</option>
                                        <option value="Pasig City" <?php if ($rtc === 'Pasig City') echo 'selected'; ?>>Pasig City</option>
                                        <option value="Caloocan City" <?php if ($rtc === 'Caloocan City') echo 'selected'; ?>>Caloocan City</option>
                                        <option value="Las Piñas City" <?php if ($rtc === 'Las Piñas City') echo 'selected'; ?>>Las Piñas City</option>
                                        <option value="Makati City" <?php if ($rtc === 'Makati City') echo 'selected'; ?>>Makati City</option>
                                        <option value="Malabon City" <?php if ($rtc === 'Malabon City') echo 'selected'; ?>>Malabon City</option>
                                        <option value="Mandaluyong City" <?php if ($rtc === 'Mandaluyong City') echo 'selected'; ?>>Mandaluyong City</option>
                                        <option value="Marikina City" <?php if ($rtc === 'Marikina City') echo 'selected'; ?>>Marikina City</option>
                                        <option value="Muntinlupa City" <?php if ($rtc === 'Muntinlupa City') echo 'selected'; ?>>Muntinlupa City</option>
                                        <option value="Navotas City" <?php if ($rtc === 'Navotas City') echo 'selected'; ?>>Navotas City</option>
                                        <option value="Parañaque City" <?php if ($rtc === 'Parañaque City') echo 'selected'; ?>>Parañaque City</option>
                                        <option value="San Juan City" <?php if ($rtc === 'San Juan City') echo 'selected'; ?>>San Juan City</option>
                                        <option value="Taguig City" <?php if ($rtc === 'Taguig City') echo 'selected'; ?>>Taguig City</option>
                                        <option value="Valenzuela City" <?php if ($rtc === 'Valenzuela City') echo 'selected'; ?>>Valenzuela City</option>
                                        <option value="Pateros" <?php if ($rtc === 'Pateros') echo 'selected'; ?>>Pateros</option>
                                    </select>
                                </div>
                            </div>
                            <div class="mb-3 row align-items-center">
                                <label for="uploadFile" class="col-md-4 col-form-label">Upload File <?php echo ($id ? '(Optional)' : ''); ?></label>
                                <div class="col-md-8">
                                    <input type="file" class="form-control" id="uploadFile" name="uploadFile">
                                </div>
                            </div>
                            <div class="mb-3" id="imagePreviewContainer" style="display:none;">
                                <label class="form-label">Image Preview:</label>
                                <div style="position: relative; display: inline-block;">
                                    <img id="imagePreview" src="#" alt="Image Preview" style="max-width: 100%; height: auto; display: block;">
                                    <button type="button" id="clearImageButton" style="position: absolute; top: 5px; right: 5px; background-color: rgba(255, 0, 0, 0.7); color: white; border: none; border-radius: 50%; width: 24px; height: 24px; line-height: 0; padding: 0; font-size: 16px; cursor: pointer; display: none;">
                                        &times;
                                    </button>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary" id="showConfirmSaveModal">Save</button>
                            <a href="dashboard-legalnotice.php" class="btn btn-secondary">Cancel</a>
                        </div>
                    </div>
                </form>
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
            $('.header-user-profile .dropdown-toggle').on('click', function(e) {
                e.stopPropagation();
                $(this).dropdown('toggle');
            });
            $('#summernote').summernote({
                placeholder: 'Type here...',
                height: 300,
                toolbar: [
                    ['font', ['bold', 'italic', 'underline']],
                    ['fontsize', ['fontsize']],
                    ['para', ['paragraph']],
                    ['height', ['height']],
                    ['view', ['codeview']]
                ],
                callbacks: {
                    onChange: function(contents, $editable) {
                        $('#preview-content').html(contents);
                        applySummernoteStylesToPreview();
                    },
                    onInit: function() {
                        $('#preview-content').html($('#summernote').summernote('code'));
                        applySummernoteStylesToPreview();
                    },
                    onBlur: function() {
                        applySummernoteStylesToPreview();
                    },
                    onKeyup: function(e) {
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
                        if (styles.hasOwnProperty(property) && property !== 'height') {
                            newStyles += `${property}: ${styles[property]}; `;
                        }
                    }
                    $previewContent.attr('style', newStyles);
                    $previewContent.css('font-family', $summernoteEditable.css('font-family'));
                    $previewContent.css('font-size', $summernoteEditable.css('font-size'));
                    $previewContent.css('color', $summernoteEditable.css('color'));
                    $previewContent.css('line-height', $summernoteEditable.css('line-height'));
                }
            }



            // Image preview functionality
            const uploadFile = document.getElementById('uploadFile');
            const imagePreview = document.getElementById('imagePreview');
            const imagePreviewContainer = document.getElementById('imagePreviewContainer');
            const clearImageButton = document.getElementById('clearImageButton');

            if (uploadFile && imagePreview && imagePreviewContainer && clearImageButton) {
                // Show/hide preview and clear button based on file selection
                function updateImagePreviewVisibility(file) {
                    if (file) {
                        imagePreviewContainer.style.display = 'block';
                        clearImageButton.style.display = 'block';
                    } else {
                        imagePreviewContainer.style.display = 'none';
                        clearImageButton.style.display = 'none';
                    }
                }

                // Initial state: hide preview and clear button
                updateImagePreviewVisibility(null);

                uploadFile.addEventListener('change', function() {
                    const file = this.files && this.files.length > 0 ? this.files[0] : null;

                    if (file) {
                        const reader = new FileReader();

                        reader.onload = function(e) {
                            imagePreview.src = e.target.result;
                            updateImagePreviewVisibility(file); // Show preview and button
                        }

                        reader.readAsDataURL(file);
                    } else {
                        imagePreview.src = '#';
                        updateImagePreviewVisibility(null); // Hide preview and button
                    }
                });

                clearImageButton.addEventListener('click', function() {
                    uploadFile.value = ''; // Clear the file input
                    imagePreview.src = '#'; // Clear the preview image
                    updateImagePreviewVisibility(null); // Hide preview and button
                });
                //check if there is already an image on load
                if ("<?php echo htmlspecialchars($file_path); ?>" !== "") {
                    imagePreview.src = "<?php echo htmlspecialchars($file_path); ?>";
                    imagePreviewContainer.style.display = 'block';
                    clearImageButton.style.display = 'block';
                }
            }
        });

        function updateSummernoteContent() {
            // Get the content from Summernote
            var summernoteContent = $('#summernote').summernote('code');
            // Update the textarea
            document.querySelector('#summernote').value = summernoteContent;
            return true; // Allow form submission
        }
    </script>
</body>

</html>