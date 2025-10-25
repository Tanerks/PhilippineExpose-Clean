<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$userId = $_SESSION['user_id'];

if (isset($_SESSION['user_role']) && $_SESSION['user_role'] !== 'admin') {
    header("Location: access_denied.php");
    exit();
}

include "assets/includes/database.php";
require_once "assets/includes/update_last_activity.php";
$records_per_page = 10;

// Determine current page number (default to 1)
$current_page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($current_page - 1) * $records_per_page;

// 1. Get total number of records
try {
    $total_sql = "SELECT COUNT(id) AS total FROM news";
    $total_stmt = $con->prepare($total_sql);
    $total_stmt->execute();
    $total_result = $total_stmt->fetch(PDO::FETCH_ASSOC);
    $total_records = $total_result['total'] ?? 0;
} catch (PDOException $e) {
    // Handle database error for count, prevent division by zero
    $total_records = 0;
    // Log error: error_log("Database error fetching total news count: " . $e->getMessage());
}

// Calculate total pages
$total_pages = ceil($total_records / $records_per_page);
// Make sure current page is valid (e.g., if total records change)
if ($current_page > $total_pages && $total_pages > 0) {
    $current_page = $total_pages;
    $offset = ($current_page - 1) * $records_per_page;
}

if (isset($_SESSION['message'])) {
    // Determine the alert type (e.g., 'success' or 'danger')
    $alertType = (strpos($_SESSION['message'], 'successfully') !== false) ? 'success' : 'danger';

    // Display the message
    echo '<div class="alert alert-' . $alertType . ' alert-dismissible fade show" role="alert">';
    echo htmlspecialchars($_SESSION['message']);
    echo '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>';
    echo '</div>';

    // Clear the session variable so it doesn't show again on reload
    unset($_SESSION['message']);
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <title>PHILIPPINE EXOSÉ</title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />

    <meta name="description"
        content="Berry is made using Bootstrap 5 design framework. Download the free admin template & use it for your project." />
    <meta name="keywords"
        content="Berry, Dashboard UI Kit, Bootstrap 5, Admin Template, Admin Dashboard, CRM, CMS, Bootstrap Admin Template" />
    <meta name="author" content="CodedThemes" />

    <link rel="icon" href="dashboard0/dist/assets/images/icon1.jpg" type="image/x-icon" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap"
        id="main-font-link" />
    <link rel="stylesheet" href="dashboard0/dist/assets/fonts/tabler-icons.min.css" />
    <link rel="stylesheet" href="dashboard0/dist/assets/fonts/material.css" />
    <link rel="stylesheet" href="dashboard0/dist/assets/css/style.css" id="main-style-link" />
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
        integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script src="https://apis.google.com/js/platform.js" async defer></script>
    <script>
        function onLoad() {
            gapi.load('auth2', () => {
                gapi.auth2.init({
                    client_id: 'YOUR_GOOGLE_CLIENT_ID.apps.googleusercontent.com',
                    prompt: 'none'
                }).then(() => {
                    const authInstance = gapi.auth2.getAuthInstance();
                    if (authInstance.isSignedIn.get()) {
                        console.log('User is already signed in.');
                        window.location.href = 'dashboard.php';
                    } else {
                        console.log('No user signed in or silent sign-in failed.');
                    }
                });
            });
        }

        function onSignIn(googleUser) {
            const id_token = googleUser.getAuthResponse().id_token;
            console.log('ID Token: ' + id_token);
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
                        window.location.href = 'dashboard.php';
                    } else {
                        console.error('Google login failed:', data.message);
                    }
                });
        }

        document.addEventListener('DOMContentLoaded', onLoad);
    </script>
    <style>
        /* More specific selector to override the theme's CSS */
        .pc-container .pc-content .card .nav-tabs .nav-link.active {
            background-color: #e53935 !important;
            color: #fff !important;
            border-color: #e53935 !important;
        }

        /* Optional: Inactive tab styling with higher specificity */
        .pc-container .pc-content .card .nav-tabs .nav-link:not(.active) {
            background-color: #f8f9fa !important;
            color: #495057 !important;
        }
    </style>

<body>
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
                        <?php include "assets/includes/name_profilepic.php" ?>
                        <div class="dropdown-menu dropdown-user-profile dropdown-menu-end pc-h-dropdown">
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
                    <li class="pc-item nav-link">
                        <a href="dashboard-admin.php" class="nav-link pc-link"><span class="pc-micon"><i
                                    class="ti ti-dashboard"></i></span><span
                                class="pc-mtext">Dashboard</span></a>
                    </li>
                    <li class="pc-item pc-caption">
                        <label>Newspaper</label>
                        <i class="ti ti-newspaper"></i>
                    </li>
                    <li class="pc-item active">
                        <a href="dashboard-admin-news.php" class="pc-link"><span class="pc-micon"><i
                                    class="ti ti-news"></i></span><span
                                class="pc-mtext">News</span></a>
                    </li>
                    <li class="pc-item">
                        <a href="dashboard-legalnotice.php" class="pc-link"><span class="pc-micon"><i
                                    class="ti ti-file"></i></span><span
                                class="pc-mtext">Legal Notice</span></a>
                    </li>
                    <li class="pc-item pc-caption">
                        <label>Transaction</label>
                        <i class="ti ti-currency-dollar"></i>
                    </li>
                    <li class="pc-item">
                        <a href="dashboard-admin-transaction-history.php" class="pc-link"><span class="pc-micon"><i
                                    class="ti ti-credit-card"></i></span><span class="pc-mtext">Transaction
                                History</span></a>
                    </li>
                    <li class="pc-item ">
                        <a href="dashboard-admin-inquiries.php" class="pc-link"><span class="pc-micon"><i
                                    class="ti ti-help"></i></span><span class="pc-mtext">Inquiries</span></a>
                    </li>
                    <li class="pc-item pc-caption">
                        <label>User Management</label>
                        <i class="ti ti-users"></i>
                    </li>
                    <li class="pc-item">
                        <a href="dashboard-usermanagement.php" class="pc-link"><span class="pc-micon"><i
                                    class="ti ti-user"></i></span><span class="pc-mtext">Users Management</span></a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <main class="pc-container">
        <div class="pc-content">
            <div class="page-header">
                <div class="page-block">
                    <div class="row align-items-center">
                        <div class="col-md-12">

                            <ul class="breadcrumb">
                                <li class="breadcrumb-item"><a href="dashboard-admin.php">Dashboard</a></li>
                                <li class="breadcrumb-item">News</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="container mt-5">
                <div class="row">
                    <div class="card">
                        <div class="card-body">
                            <ul class="nav nav-tabs mb-3" id="myTab" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link active" id="news-record-tab" data-bs-toggle="tab"
                                        data-bs-target="#news-record" type="button" role="tab"
                                        aria-controls="news-record" aria-selected="true">News Record</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="news-form-tab" data-bs-toggle="tab"
                                        data-bs-target="#news-form" type="button" role="tab"
                                        aria-controls="news-form" aria-selected="false">Create News</button>
                                </li>
                            </ul>
                            <div class="tab-content" id="myTabContent">
                                <div class="tab-pane fade" id="news-form" role="tabpanel"
                                    aria-labelledby="news-form-tab">
                                    <form action="newsprocess.php" method="POST" enctype="multipart/form-data">
                                        <input type="hidden" name="edit_id" id="edit_id">
                                        <div class="mb-3">
                                            <label for="title" class="form-label">Title</label>
                                            <input type="text" name="title" class="form-control" required>
                                        </div>

                                        <div class="mb-3" style="width:150px;">
                                            <label for="published_date" class="form-label">Published Date</label>
                                            <input type="date" name="published_date" class="form-control" required>
                                        </div>

                                        <div class="mb-3">
                                            <label for="content" class="form-label">Content</label>
                                            <textarea id="summernote" name="content"></textarea>
                                        </div>

                                        <div class="mb-3">
                                            <label for="is_headline" class="form-label">Set as Headline</label>
                                            <div>
                                                <input type="radio" name="is_headline" value="1"> Yes
                                                <input type="radio" name="is_headline" value="0" checked> No
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <label for="file" class="form-label">Upload File</label>
                                            <input type="file" name="file" class="form-control" style="width: 150px;">
                                            <div id="current_image" class="mt-2"></div>
                                        </div>

                                        <button type="submit" class="btn btn-primary" id="triggerSubmitModal">Submit</button>
                                    </form>
                                </div>
                                <div class="tab-pane fade show active" id="news-record" role="tabpanel"
                                    aria-labelledby="news-record-tab">
                                    <div class="mb-3 d-flex align-items-end gap-2">
                                        <div style="width: 250px;">
                                            <label for="search_query" class="form-label">Search Title</label>
                                            <input type="text" id="search_query" class="form-control" placeholder="Enter title keyword">
                                        </div>

                                        <div style="width:150px;">
                                            <label for="filter_date" class="form-label">Filter by Date</label>
                                            <input type="date" id="filter_date" class="form-control">
                                        </div>

                                        <button id="apply_filter_btn" class="btn btn-secondary" title="Apply Search and Date Filter">
                                            <i class="fa-solid fa-magnifying-glass"></i> Search
                                        </button>
                                    </div>
                                    <table class="table table-hover table-bordered">
                                        <thead>
                                            <tr>
                                                <th>Published Date</th>
                                                <th>Title</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody id="news_table_body">
                                            <?php
                                            // NOTE: This assumes $records_per_page and $offset were calculated 
                                            // correctly at the start of the PHP file.

                                            try {
                                                // ❌ ORIGINAL SQL (Fetches ALL records): 
                                                // $sql = "SELECT id, published_date, title, image_path, is_headline, content FROM news ORDER BY published_date DESC";

                                                // ✅ NEW SQL (Fetches LIMITED records using pagination variables):
                                                $sql = "SELECT id, published_date, title, image_path, is_headline, content 
                FROM news 
                ORDER BY published_date DESC
                LIMIT :limit OFFSET :offset";

                                                $stmt = $con->prepare($sql);

                                                // Bind the parameters for LIMIT and OFFSET
                                                $stmt->bindParam(':limit', $records_per_page, PDO::PARAM_INT);
                                                $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);

                                                $stmt->execute();
                                                $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

                                                if (count($result) > 0) {
                                                    foreach ($result as $row) {
                                                        $isHeadline = $row["is_headline"];

                                                        echo "<tr>";
                                                        echo "<td>" . htmlspecialchars($row["published_date"]) . "</td>";
                                                        echo "<td>" . htmlspecialchars($row["title"]) . "</td>";
                                                        echo "<td>";
                                                        echo "<div style='display: flex; gap: 5px;'>";

                                                        // Edit Button
                                                        echo "<button class='btn btn-primary btn-sm edit-btn'
                      data-id='" . $row["id"] . "'
                      data-title='" . htmlspecialchars($row["title"], ENT_QUOTES) . "'
                      data-published_date='" . htmlspecialchars($row["published_date"]) . "'
                      data-content='" . htmlspecialchars($row["content"], ENT_QUOTES) . "'
                      data-image_path='" . htmlspecialchars($row["image_path"]) . "'
                      data-is_headline='" . $row["is_headline"] . "'
                      title='Edit'>
                      <i class='fa-regular fa-pen-to-square'></i>
                  </button>";

                                                        // Delete Button
                                                        echo "<button class='btn btn-danger btn-sm delete-btn' data-id='" . $row["id"] . "' data-filepath='" . htmlspecialchars($row["image_path"]) . "' title='Delete'><i class='fa-regular fa-trash-can'></i></button>";

                                                        // Headline Button
                                                        if ($isHeadline) {
                                                            echo "<button class='btn btn-warning btn-sm set-headline-btn' data-id='" . $row["id"] . "' data-date='" . htmlspecialchars($row["published_date"]) . "' title='Unset as Headline'><i class='fa-solid fa-xmark'></i> <i class='fa-solid fa-thumbtack'></i></button>";
                                                        } else {
                                                            echo "<button class='btn btn-success btn-sm set-headline-btn' data-id='" . $row["id"] . "' data-date='" . htmlspecialchars($row["published_date"]) . "' title='Set as Headline'><i class='fa-solid fa-thumbtack'></i></button>";
                                                        }

                                                        echo "</div>";
                                                        echo "</td>";
                                                        echo "</tr>";
                                                    }
                                                } else {
                                                    // Show a specific message if no records are found on the current page
                                                    echo "<tr><td colspan='3'>No news records found for this page.</td></tr>";
                                                }
                                            } catch (PDOException $e) {
                                                echo "<tr><td colspan='3'>Database Error: " . htmlspecialchars($e->getMessage()) . "</td></tr>";
                                            }
                                            ?>
                                        </tbody>
                                    </table>
                                    <nav aria-label="News Pagination" class="mt-4">
                                        <ul class="pagination justify-content-center" id="news_pagination_controls">
                                            <?php
                                            // Only show controls if there is more than one page
                                            if ($total_pages > 1) {
                                                // --- Previous Button ---
                                                $prev_page = $current_page > 1 ? $current_page - 1 : 1;
                                                $disabled_prev = $current_page <= 1 ? 'disabled' : '';
                                                // The link uses ?page=X to tell the PHP script which page to fetch
                                                echo '<li class="page-item ' . $disabled_prev . '"><a class="page-link" href="?page=' . $prev_page . '">Previous</a></li>';

                                                // --- Page Number Links ---
                                                for ($i = 1; $i <= $total_pages; $i++) {
                                                    $active = $i == $current_page ? 'active' : '';
                                                    echo '<li class="page-item ' . $active . '"><a class="page-link" href="?page=' . $i . '">' . $i . '</a></li>';
                                                }

                                                // --- Next Button ---
                                                $next_page = $current_page < $total_pages ? $current_page + 1 : $total_pages;
                                                $disabled_next = $current_page >= $total_pages ? 'disabled' : '';
                                                echo '<li class="page-item ' . $disabled_next . '"><a class="page-link" href="?page=' . $next_page . '">Next</a></li>';
                                            }
                                            ?>
                                        </ul>
                                    </nav>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>


    <div class="modal fade" id="confirmationModal" tabindex="-1" aria-labelledby="confirmationModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="confirmationModalLabel">Confirm Action</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="confirmationModalBody">
                    Are you sure you want to proceed with this action?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-danger" id="modalConfirmBtn">Confirm</button>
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
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.4/dist/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>
    <script>
        // 1. HELPER FUNCTION TO DISPLAY THE SUCCESS MODAL
        function showSuccessModal(message) {
            // Set Modal Title and Body for success
            $('#confirmationModalLabel').removeClass('text-danger').addClass('text-success').text('Success! 🎉');
            $('#confirmationModalBody').html(message);

            // Change button layout to just a "Done" button that reloads the page
            $('#confirmationModal .modal-footer').html(
                '<button type="button" class="btn btn-success" data-bs-dismiss="modal" onclick="window.location.reload();">Done</button>'
            );

            $('#confirmationModal').modal('show');
        }

        // 2. HELPER FUNCTION TO DISPLAY THE ERROR MODAL
        function showErrorModal(message) {
            // Set Modal Title and Body for error
            $('#confirmationModalLabel').removeClass('text-success').addClass('text-danger').text('Error 🛑');
            $('#confirmationModalBody').html('<p class="text-danger">' + message + '</p>');

            // Change button layout to a simple "Close" button
            $('#confirmationModal .modal-footer').html(
                '<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>'
            );

            $('#confirmationModal').modal('show');
        }

        // 3. HELPER FUNCTION TO RESET MODAL FOR CONFIRMATION
        function resetConfirmationModal(actionText, confirmBtnClass) {
            $('#confirmationModalLabel').removeClass('text-success text-danger').text('Confirm Action');
            // Reset the footer to the default Cancel/Confirm buttons
            $('#confirmationModal .modal-footer').html(
                '<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>' +
                '<button type="button" class="btn ' + confirmBtnClass + '" id="modalConfirmBtn">' + actionText + '</button>'
            );
        }

        $(document).ready(function() {
            // ... (Summernote Initialization remains the same) ...
            $('#summernote').summernote({
                height: 200,
                placeholder: 'Type here...',
                toolbar: [
                    ['style', ['bold', 'italic', 'underline']],
                    ['fontsize', ['fontsize']],
                    ['para', ['paragraph']]
                ]
            });

            // ... (Filter Logic remains the same) ...
            $('#apply_filter_btn').on('click', function() {
                var filterDate = $('#filter_date').val();
                var searchQuery = $('#search_query').val().toLowerCase().trim();
                var tableRows = $('#news_table_body tr');

                tableRows.each(function() {
                    var $row = $(this);
                    if ($row.find('td').length < 3) {
                        $row.hide();
                        return;
                    }

                    var rowDate = $row.find('td:first-child').text();
                    var rowTitle = $row.find('td:nth-child(2)').text().toLowerCase();

                    var showRow = true;

                    if (filterDate !== '' && rowDate !== filterDate) {
                        showRow = false;
                    }

                    if (searchQuery !== '' && !rowTitle.includes(searchQuery)) {
                        showRow = false;
                    }

                    if (showRow) {
                        $row.show();
                    } else {
                        $row.hide();
                    }
                });
            });

            $('#filter_date, #search_query').on('input', function() {
                if ($('#filter_date').val() === '' && $('#search_query').val() === '') {
                    $('#apply_filter_btn').click();
                }
            });

            // ... (Edit/Create Tab Management remains the same) ...
            $(document).on('click', '.edit-btn', function() {
                var newsId = $(this).data('id');
                var title = $(this).data('title');
                var publishedDate = $(this).data('published_date');
                var content = $(this).data('content');
                var imagePath = $(this).data('image_path');
                var isHeadline = $(this).data('is_headline');

                $('#news-form-tab').text('Edit News');
                $('#news-form-tab').tab('show');

                $('#edit_id').val(newsId);
                $('input[name="title"]').val(title);
                $('input[name="published_date"]').val(publishedDate);

                if (isHeadline == 1) {
                    $('input[name="is_headline"][value="1"]').prop('checked', true);
                } else {
                    $('input[name="is_headline"][value="0"]').prop('checked', true);
                }

                $('#summernote').summernote('code', content);

                var imagePreviewHtml = imagePath ?
                    `<img src="assets/images/news/${imagePath}" alt="Current Image" style="max-width: 200px; height: auto;">` :
                    'No image uploaded yet.';
                $('#current_image').html(imagePreviewHtml);
            });

            $('#news-form-tab').on('click', function() {
                if ($(this).text().trim() === 'Edit News') {
                    $(this).text('Create News');
                    $('#edit_id').val('');
                    $('form[action="newsprocess.php"]')[0].reset();
                    $('#summernote').summernote('code', '');
                    $('#current_image').html('No image uploaded yet.');
                    $('input[name="is_headline"][value="0"]').prop('checked', true);
                }
            });

            $('input[name="file"]').on('change', function() {
                const fileInput = this;
                const previewContainer = $('#current_image');

                if (fileInput.files && fileInput.files[0]) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        previewContainer.html(`<img src="${e.target.result}" alt="New Preview" style="max-width: 200px; height: auto;">`);
                    }
                    reader.readAsDataURL(fileInput.files[0]);
                } else {
                    previewContainer.html('No new image selected.');
                }
            });

            // --- DELETE Confirmation (Modal) ---
            $(document).on('click', '.delete-btn', function() {
                var newsId = $(this).data('id');
                var filePath = $(this).data('filepath');

                // 1. Setup Confirmation Modal
                resetConfirmationModal('Delete News', 'btn-danger');
                $('#confirmationModalBody').html('Are you sure you want to delete? This action cannot be undone.');

                // 2. Attach AJAX handler to confirm button
                $('#modalConfirmBtn').off('click').on('click', function() {
                    $('#confirmationModal').modal('hide');

                    $.ajax({
                        url: 'delete_news.php',
                        method: 'POST',
                        data: {
                            id: newsId,
                            filePath: filePath
                        },
                        success: function(response) {
                            var trimmedResponse = response.trim();
                            if (trimmedResponse === 'success' || trimmedResponse === 'success_db_only') {
                                // SUCCESS: Use Success Modal
                                showSuccessModal('News record deleted successfully! Click Done to refresh the list.');
                            } else {
                                // ERROR: Use Error Modal
                                showErrorModal('Failed to delete news record: ' + response);
                            }
                        },
                        error: function(xhr, status, error) {
                            // ERROR: Use Error Modal
                            showErrorModal('An AJAX error occurred while deleting the news record: ' + error);
                        }
                    });
                });

                $('#confirmationModal').modal('show');
            });

            // --- SET HEADLINE Confirmation (Modal) ---
            $(document).on('click', '.set-headline-btn', function() {
                var newsId = $(this).data('id');
                var publishedDate = $(this).data('date');

                var isCurrentlyHeadline = $(this).hasClass('btn-warning');
                var actionText = isCurrentlyHeadline ? 'Unset Headline' : 'Set Headline';
                var confirmBtnClass = isCurrentlyHeadline ? 'btn-warning' : 'btn-success';
                var message = isCurrentlyHeadline ?
                    'Are you sure you want to **UNSET** this record as the headline?' :
                    'Are you sure you want to **SET** this as the headline for the date **' + publishedDate + '**? This will unset any other headline for this date.';


                // 1. Setup Confirmation Modal
                resetConfirmationModal(actionText, confirmBtnClass);
                $('#confirmationModalBody').html(message);

                // 2. Attach AJAX handler to confirm button
                $('#modalConfirmBtn').off('click').on('click', function() {

                    $('#confirmationModal').modal('hide');

                    $.ajax({
                        url: 'save_headline.php',
                        method: 'POST',
                        data: {
                            id: newsId,
                            date: publishedDate
                        },
                        success: function(response) {
                            var trimmedResponse = response.trim();

                            if (trimmedResponse === 'success') {
                                // SUCCESS: Use Success Modal
                                showSuccessModal('Headline **updated** successfully! Click Done to refresh the list.');
                            } else {
                                // ERROR: Use Error Modal
                                showErrorModal('An error occurred while updating the headline: ' + response);
                            }
                        },
                        error: function(xhr, status, error) {
                            // ERROR: Use Error Modal
                            showErrorModal('An AJAX error occurred during the request: ' + error);
                        }
                    });
                });

                $('#confirmationModal').modal('show');
            });

            // --- SUBMIT Button Confirmation (Modal) and AJAX Handler ---
            $(document).on('click', '#triggerSubmitModal', function(e) {
                e.preventDefault();

                var isEdit = $('#edit_id').val();
                var actionWord = isEdit ? '**update**' : '**create**';
                var successWord = isEdit ? 'updated' : 'created';

                // 1. Setup Confirmation Modal
                resetConfirmationModal('Save News', 'btn-primary');
                $('#confirmationModalBody').html('Are you sure you want to  this news item?');

                // 2. Attach AJAX handler to confirm button
                $('#modalConfirmBtn').off('click').on('click', function() {

                    $('#confirmationModal').modal('hide');

                    let form = $('form[action="newsprocess.php"]');
                    let formData = new FormData(form[0]);

                    $.ajax({
                        url: 'newsprocess.php',
                        type: 'POST',
                        data: formData,
                        processData: false,
                        contentType: false,
                        success: function(response) {
                            let res = response.trim().toLowerCase();

                            if (res.startsWith("success")) {
                                // SUCCESS: Use Success Modal
                                showSuccessModal("News " + successWord + " successfully! Click Done to refresh the list.");
                            } else {
                                // ERROR: Use Error Modal
                                showErrorModal("Error during news process: " + response);
                            }
                        },
                        error: function(xhr, status, error) {
                            // ERROR: Use Error Modal
                            showErrorModal("An AJAX error occurred during form submission: " + error);
                        }
                    });
                });

                $('#confirmationModal').modal('show');
            });

            // ... (handleLogout functions remain the same) ...
            function handleLogout(event) {
                event.preventDefault();
                signOutAndSubmit();
            }

            function signOutAndSubmit() {
                const auth2 = gapi.auth2.getAuthInstance();
                if (auth2) {
                    auth2.signOut().then(() => {
                        console.log('User signed out of Google.');
                        document.getElementById('logoutForm').submit();
                    }).catch((error) => {
                        console.error('Error signing out of Google:', error);
                        document.getElementById('logoutForm').submit();
                    });
                } else {
                    console.log('Google Auth instance not initialized.');
                    document.getElementById('logoutForm').submit();
                }
            }
        });
    </script>
</body>

</html>