<?php
// dashboard-admin-inquiries.php (for displaying inquiries to admin)
session_start();

// Check if the user is logged in and is an admin
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$userId = $_SESSION['user_id'];

// Include database connection and helpers
require 'assets/includes/database.php';
require_once "assets/includes/update_last_activity.php";
// Now the rest of your dashboard-member.php content can go here,
// and you can use the $userId variable.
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
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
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
            width: 300px;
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
                        <?php include "assets/includes/name_profilepic.php" ?>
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
                <a href="dashboard-admin.php" class="b-brand">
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
                        <a href="dashboard-admin-news.php" class="pc-link"><span class="pc-micon"><i class="ti ti-news"></i></span><span
                                class="pc-mtext">News</span></a>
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




                </ul>

            </div>
        </div>
    </nav>
    <!-- [ Sidebar Menu ] end -->



    <!-- [ Main Content ] start -->
    <?php
    // Include the database connection file
    require 'assets/includes/database.php';

    // Define the number of records per page
    $recordsPerPage = 5;

    // Get the current page number
    $page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;

    // Calculate the starting record for the current page
    $start = ($page - 1) * $recordsPerPage;

    $whereClause = "";
    $searchTerm = "";

    // Check if a search term is submitted
    if (isset($_GET['search_term']) && !empty($_GET['search_term'])) {
        $searchTerm = $_GET['search_term'];
        $whereClause = "WHERE `publish_date` LIKE :searchTerm
                               OR `title` LIKE :searchTerm
                               OR `first_name` LIKE :searchTerm
                               OR `middle_name` LIKE :searchTerm
                               OR `last_name` LIKE :searchTerm
                               OR `contact_number` LIKE :searchTerm
                               OR `rtc` LIKE :searchTerm"; // Removed legal_notice_type from search
    }

    try {
        // SQL query to select data from the legal_notices table with LIMIT and optional WHERE clause
        $sql = "SELECT id, publish_date, title, first_name, middle_name, last_name, contact_number, rtc
                    FROM legal_notices
                    $whereClause
                    ORDER BY publish_date DESC
                    LIMIT :start, :recordsPerPage";

        // Prepare the SQL statement
        $stmt = $con->prepare($sql);

        // Bind parameters for pagination
        $stmt->bindParam(':start', $start, PDO::PARAM_INT);
        $stmt->bindParam(':recordsPerPage', $recordsPerPage, PDO::PARAM_INT);

        // Bind the search term if it exists
        if (!empty($searchTerm)) {
            $stmt->bindValue(':searchTerm', '%' . $searchTerm . '%', PDO::PARAM_STR);
        }

        // Execute the statement
        $stmt->execute();

        // Fetch all rows as an associative array
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        // Handle database errors
        die("Database error: " . $e->getMessage());
    }

    // Pagination logic needs to be adjusted to count only the filtered results if a search is performed
    try {
        $countSql = "SELECT COUNT(*) FROM legal_notices $whereClause";
        $countStmt = $con->prepare($countSql);
        if (!empty($searchTerm)) {
            $countStmt->bindValue(':searchTerm', '%' . $searchTerm . '%', PDO::PARAM_STR);
        }
        $countStmt->execute();
        $totalRecords = $countStmt->fetchColumn();
        $totalPages = ceil($totalRecords / $recordsPerPage);
    } catch (PDOException $e) {
        die("Error counting records: " . $e->getMessage());
    } finally {
        // Close the database connection
        $stmt = null;
        $con = null;
    }
    ?>
    <?php
    // Assuming $results is fetched from the database
    ?>
    <div class="pc-container">
        <div class="pc-content">
            <div class="container mt-4">
                <ul class="nav nav-tabs" id="legalNoticeTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="record-tab" data-bs-toggle="tab" data-bs-target="#record" type="button" role="tab" aria-controls="record" aria-selected="true">Legal Notices Record</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="add-tab" data-bs-toggle="tab" data-bs-target="#add" type="button" role="tab" aria-controls="add" aria-selected="false">Add Legal Notice</button>
                    </li>
                </ul>
                <div class="tab-content" id="legalNoticeTabContent">
                    <div class="tab-pane fade show active" id="record" role="tabpanel" aria-labelledby="record-tab">
                        <div class="search-container mt-4">
                            <h1>Legal Notices Record</h1>
                            <form method="GET" action="">
                                <div style="display: flex; align-items: center;">
                                    <input type="text" id="search" class="form-control" placeholder="Search..." style="width: 250px;" name="search_term" value="<?php echo isset($_GET['search_term']) ? htmlspecialchars($_GET['search_term']) : ''; ?>">
                                    <button type="submit" id="search-button" class="btn btn-danger search-button ms-2">Search</button>
                                </div>
                            </form>
                        </div>
                        <div class="card mt-3">
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-hover">
                                        <thead>
                                            <tr>
                                                <th>Publish Date</th>
                                                <th>Title</th>
                                                <th>Full Name</th>
                                                <th>Contact Number</th>
                                                <th>RTC</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            if ($results) {
                                                foreach ($results as $row) {
                                                    $fullName = ucwords(strtolower($row['first_name'] . ' ' . $row['middle_name'] . ' ' . $row['last_name']));
                                                    echo "<tr>";
                                                    echo "<td>" . $row['publish_date'] . "</td>";
                                                    echo "<td>" . htmlspecialchars($row['title']) . "</td>"; // Display the title
                                                    echo "<td>" . $fullName . "</td>";
                                                    echo "<td>" . htmlspecialchars($row['contact_number']) . "</td>"; // Display contact number
                                                    echo "<td>" . $row['rtc'] . "</td>";
                                                    echo "<td>
                                <div class='d-flex gap-2'>
            <form action='dashboard-legalnotice-view.php' method='post'>
                <input type='hidden' name='id' value='" . $row['id'] . "'>
                <button type='submit' class='btn btn-sm btn-primary' title='View'><i class='bi bi-eye'></i></button>
            </form>
            <form action='dashboard-legalnotice-edit.php' method='post'>
                <input type='hidden' name='id' value='" . $row['id'] . "'>
                <button type='submit' class='btn btn-sm btn-secondary' title='Edit'><i class='bi bi-pencil-square'></i></button>
            </form>
            <button type='button' class='btn btn-sm btn-danger delete-button' data-id='" . $row['id'] . "' title='Delete'><i class='bi bi-trash'></i></button>
        </div>
    </td>";
                                                    echo "</tr>";
                                                }
                                            } else {
                                                echo "<tr><td colspan='6' class='text-center'>No legal notices found.</td></tr>";
                                            }
                                            ?>
                                        </tbody>
                                    </table>
                                    <nav aria-label="Page navigation">
                                        <ul class="pagination justify-content-center">
                                            <?php
                                            $search_param = !empty($searchTerm) ? '&search_term=' . urlencode($searchTerm) : '';

                                            // Previous button
                                            if ($page > 1) {
                                                echo '<li class="page-item"><a class="page-link" href="?page=' . ($page - 1) . $search_param . '">Previous</a></li>';
                                            }

                                            // Page number links
                                            for ($i = 1; $i <= $totalPages; $i++) {
                                                echo '<li class="page-item ' . ($i == $page ? 'active' : '') . '"><a class="page-link" href="?page=' . $i . $search_param . '">' . $i . '</a></li>';
                                            }

                                            // Next button
                                            if ($page < $totalPages) {
                                                echo '<li class="page-item"><a class="page-link" href="?page=' . ($page + 1) . $search_param . '">Next</a></li>';
                                            }
                                            ?>
                                        </ul>
                                    </nav>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="add" role="tabpanel" aria-labelledby="add-tab">
                        <div class="card mt-4">
                            <div class="card-body">
                                <h1>Add Legal Notice</h1>
                                <form action="save_notice.php" method="post" enctype="multipart/form-data">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div id="editor-section">
                                                <textarea id="summernote" name="editordata"></textarea>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="noticeTitle" class="form-label">Title</label>
                                                <input type="text" class="form-control" id="noticeTitle" name="noticeTitle" required>
                                            </div>
                                            <div class="mb-3 row align-items-center">
                                                <label for="publishDate" class="col-md-4 col-form-label">Published Date</label>
                                                <div class="col-md-8">
                                                    <input type="date" class="form-control" id="publishDate" name="publishDate">
                                                </div>
                                            </div>
                                            <div class="mb-3 row">
                                                <div class="col-md-4">
                                                    <label for="firstName" class="form-label">First Name</label>
                                                    <input type="text" class="form-control" id="firstName" name="firstName" required>
                                                </div>
                                                <div class="col-md-4">
                                                    <label for="middleName" class="form-label">Middle Name</label>
                                                    <input type="text" class="form-control" id="middleName" name="middleName">
                                                </div>
                                                <div class="col-md-4">
                                                    <label for="lastName" class="form-label">Last Name</label>
                                                    <input type="text" class="form-control" id="lastName" name="lastName" required>
                                                </div>
                                            </div>
                                            <div class="mb-3 row align-items-center">
                                                <label for="contactNumber" class="col-md-4 col-form-label">Contact Number</label>
                                                <div class="col-md-8">
                                                    <input type="text" class="form-control" id="contactNumber" name="contactNumber" pattern="[0-9\-]+" title="Only numbers and hyphens (-) are allowed.">
                                                </div>
                                            </div>
                                            <div class="mb-3 row align-items-center">
                                                <label for="rtc" class="col-md-4 col-form-label">Location</label>
                                                <div class="col-md-8">
                                                    <select class="form-select" id="rtc" name="rtc">
                                                        <option value="Manila City">Manila City</option>
                                                        <option value="Quezon City">Quezon City</option>
                                                        <option value="Pasig City">Pasig City</option>
                                                        <option value="Caloocan City">Caloocan City</option>
                                                        <option value="Las Piñas City">Las Piñas City</option>
                                                        <option value="Makati City">Makati City</option>
                                                        <option value="Malabon City">Malabon City</option>
                                                        <option value="Mandaluyong City">Mandaluyong City</option>
                                                        <option value="Marikina City">Marikina City</option>
                                                        <option value="Muntinlupa City">Muntinlupa City</option>
                                                        <option value="Navotas City">Navotas City</option>
                                                        <option value="Parañaque City">Parañaque City</option>
                                                        <option value="San Juan City">San Juan City</option>
                                                        <option value="Taguig City">Taguig City</option>
                                                        <option value="Valenzuela City">Valenzuela City</option>
                                                        <option value="Pateros">Pateros</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="mb-3 row align-items-center">
                                                <label for="uploadFile" class="col-md-4 col-form-label">Upload File</label>
                                                <div class="col-md-8">
                                                    <input type="file" class="form-control" id="uploadFile" name="uploadFile">
                                                </div>
                                            </div>
                                            <button type="submit" class="btn btn-primary" id="showConfirmSaveModal">Save</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php include "footer.php" ?>
    <div class="modal fade" id="confirmSaveModal" tabindex="-1" aria-labelledby="confirmSaveModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-warning text-dark">
                    <h5 class="modal-title" id="confirmSaveModalLabel">Confirm Save</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    Are you sure you want to save this legal notice?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" id="confirmSaveButton">Save</button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="successModal" tabindex="-1" aria-labelledby="successModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title" id="successModalLabel">Success!</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    Legal notice saved successfully!
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="errorModal" tabindex="-1" aria-labelledby="errorModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title" id="errorModalLabel">Error!</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    Error saving legal notice!
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-labelledby="confirmDeleteModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-warning text-dark">
                    <h5 class="modal-title" id="confirmDeleteModalLabel">Confirm Delete</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="confirmDeleteModalBody">
                    Are you sure you want to delete this legal notice?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" id="cancelDeleteButton" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-danger" id="confirmDeleteButton">Delete</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="deleteSuccessModal" tabindex="-1" aria-labelledby="deleteSuccessModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title" id="deleteSuccessModalLabel">Success!</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="deleteSuccessModalBody">
                    Legal notice deleted successfully!
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    </footer>
    <script src="dashboard0/dist/assets/js/plugins/popper.min.js"></script>
    <script src="dashboard0/dist/assets/js/plugins/simplebar.min.js"></script>
    <script src="dashboard0/dist/assets/js/plugins/bootstrap.min.js"></script>
    <script src="dashboard0/dist/assets/js/config.js"></script>
    <script src="dashboard0/dist/assets/js/pcoded.js"></script>



    <script src="dashboard0/dist/assets/js/pages/dashboard-default.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-lite.min.js"></script>
    <script>
        $(document).ready(function() {
            // Initialize Summernote
            $('#summernote').summernote({
                placeholder: 'Type here...',
                width: 550,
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
                        applySummernoteStylesToPreview();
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

            // Prevent dropdown propagation
            $('.header-user-profile .dropdown-toggle').on('click', function(e) {
                e.stopPropagation();
                $(this).dropdown('toggle');
            });

            // Apply styles to the preview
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
                }
            }

            // Form submission handler to include styled content
            $('form[action="save_notice.php"]').on('submit', function(event) {
                event.preventDefault(); // Prevent the default form submission
                $('#confirmSaveModal').modal('show'); // Show the confirmation modal
            });

            // Handle the actual form submission when the "Save" button in the modal is clicked
            $('#confirmSaveButton').on('click', function() {
                $('form[action="save_notice.php"]')[0].submit(); // Submit the form
            });

            // Restrict contact number input
            const contactNumberInput = document.getElementById('contactNumber');
            if (contactNumberInput) {
                contactNumberInput.addEventListener('input', function() {
                    this.value = this.value.replace(/[^0-9-]/g, '');
                });
            }

            // Success/Error message alert after page load (Bootstrap Modal)
            const urlParams = new URLSearchParams(window.location.search);
            const success = urlParams.get('success');
            const error = urlParams.get('error');
            const message = urlParams.get('message'); // Get the message

            const successModal = new bootstrap.Modal(document.getElementById('successModal'));
            const errorModal = new bootstrap.Modal(document.getElementById('errorModal'));
            const confirmDeleteModal = new bootstrap.Modal(document.getElementById('confirmDeleteModal')); // Get the delete confirmation modal.
            const deleteSuccessModal = new bootstrap.Modal(document.getElementById('deleteSuccessModal'));

            if (success === 'true') {
                if (message.includes("deleted")) {
                    $('#deleteSuccessModalBody').text(message);
                    deleteSuccessModal.show();
                } else {
                    $('#successModalBody').text(message); // Set the message in the modal
                    successModal.show();
                }
                window.history.replaceState({}, document.title, window.location.pathname); //remove the param
            } else if (error === 'true') {
                $('#errorModalBody').text(message); // Set the message in the modal
                errorModal.show();
                window.history.replaceState({}, document.title, window.location.pathname); //remove the param
            }

            // --- Delete Confirmation ---
            let idToDelete = null; // Store the ID of the item to delete

            // Handle the click event of the delete button
            $(document).on('click', '.delete-button', function() { //use event delegation
                idToDelete = $(this).data('id'); // Get the ID from the data attribute
                $('#confirmDeleteModalBody').text("Are you sure you want to delete this legal notice?"); //set the message
                confirmDeleteModal.show(); // Show the confirmation modal
            });

            // Handle the actual deletion when the user confirms
            $('#confirmDeleteButton').on('click', function() {
                if (idToDelete) {
                    // Create a form and submit it to your delete script
                    const form = $('<form action="legalnotice-delete-process.php" method="post">' +
                        '<input type="hidden" name="id" value="' + idToDelete + '">' +
                        '</form>');
                    $('body').append(form); // Append the form to the body
                    form.submit(); // Submit the form
                    idToDelete = null; // Reset the ID
                }
                confirmDeleteModal.hide(); // Hide the modal
            });

            // Handle the cancel button in the modal
            $('#cancelDeleteButton').on('click', function() {
                idToDelete = null; // Reset the ID
                confirmDeleteModal.hide(); // Hide the modal
            });
        }); // End of $(document).ready()
    </script>
</body>

</html>