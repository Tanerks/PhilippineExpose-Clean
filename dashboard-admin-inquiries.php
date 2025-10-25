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


// try {
//     $name_sql = "SELECT `full_name` FROM `user_register_view` WHERE id = ?";

//     // 1. ✅ PDO Prepare: Use the PDO connection object ($con)
//     $name_stmt = $con->prepare($name_sql);

//     // 2. ✅ PDO Execute with Bind: Bind the parameter directly in the execute call 
//     // This is the simplest and preferred PDO method.
//     $name_stmt->execute([$userId]);

//     // 3. ✅ PDO Fetch: Fetch the single row as an associative array
//     // Since id is unique, we expect only one row.
//     $user_data = $name_stmt->fetch(PDO::FETCH_ASSOC);

//     // 4. Extract the name, check if a row was found
//     if ($user_data) {
//         $full_name = $user_data['full_name'];
//     } else {
//         $full_name = "Admin Name Not Found"; // Fallback for safety
//     }
// } catch (PDOException $e) {
//     // Log the error (best practice)
//     die("Database Connection or Query Error: " . $e->getMessage());
// }

$modal_inquiry = null;
$modal_replies = [];

// ------------------- LOAD MODAL DETAILS (WITH FULL NAME JOIN) -------------------
// (This section remains unchanged as it works based on POST requests)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['view_inquiry_id'])) {
    $modal_id = $_POST['view_inquiry_id'];

    // 1. Load the selected inquiry (to get the customer's name and details)
    $stmt = $con->prepare("SELECT * FROM all_inquiries_view WHERE inquiry_id = ?");
    $stmt->execute([$modal_id]);
    $modal_inquiry = $stmt->fetch(PDO::FETCH_ASSOC);

    // 2. Load replies and JOIN with user_register_view
    $replies_sql = "
        SELECT 
            r.sender_id, 
            r.message_text, 
            r.date_sent, 
            urv.full_name AS sender_full_name 
        FROM inquiry_replies r
        LEFT JOIN user_register_view urv ON r.sender_id = urv.id
        WHERE r.inquiry_id = ? 
        ORDER BY r.date_sent ASC
    ";

    $r = $con->prepare($replies_sql);
    $r->execute([$modal_id]);
    $raw_replies = $r->fetchAll(PDO::FETCH_ASSOC);

    // 3. Post-process to determine the final display name
    $modal_replies = [];
    $customer_name = $modal_inquiry['full_name'] ?? 'Customer'; // Fallback name

    foreach ($raw_replies as $reply) {
        $display_name = '';

        if (!empty($reply['sender_full_name'])) {
            $display_name = htmlspecialchars($reply['sender_full_name']);
        } else {
            $display_name = htmlspecialchars($customer_name);
        }

        $reply['display_name'] = $display_name;
        $modal_replies[] = $reply;
    }
}
// ----------------------------------------------------------


// ------------------- SEARCH HANDLING (FIXED) ----------------------
$search_term = $_GET['search'] ?? '';
$status_filter = $_GET['status'] ?? '';

$search_condition = '';
$status_condition = '';
$search_param_value = null;
$pagination_query = '';

// A. Handle Search Term
if (!empty($search_term)) {
    // REVISED SEARCH CONDITION: Added full month name (%M) search.
    $search_condition = " 
        (full_name LIKE :search_param 
        OR subject LIKE :search_param 
        OR DATE(date_sent) LIKE :search_param 
        OR DATE_FORMAT(date_sent, '%d-%m-%Y') LIKE :search_param
        OR DATE_FORMAT(date_sent, '%m-%d-%Y') LIKE :search_param 
        OR DATE_FORMAT(date_sent, '%b %d, %Y') LIKE :search_param
        OR DATE_FORMAT(date_sent, '%M %d, %Y') LIKE :search_param  -- **NEW: Full Month Name Search**
        OR DATE_FORMAT(date_sent, '%Y-%m-%d') LIKE :search_param  -- Added common ISO format for robustness
        OR DATE_FORMAT(date_sent, '%M') LIKE :search_param         -- Matches just the full month name
        )
    ";
    $search_param_value = '%' . $search_term . '%';
    $pagination_query .= '&search=' . urlencode($search_term);
}

// B. Handle Status Filter
if (!empty($status_filter)) {
    if ($status_filter === 'NULL') {
        $status_condition = " status IS NULL ";
    } else {
        $status_condition = " status = :status_param ";
    }
    $pagination_query .= '&status=' . urlencode($status_filter);
}

// C. Combine Conditions to create the final WHERE clause
$final_where_clause = '';
$conditions = [];

if (!empty($search_condition)) {
    $conditions[] = $search_condition;
}
if (!empty($status_condition)) {
    $conditions[] = $status_condition;
}

if (!empty($conditions)) {
    $final_where_clause = " WHERE " . implode(" AND ", $conditions);
}
// ----------------------------------------------------------


// ------------------- PAGINATION CONFIG --------------------
$inquiries_per_page = 10;
$currentPage = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
if ($currentPage < 1) $currentPage = 1;
// ----------------------------------------------------------


// ------------------- FETCH INQUIRIES (FIXED) ----------------------
try {
    // 1️⃣ Get total inquiries count - USING $final_where_clause
    $count_sql = "SELECT COUNT(inquiry_id) AS total FROM all_inquiries_view " . $final_where_clause;
    $count_stmt = $con->prepare($count_sql);

    if (!empty($search_term)) {
        $count_stmt->bindParam(':search_param', $search_param_value, PDO::PARAM_STR);
    }
    // Bind status parameter
    if (!empty($status_filter) && $status_filter !== 'NULL') {
        $count_stmt->bindParam(':status_param', $status_filter, PDO::PARAM_STR);
    }

    $count_stmt->execute();
    $total_inquiries = $count_stmt->fetch(PDO::FETCH_ASSOC)['total'];

    $totalPages = ceil($total_inquiries / $inquiries_per_page);
    if ($currentPage > $totalPages && $totalPages > 0) {
        $currentPage = $totalPages;
    }

    $offset = ($currentPage - 1) * $inquiries_per_page;

    // 2️⃣ Get paginated inquiries - USING $final_where_clause
    $inquiry_sql = "
        SELECT inquiry_id, subject, full_name, date_sent, status, user_id 
        FROM all_inquiries_view 
        " . $final_where_clause . "
        ORDER BY date_sent DESC
        LIMIT :limit OFFSET :offset
    ";

    $stmt = $con->prepare($inquiry_sql);

    if (!empty($search_term)) {
        $stmt->bindParam(':search_param', $search_param_value, PDO::PARAM_STR);
    }
    // Bind status parameter
    if (!empty($status_filter) && $status_filter !== 'NULL') {
        $stmt->bindParam(':status_param', $status_filter, PDO::PARAM_STR);
    }

    $stmt->bindParam(':limit', $inquiries_per_page, PDO::PARAM_INT);
    $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    $inquiries = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // In a real application, you might log this error instead of showing it to the user.
    error_log('Error fetching inquiries: ' . $e->getMessage());
    $message_status = 'error';
    $message_text = 'Database Error: Could not load inquiries.';
    $inquiries = [];
    $totalPages = 1;
}

// ------------------- STATUS MODAL DISPLAY ---------------------

// Re-declare variables for modal display (they were getting overwritten previously)
$status = filter_input(INPUT_GET, 'status', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
$message = filter_input(INPUT_GET, 'message', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
$open_inquiry_id = filter_input(INPUT_GET, 'open_inquiry_id', FILTER_VALIDATE_INT);

if ($status && $message):
    $class = ($status === 'success') ? 'bg-success' : 'bg-danger';
    $icon = ($status === 'success') ? 'fas fa-check-circle' : 'fas fa-times-circle';
    $title = ($status === 'success') ? 'Success! 🎉' : 'Error';
?>
    <div class="modal fade" id="statusModal" tabindex="-1" aria-labelledby="statusModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-sm modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header <?php echo $class; ?> text-white">
                    <h5 class="modal-title" id="statusModalLabel">
                        <i class="<?php echo $icon; ?>"></i> <?php echo $title; ?>
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center">
                    <p><?php echo htmlspecialchars($message); ?></p>
                </div>
                <div class="modal-footer justify-content-center">
                    <?php if ($status === 'success' && $open_inquiry_id): ?>
                        <button type="button"
                            class="btn btn-primary view-inquiry-btn"
                            data-id="<?php echo $open_inquiry_id; ?>"
                            data-bs-toggle="modal"
                            data-bs-target="#inquiryDetailsModal"
                            data-bs-dismiss="modal">
                            View Thread
                        </button>
                    <?php endif; ?>
                    <button type="button" class="btn btn-<?php echo ($status === 'success') ? 'success' : 'danger'; ?>" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>




<!DOCTYPE html>
<html lang="en">
<!-- [Head] start -->

<head>
    <title> PHILPPINE EXPOSÉ</title>
    <!-- [Meta] -->
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <link rel="icon" href="dashboard0/dist/assets/images/icon1.jpg" type="image/x-icon" />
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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/bootstrap-5.3.8-dist/css/bootstrap-grid.min.css">


    <style>
        .view-image-thumbnail {
            cursor: pointer;
        }

        .member-reply {
            border-left: 5px solid blue;
            padding-left: 10px;
            background-color: #f0f8ff;
        }

        .admin-reply {
            border-left: 5px solid green;
            padding-left: 10px;
            background-color: #f0fff0;
        }

        #imageViewerModal {
            z-index: 10000;
        }
    </style>


    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>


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
                    <li class="pc-item nav-link">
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
                    <li class="pc-item">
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
                    <li class="pc-item active">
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



    <main class="pc-container">
        <div class="pc-content">
            <div class="page-header">
                <div class="page-block">
                    <div class="row align-items-center">
                        <div class="col-md-12">
                            <ul class="breadcrumb">
                                <li class="breadcrumb-item"><a href="dashboard-admin.php">Dashboard</a></li>
                                <li class="breadcrumb-item">Inquiries</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="float-end">
                                <form method="get" class="d-flex align-items-center">
                                    <div class="row g-1 align-items-center">

                                        <div class="col-6">
                                            <input type="text" class="form-control form-control-sm" placeholder="Search Name/Subect/Date" name="search" value="<?php echo htmlspecialchars($search_term); ?>">
                                        </div>

                                        <div class="col-4">
                                            <select class="form-select form-select-sm" name="status">
                                                <option value="" <?php echo ($status_filter === '') ? 'selected' : ''; ?>>Status</option>
                                                <option value="Pending" ...>Pending</option>
                                                <option value="On_Process" ...>On_Process</option>
                                                <option value="Completed" ...>Completed</option>
                                                <option value="Declined" ...>Declined</option>
                                            </select>
                                        </div>

                                        <div class="col-2">
                                            <button class="btn btn-primary btn-sm w-100" type="submit" title="Search">
                                                <i class="fas fa-search"></i>
                                            </button>
                                        </div>

                                    </div>



                                </form>
                            </div>
                        </div>
                        <div class="card-body table-border-style">
                            <div class="table-responsive">
                                <table class="table table-striped table-hover">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Customer Name</th>
                                            <th>Subject</th>
                                            <th>Date Sent</th>
                                            <th>Status</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        // Initialize a counter for sequential numbering
                                        $row_number = ($currentPage - 1) * $inquiries_per_page + 1;

                                        foreach ($inquiries as $inquiry):
                                            // Determine status badge class
                                            $status_class = 'bg-secondary';
                                            $status = $inquiry['status'];

                                            if ($status === 'Pending') {
                                                $status_class = 'bg-danger';
                                            } elseif ($status === 'On Process') {
                                                $status_class = 'bg-warning text-dark';
                                            } elseif ($status === 'Completed') {
                                                $status_class = 'bg-success';
                                            } elseif ($status === 'Declined') {
                                                $status_class = 'bg-dark';
                                            }
                                        ?>
                                            <tr>
                                                <td><?php echo $row_number++; ?></td>
                                                <td><?php echo htmlspecialchars($inquiry['full_name']); ?></td>
                                                <td><?php echo htmlspecialchars($inquiry['subject']); ?></td>
                                                <td><?php echo date('M j, Y', strtotime($inquiry['date_sent'])); ?></td>
                                                <td>
                                                    <span class="badge <?php echo $status_class; ?> fs-4">
                                                        <?php echo htmlspecialchars($inquiry['status']); ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <div class="d-flex gap-1">

                                                        <form method="POST" action="inquiry_status_handler.php" style="display:inline;" class="status-form">
                                                            <input type="hidden" name="inquiry_id" value="<?php echo $inquiry['inquiry_id']; ?>">
                                                            <input type="hidden" name="action" value="complete">
                                                            <button type="button" class="btn btn-sm btn-success status-change-btn"
                                                                title="Mark as Completed"
                                                                data-action-name="Mark as Completed"
                                                                data-confirm-style="btn-success">
                                                                <i class="fas fa-check fs-5"></i>
                                                            </button>
                                                        </form>

                                                        <form method="POST" action="inquiry_status_handler.php" style="display:inline;" class="status-form">
                                                            <input type="hidden" name="inquiry_id" value="<?php echo $inquiry['inquiry_id']; ?>">
                                                            <input type="hidden" name="action" value="decline">

                                                            <button type="submit" class="btn btn-sm btn-dark status-change-btn"
                                                                title="Declined Inquiry"
                                                                data-action-name="Declined Inquiry"
                                                                data-confirm-style="btn-success">
                                                                <i class="fas fa-ban fs-5"></i>
                                                            </button>
                                                        </form>

                                                        <button class="btn btn-sm btn-primary view-inquiry-btn"
                                                            data-id="<?php echo $inquiry['inquiry_id']; ?>"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#inquiryDetailsModal"
                                                            title="View & Reply">
                                                            <i class="fas fa-envelope **fs-5**"></i> </button>


                                                        <form method="POST" action="inquiry_delete_handler.php" style="display:inline;" class="status-form">
                                                            <input type="hidden" name="inquiry_id" value="<?php echo $inquiry['inquiry_id']; ?>">
                                                            <input type="hidden" name="action" value="delete">

                                                            <button type="button" class="btn btn-sm btn-danger status-change-btn"
                                                                title="Delete Inquiry"
                                                                data-action-name="Delete Inquiry"
                                                                data-confirm-style="btn-danger">
                                                                <i class="fas fa-trash-alt"></i>
                                                            </button>
                                                        </form>

                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <?php if (!empty($inquiries) && empty($search_term)): ?>
                            <div class="card-footer">
                                <nav aria-label="Page navigation">
                                    <ul class="pagination justify-content-center">
                                        <?php if ($currentPage > 1): ?>
                                            <li class="page-item">
                                                <a class="page-link" href="dashboard-admin-inquiries.php?page=<?php echo $currentPage - 1; ?>" aria-label="Previous">
                                                    <span aria-hidden="true">&laquo;</span>
                                                </a>
                                            </li>
                                        <?php endif; ?>

                                        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                                            <li class="page-item <?php echo ($i === $currentPage) ? 'active' : ''; ?>">
                                                <a class="page-link" href="dashboard-admin-inquiries.php?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                                            </li>
                                        <?php endfor; ?>

                                        <?php if ($currentPage < $totalPages): ?>
                                            <li class="page-item">
                                                <a class="page-link" href="dashboard-admin-inquiries.php?page=<?php echo $currentPage + 1; ?>" aria-label="Next">
                                                    <span aria-hidden="true">&raquo;</span>
                                                </a>
                                            </li>
                                        <?php endif; ?>
                                    </ul>
                                </nav>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

    </main>

    <div class="modal fade" id="inquiryDetailsModal" tabindex="-1" aria-labelledby="inquiryDetailsModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="inquiryDetailsModalLabel">
                        Inquiry #<span id="inquiry-modal-id">...</span>:
                        <!-- <span id="inquiry-modal-subject" class="fw-bold">...</span> -->
                    </h5>

                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <!-- <div id="inquiry-modal-status" class="mb-3"></div> -->

                    <div class="conversation-history" id="conversation-history">
                        <p class="text-center text-muted" id="loading-spinner">Loading conversation...</p>
                    </div>

                    <hr class="mt-4">

                    <h5>Reply to Inquiry</h5>
                    <form id="replyForm" action="admin_reply_handler.php" method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="inquiry_id" id="reply-inquiry-id">
                        <input type="hidden" name="sender_id" value="<?php echo htmlspecialchars($user_id); ?>">
                        <div class="mb-3">
                            <textarea class="form-control" name="message_text" rows="3" placeholder="Type your reply here..." required></textarea>
                        </div>

                        <div class="mb-3">
                            <label for="reply-attachments" class="form-label small">Attach File (Optional, PDF only)</label>
                            <input type="file" class="form-control" id="reply-attachments" name="attachments[]" multiple accept=".pdf">
                        </div>

                        <button type="submit" class="btn btn-sm btn-success">Send Reply</button>
                    </form>
                </div>
            </div>
        </div>
    </div>


    <div class="modal fade" id="pdfViewerModal" tabindex="-1" aria-labelledby="pdfViewerModalLabel" aria-hidden="true"
        data-bs-backdrop="static">
        <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header bg-dark text-white">
                    <h5 class="modal-title" id="pdfViewerModalLabel">Viewing Attachment</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-0">
                    <iframe id="pdfIframe" src="" style="width: 100%; height: 80vh;" frameborder="0"></iframe>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close Viewer</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="replySuccessModal" tabindex="-1" aria-labelledby="replySuccessModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-sm modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title" id="replySuccessModalLabel">Success! 🎉</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center">
                    <p>Your reply has been successfully sent.</p>
                    <p class="small text-muted">The conversation history will update shortly.</p>
                </div>
                <div class="modal-footer justify-content-center">
                    <button type="button" class="btn btn-success" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="confirmationModal" tabindex="-1" aria-labelledby="confirmationModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="confirmationModalLabel">Confirm Action</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    Are you sure you want to proceed with this action?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" id="confirmActionButton">Confirm</button>
                </div>
            </div>
        </div>
    </div>
    <?php include "footer.php" // Assuming this contains closing body/html tags if not included here 
    ?>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="dashboard0/dist/assets/js/plugins/simplebar.min.js"></script>
    <script src="assets/bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js"></script>
    <script src="dashboard0/dist/assets/js/config.js"></script>
    <script src="dashboard0/dist/assets/js/pcoded.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // 1. Get the DOM elements
            const inquiryModalEl = document.getElementById('inquiryDetailsModal');
            const pdfViewerModalEl = document.getElementById('pdfViewerModal');

            // 2. Ensure both modals exist and Bootstrap is available
            if (typeof bootstrap === 'undefined' || !inquiryModalEl || !pdfViewerModalEl) {
                console.error("Bootstrap library or one of the modal elements is missing.");
                return;
            }

            // 3. Create Bootstrap Modal objects
            const inquiryModal = bootstrap.Modal.getInstance(inquiryModalEl) || new bootstrap.Modal(inquiryModalEl);
            const pdfViewerModal = bootstrap.Modal.getInstance(pdfViewerModalEl) || new bootstrap.Modal(pdfViewerModalEl);

            // 4. Target the manually controlled button for viewing PDFs
            // Note: This relies on the AJAX response (inquiry_modal_template.php) adding elements with this class.
            document.getElementById('conversation-history').addEventListener('click', function(event) {
                const target = event.target.closest('.manual-pdf-viewer');
                if (target) {
                    event.preventDefault(); // Prevent any default action

                    const pdfUrl = target.getAttribute('data-pdf-url');

                    if (pdfUrl) {
                        // 5. Manually close the current (inquiry) modal
                        // inquiryModal.hide();
                        // console.log("Inquiry Modal manually closed.");

                        // 6. Wait for the transition to finish (300ms) before opening the next one
                        setTimeout(() => {
                            // Set the iframe source
                            document.getElementById('pdfIframe').src = pdfUrl;

                            // 7. Open the PDF viewer modal
                            pdfViewerModal.show();
                            console.log("PDF Viewer Modal manually opened and source set.");
                        }, 300);
                    }
                }
            });

            // 8. Cleanup: Clear the iframe src when the PDF modal is closed
            pdfViewerModalEl.addEventListener('hidden.bs.modal', function() {
                document.getElementById('pdfIframe').src = '';
                console.log("PDF Iframe source cleared on modal hide.");
            });
        });
    </script>
    <script>
        $(document).ready(function() {
            // ==========================================================
            // === 1. COMMON ELEMENTS & VALIDATION FUNCTIONS ===
            // ==========================================================

            // Reply Form Elements (From the modal)
            const $replyForm = $('#replyForm');
            const $replyAttachments = $('#reply-attachments');
            const $replyFileContainer = $replyAttachments.closest('.mb-3');

            // Create the error message container for the reply form
            let $replyErrorDiv = $replyFileContainer.find('.reply-file-error');
            if ($replyFileContainer.length && !$replyErrorDiv.length) {
                $replyFileContainer.append('<div class="reply-file-error text-danger small mt-1"></div>');
                $replyErrorDiv = $replyFileContainer.find('.reply-file-error');
            }
            const $replySubmitBtn = $replyForm.find('button[type="submit"]');

            /**
             * Validation for the Modal Reply form (STRICTLY PDF Only)
             */
            function checkReplyFileValidity() {
                const files = $replyAttachments[0].files;
                $replyErrorDiv.text('');

                if (files.length === 0) {
                    $replySubmitBtn.prop('disabled', false); // Enable if no files
                    return true;
                }

                const allowedTypes = ['application/pdf'];
                let isValid = true;
                let invalidFileName = null;

                for (let i = 0; i < files.length; i++) {
                    const file = files[i];
                    const fileType = file.type.toLowerCase();
                    const fileName = file.name.toLowerCase();

                    if (!allowedTypes.includes(fileType) && !fileName.endsWith('.pdf')) {
                        invalidFileName = file.name;
                        isValid = false;
                        break;
                    }
                }

                if (!isValid) {
                    $replyErrorDiv.text(`File "${invalidFileName}" is not supported. Only **PDF** files are allowed.`);
                    $replySubmitBtn.prop('disabled', true); // DISABLE THE BUTTON
                    return false;
                }

                $replySubmitBtn.prop('disabled', false);
                return true;
            }

            // --- Event Listeners for Reply Form (Modal) ---

            // 1. Live validation when file input changes
            $replyAttachments.on('change', checkReplyFileValidity);

            // 2. Final validation on form submission
            $replyForm.on('submit', function(e) {
                // Check if the message field is empty
                const $messageField = $(this).find('textarea[name="message_text"]');
                if ($messageField.val().trim() === '') {
                    alert('Please enter a message before sending your reply.');
                    e.preventDefault();
                    return false;
                }

                // Final check on files before submission
                if (!checkReplyFileValidity()) {
                    e.preventDefault();
                    return false;
                }
            });


            // --- Inquiry Details Modal AJAX Logic ---
            $('#inquiryDetailsModal').on('show.bs.modal', function(event) {
                var button = $(event.relatedTarget);
                var inquiryId = button.data('id');

                // Reset reply form state on modal open
                $replyForm[0].reset();
                $replySubmitBtn.prop('disabled', false);
                $replyErrorDiv.text(''); // Clear any previous file error

                $('#inquiry-modal-id').text(inquiryId);
                $('#reply-inquiry-id').val(inquiryId);
                $('#inquiry-modal-subject').text('Loading...'); // Clear previous subject

                // Show spinner
                $('#conversation-history').html('<p class="text-center text-muted" id="loading-spinner"><i class="fas fa-spinner fa-spin"></i> Loading conversation...</p>');
                $('#inquiry-modal-status').html('');

                // Fetch data via AJAX (NOTE: URL is now 'fetch_inquiry_data.php')
                $.ajax({
                    url: 'fetch_inquiry_data.php', // Corrected URL
                    method: 'GET',
                    data: {
                        id: inquiryId
                    },
                    success: function(response) {
                        // The PHP response (inquiry_modal_template.php) returns the full HTML block
                        $('#conversation-history').html(response);

                        // Manually extract the subject and status text from the first message/main inquiry
                        var subject = $('#conversation-history').find('.main-inquiry-subject').first().text() || 'N/A';
                        var statusHtml = $('#conversation-history').find('.main-inquiry-status-badge').first().html() || '';

                        $('#inquiry-modal-subject').text(subject);
                        $('#inquiry-modal-status').html(statusHtml);

                        // Attach the event listener for manual PDF viewer buttons within the new content
                        // (The code above handles this via event delegation on #conversation-history)

                    },
                    error: function(xhr) {
                        $('#conversation-history').html('<p class="text-danger">Error loading inquiry: ' + (xhr.status === 404 ? 'Inquiry not found or deleted.' : xhr.responseText) + '</p>');
                        console.error("AJAX Error:", xhr.responseText);
                    }
                });
            });
        });
    </script>
    // Add this new script block after your existing ones
    // This block should be the last one in your file
    <script>
        $(document).ready(function() {
            const statusModalEl = document.getElementById('statusModal');

            if (statusModalEl) {
                // Show the modal if URL parameters indicate success
                const statusModal = new bootstrap.Modal(statusModalEl);
                statusModal.show();

                // 🎯 CRITICAL CHANGE: When the modal closes, redirect to the clean URL.
                $(statusModalEl).on('hidden.bs.modal', function(e) {

                    // 1. Define the clean URL (without the ?status=... parameters)
                    const cleanUrl = window.location.protocol + "//" +
                        window.location.host +
                        window.location.pathname;

                    // 2. Perform a full page redirect to the clean URL.
                    // This clears all URL parameters and forces a fresh load of the page, 
                    // resolving all rendering and script issues.
                    window.location.href = cleanUrl;
                });

                // Note: You can now remove any previous history.replaceState or .hide().show(0) logic 
                // as the full reload takes care of the cleanup.
            }

            // ... rest of your document.ready functions (like the view-inquiry-btn handler) ...
        });
    </script>
    <script>
        $(document).ready(function() {
            let formToSubmit = null; // Variable to hold the reference to the form that needs submitting

            // 1. Intercept the click on the action buttons
            $('.status-change-btn').on('click', function() {
                // Store the form element associated with the clicked button
                formToSubmit = $(this).closest('form');

                // Get action details from the button's data attributes
                const actionName = $(this).data('action-name');
                const confirmStyle = $(this).data('confirm-style');

                // Update the modal content and style
                $('#confirmationModal .modal-body').html(`Are you sure you want to proceed with **${actionName}**?`);

                // Update the style of the Confirm button to match the action (e.g., red for Decline)
                const confirmBtn = $('#confirmActionButton');
                confirmBtn.removeClass('btn-primary btn-success btn-danger btn-dark').addClass(confirmStyle);

                // Show the modal
                const confirmationModal = new bootstrap.Modal(document.getElementById('confirmationModal'));
                confirmationModal.show();
            });

            // 2. Handle the Confirmation click inside the modal
            $('#confirmActionButton').on('click', function() {
                if (formToSubmit) {
                    // Close the confirmation modal first
                    const modalInstance = bootstrap.Modal.getInstance(document.getElementById('confirmationModal'));
                    modalInstance.hide();

                    // Submit the stored form
                    formToSubmit.submit();
                }
            });

            // ... your existing script for the success modal handling (with window.location.href reload) ...
        });
    </script>
</body>

</html>