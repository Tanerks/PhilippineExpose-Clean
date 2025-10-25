<?php
// dashboard-member-inquiries.php (for displaying inquiries to members)
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Check if the user is logged in and is a member
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'member') {
    header("Location: login.php");
    exit();
}

$userId = $_SESSION['user_id'];

// Include database connection and security helpers
require 'assets/includes/database.php';
require_once "assets/includes/update_last_activity.php";

// --- PAGINATION CONFIG & INITIALIZATION ---
$inquiries_per_page = 10;
$currentPage = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
if ($currentPage < 1) {
    $currentPage = 1;
}

// Check for success or error message from the URL
$message_status = $_GET['status'] ?? null;
$message_text = '';

if (isset($_GET['message'])) {
    $raw_message = $_GET['message'];
    $message_text = urldecode($raw_message);
}

// ------------------- SEARCH HANDLING ----------------------
$search_term = $_GET['search'] ?? '';
$status_filter = $_GET['status'] ?? '';

$search_condition = '';
$status_condition = '';
$search_param_value = null;
$pagination_query = '';

// A. Handle Search Term
if (!empty($search_term)) {
    // REVISED SEARCH CONDITION
    $search_condition = " 
        (full_name LIKE :search_param 
        OR subject LIKE :search_param 
        OR DATE(date_sent) LIKE :search_param 
        OR DATE_FORMAT(date_sent, '%d-%m-%Y') LIKE :search_param
        OR DATE_FORMAT(date_sent, '%m-%d-%Y') LIKE :search_param 
        OR DATE_FORMAT(date_sent, '%b %d, %Y') LIKE :search_param
        OR DATE_FORMAT(date_sent, '%M %d, %Y') LIKE :search_param
        OR DATE_FORMAT(date_sent, '%Y-%m-%d') LIKE :search_param
        OR DATE_FORMAT(date_sent, '%M') LIKE :search_param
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

// Note: This logic now just combines the conditions, it doesn't add the 'WHERE' keyword
$combined_conditions = !empty($conditions) ? " AND " . implode(" AND ", $conditions) : "";
// ----------------------------------------------------------

// --- FETCH DATA (REVISED BLOCK) ---
try {
    // 1. REVISED SQL for total count now includes user ID and search/filter conditions
    $count_sql = "SELECT COUNT(inquiry_id) AS total FROM all_inquiries_view WHERE user_id = :user_id " . $combined_conditions;

    $count_stmt = $con->prepare($count_sql);
    $count_stmt->bindParam(':user_id', $userId, PDO::PARAM_INT);

    // Bind parameters for search/filter to the count query
    if (!empty($search_param_value)) {
        $count_stmt->bindParam(':search_param', $search_param_value, PDO::PARAM_STR);
    }
    if (!empty($status_filter) && $status_filter !== 'NULL') {
        $count_stmt->bindParam(':status_param', $status_filter, PDO::PARAM_STR);
    }

    $count_stmt->execute();
    $total_inquiries = $count_stmt->fetch(PDO::FETCH_ASSOC)['total'];

    // Calculate total pages
    $totalPages = ceil($total_inquiries / $inquiries_per_page);

    // Recalculate offset, ensuring it stays within bounds
    $offset = ($currentPage - 1) * $inquiries_per_page;
    if ($offset < 0) $offset = 0;
    if ($offset >= $total_inquiries && $currentPage > 1) {
        $currentPage = $totalPages;
        $offset = ($currentPage - 1) * $inquiries_per_page;
    }

    // 2. REVISED SQL to fetch inquiries now includes user ID and search/filter conditions
    $fetch_sql = "
        SELECT inquiry_id, subject, full_name, date_sent, status, user_id 
        FROM all_inquiries_view 
        WHERE user_id = :user_id 
        " . $combined_conditions . "
        ORDER BY date_sent DESC
        LIMIT :limit OFFSET :offset
    ";

    $stmt = $con->prepare($fetch_sql);
    $stmt->bindParam(':user_id', $userId, PDO::PARAM_INT);
    $stmt->bindParam(':limit', $inquiries_per_page, PDO::PARAM_INT);
    $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);

    // Bind parameters for search/filter to the main query
    if (!empty($search_param_value)) {
        $stmt->bindParam(':search_param', $search_param_value, PDO::PARAM_STR);
    }
    if (!empty($status_filter) && $status_filter !== 'NULL') {
        $stmt->bindParam(':status_param', $status_filter, PDO::PARAM_STR);
    }

    $stmt->execute();
    $inquiries = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // If error, set message to be displayed
    $message_status = 'error';
    $message_text = 'Error fetching inquiries: ' . htmlspecialchars($e->getMessage());
    $inquiries = [];
    $totalPages = 1;
}
// --- END REVISED BLOCK ---

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <title> PHILPPINE EXPOSÉ</title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />

    <meta
        name="description"
        content="Berry is made using Bootstrap 5 design framework. Download the free admin template & use it for your project." />
    <meta name="keywords" content="Berry, Dashboard UI Kit, Bootstrap 5, Admin Template, Admin Dashboard, CRM, CMS, Bootstrap Admin Template" />
    <meta name="author" content="CodedThemes" />

    <link rel="icon" href="dashboard0/dist/assets/images/icon1.jpg" type="image/x-icon" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" id="main-font-link" />
    <link rel="stylesheet" href="dashboard0/dist/assets/fonts/tabler-icons.min.css" />
    <link rel="stylesheet" href="dashboard0/dist/assets/fonts/material.css" />
    <link rel="stylesheet" href="dashboard0/dist/assets/css/style.css" id="main-style-link" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" integrity="sha512-..." crossorigin="anonymous" referrerpolicy="no-referrer" />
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
    <script src="https://apis.google.com/js/platform.js" async defer></script>

</head>

<body>
    <div class="loader-bg">
        <div class="loader-track">
            <div class="loader-fill"></div>
        </div>
    </div>
    <header class="pc-header">
        <div class="m-header">
            <a href="dashboard-member.php" class="b-brand">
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
    <nav class="pc-sidebar">
        <div class="navbar-wrapper">
            <div class="m-header">
                <a href="dashboard-member.php" class="b-brand">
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

                    <li class="pc-item pc-caption">
                        <label>Transaction</label>
                        <i class="ti ti-currency-dollar"></i>
                    </li>

                    <li class="pc-item ">
                        <a href="dashboard-member-payment-methods.php" class="pc-link">
                            <span class="pc-micon"><i class="ti ti-credit-card"></i></span>
                            <span class="pc-mtext">Payment Methods</span>
                        </a>
                    </li>

                    <li class="pc-item ">
                        <a href="dashboard-member-transaction-history.php" class="pc-link">
                            <span class="pc-micon"><i class="ti ti-history"></i></span>
                            <span class="pc-mtext">Payment History</span>
                        </a>
                    </li>

                    <li class="pc-item active">
                        <a href="dashboard-member-inquiries.php" class="pc-link"><span class="pc-micon"><i class="ti ti-help"></i></span><span class="pc-mtext">Inquiries</span></a>
                    </li>






                </ul>

            </div>
        </div>
    </nav>
    <div class="pc-container">

        <div class="pc-content ">
            <div class="container py-5">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="#">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Inquiries</li>
                    </ol>
                </nav>
                <div class="card">
                    <div class="card-body">

                        <?php if (!empty($message_text)): ?>
                            <div class="alert alert-<?php echo ($message_status === 'success' ? 'success' : 'danger'); ?> alert-dismissible fade show" role="alert">
                                <?php echo htmlspecialchars($message_text); ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        <?php endif; ?>

                        <ul class="nav nav-tabs mb-3" id="inquiryTabs" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="your-inquiries-tab" data-bs-toggle="tab" data-bs-target="#your-inquiries" type="button" role="tab" aria-controls="your-inquiries" aria-selected="true">Your Inquiries</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="new-inquiry-tab" data-bs-toggle="tab" data-bs-target="#new-inquiry" type="button" role="tab" aria-controls="new-inquiry" aria-selected="false">Submit New Inquiry</button>
                            </li>
                        </ul>

                        <div class="tab-content">
                            <div class="tab-pane fade show active" id="your-inquiries" role="tabpanel" aria-labelledby="your-inquiries-tab">
                                <h2>Your Inquiries</h2>

                                <form class="row g-3 mb-3 align-items-center" method="GET" action="">

                                    <div class="col-12 col-lg-5 d-flex flex-nowrap align-items-center">

                                        <div class="me-2 w-10">
                                            <input type="text" class="form-control form-control-sm" placeholder="Search Subject/Date" name="search" value="<?php echo htmlspecialchars($search_term); ?>">
                                        </div>

                                        <div class="me-2 flex-shrink-0">
                                            <select class="form-select form-select-sm" name="status">
                                                <option value="" <?php echo ($status_filter === '') ? 'selected' : ''; ?>>Status</option>
                                                <option value="Pending" <?php echo ($status_filter === 'Pending') ? 'selected' : ''; ?>>Pending</option>
                                                <option value="On Process" <?php echo ($status_filter === 'On Process') ? 'selected' : ''; ?>>On Process</option>
                                                <option value="Completed" <?php echo ($status_filter === 'Completed') ? 'selected' : ''; ?>>Completed</option>
                                                <option value="Declined" <?php echo ($status_filter === 'Declined') ? 'selected' : ''; ?>>Declined</option>
                                            </select>
                                        </div>

                                        <div class="flex-shrink-0">
                                            <button class="btn btn-primary btn-sm" type="submit" title="Search"
                                                style="height: 30px; line-height: 10px;">
                                                <i class="fas fa-search"></i> Search
                                            </button>
                                        </div>

                                    </div>

                                    <div class="col-lg-7 d-none d-lg-block"></div>

                                </form>
                                <?php if (empty($inquiries) && (!empty($search_term) || !empty($status_filter))): ?>
                                    <p>No inquiries found matching your search criteria.</p>
                                <?php elseif (empty($inquiries)): ?>
                                    <p>You have not submitted any inquiries.</p>
                                <?php else: ?>
                                    <div class="table-responsive">
                                        <table class="table table-striped table-hover">
                                            <thead>
                                                <tr>
                                                    <th>#</th>
                                                    <th>Subject</th>
                                                    <th>Date Sent</th>
                                                    <th>Status</th>
                                                    <th>Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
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
                                                        <td><?php echo htmlspecialchars($inquiry['subject']); ?></td>
                                                        <td><?php echo date('M j, Y', strtotime($inquiry['date_sent'])); ?></td>
                                                        <td>
                                                            <span class="badge <?php echo $status_class; ?> fs-4">
                                                                <?php echo htmlspecialchars($inquiry['status']); ?>
                                                            </span>
                                                        </td>
                                                        <td> <button class="btn btn-sm btn-primary view-inquiry-btn"
                                                                data-id="<?php echo $inquiry['inquiry_id']; ?>"
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#inquiryDetailsModal"
                                                                title="View & Reply">
                                                                <i class="fas fa-envelope"></i>
                                                            </button>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>

                                <?php endif; ?>

                                <nav aria-label="Page navigation" class="mt-4">
                                    <ul class="pagination justify-content-center">
                                        <li class="page-item <?php echo ($currentPage <= 1) ? 'disabled' : ''; ?>">
                                            <a class="page-link" href="?page=<?php echo $currentPage - 1; ?><?php echo htmlspecialchars($pagination_query); ?>" aria-label="Previous">
                                                <span aria-hidden="true">&laquo;</span>
                                            </a>
                                        </li>

                                        <?php
                                        // Define a range for page links (e.g., show 2 pages before and 2 after current page)
                                        $range = 2;
                                        $start_page = max(1, $currentPage - $range);
                                        $end_page = min($totalPages, $currentPage + $range);

                                        // Show '...' for pages before the range
                                        if ($start_page > 1) {
                                            echo '<li class="page-item"><a class="page-link" href="?page=1' . htmlspecialchars($pagination_query) . '">1</a></li>';
                                            if ($start_page > 2) {
                                                echo '<li class="page-item disabled"><span class="page-link">...</span></li>';
                                            }
                                        }

                                        // Display the actual page links within the range
                                        for ($i = $start_page; $i <= $end_page; $i++):
                                        ?>
                                            <li class="page-item <?php echo ($i == $currentPage) ? 'active' : ''; ?>">
                                                <a class="page-link" href="?page=<?php echo $i; ?><?php echo htmlspecialchars($pagination_query); ?>"><?php echo $i; ?></a>
                                            </li>
                                        <?php endfor; ?>

                                        <?php
                                        // Show '...' for pages after the range
                                        if ($end_page < $totalPages) {
                                            if ($end_page < $totalPages - 1) {
                                                echo '<li class="page-item disabled"><span class="page-link">...</span></li>';
                                            }
                                            echo '<li class="page-item"><a class="page-link" href="?page=' . $totalPages . htmlspecialchars($pagination_query) . '">' . $totalPages . '</a></li>';
                                        }
                                        ?>

                                        <li class="page-item <?php echo ($currentPage >= $totalPages) ? 'disabled' : ''; ?>">
                                            <a class="page-link" href="?page=<?php echo $currentPage + 1; ?><?php echo htmlspecialchars($pagination_query); ?>" aria-label="Next">
                                                <span aria-hidden="true">&raquo;</span>
                                            </a>
                                        </li>
                                    </ul>
                                </nav>
                            </div>

                            <div class="tab-pane fade" id="new-inquiry" role="tabpanel" aria-labelledby="new-inquiry-tab">
                                <h2>Submit New Inquiry</h2>
                                <form class="row g-3 mb-4" id="newInquiryForm" action="send_inquiries.php" method="POST" enctype="multipart/form-data">
                                    <div class="col-md-3">
                                        <label for="subject" class="form-label">Subject</label>
                                        <input type="text" class="form-control" id="subject" name="subject" placeholder="Enter the subject of your inquiry" required>
                                    </div>
                                    <div class="col-12"></div>
                                    <div class="col-md-6">
                                        <label for="message" class="form-label">Message</label>
                                        <textarea class="form-control" id="message" name="message" rows="5" placeholder="Enter your message" required></textarea>
                                    </div>
                                    <div class="col-12"></div>
                                    <div class="col-md-3">
                                        <label for="fileUpload" class="form-label">Upload File(s) (Optional - PDF Only)</label>
                                        <input type="file" class="form-control" id="fileUpload" name="fileUpload[]" multiple accept=".pdf">
                                        <div id="selectedFiles" class="mt-2"></div>
                                        <div id="fileTypeError" class="text-danger small mt-1"></div>
                                    </div>
                                    <div class="col-12"></div>
                                    <div class="col-12">
                                        <button type="submit" class="btn btn-primary" id="submitInquiryBtn">Submit Inquiry</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    </div>
    </div>
    <div class="modal fade" id="confirmationModal" tabindex="-1" aria-labelledby="confirmationModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="confirmationModalLabel">Confirm Submission</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    Are you sure you want to submit this inquiry? Please ensure all required fields are filled and only **PDF files** are attached.
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" id="confirmSubmitBtn">Yes, Submit Inquiry</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="successModal" tabindex="-1" aria-labelledby="successModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title" id="successModalLabel"><i class="ti ti-check-circle me-2"></i>Submission Successful!</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p id="successModalMessage"></p>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-success" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="inquiryDetailsModal" tabindex="-1" aria-labelledby="inquiryDetailsModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="inquiryDetailsModalLabel">Inquiry #<span id="inquiry-modal-id">...</span>: <span id="inquiry-modal-subject">...</span></h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div id="inquiry-modal-status" class="mb-3"></div>

                    <div class="conversation-history" id="conversation-history">
                        <p class="text-center text-muted" id="loading-spinner">Loading conversation...</p>
                    </div>

                    <hr class="mt-4">

                    <h5>Reply to Inquiry</h5>
                    <form id="replyForm" action="member_reply_handler.php" method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="inquiry_id" id="reply-inquiry-id">
                        <input type="hidden" name="sender_id" value="<?php echo htmlspecialchars($user_id); ?>">
                        <div class="mb-3">
                            <textarea class="form-control" name="message_text" rows="3" placeholder="Type your reply here..." required></textarea>
                        </div>

                        <div class="mb-3">
                            <label for="reply-attachments" class="form-label small">Attach File (Optional)</label>
                            <input type="file" class="form-control" id="reply-attachments" name="attachments[]" multiple accept=".pdf">
                        </div>

                        <button type="submit" class="btn btn-sm btn-success">Send Reply</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="pdfViewerModal" tabindex="-1" aria-labelledby="pdfViewerModalLabel" aria-hidden="true">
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

    <?php include "footer.php" ?>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="dashboard0/dist/assets/js/plugins/popper.min.js"></script>
    <script src="dashboard0/dist/assets/js/plugins/simplebar.min.js"></script>
    <script src="dashboard0/dist/assets/js/plugins/bootstrap.min.js"></script>
    <script src="dashboard0/dist/assets/js/config.js"></script>
    <script src="dashboard0/dist/assets/js/pcoded.js"></script>
    <script src="dashboard0/dist/assets/js/layoutTheme.js"></script>


    <script src="dashboard0/dist/assets/js/plugins/apexcharts.min.js"></script>
    <script src="dashboard0/dist/assets/js/pages/dashboard-default.js"></script>
    <script>
        $(document).ready(function() {

            // ==========================================================
            // === 1. COMMON ELEMENTS & MODALS (Used by both forms) ===
            // ==========================================================

            // New Inquiry Form Elements (Assuming these exist on the page)
            const form = document.getElementById('newInquiryForm');
            const fileInput = document.getElementById('fileUpload');
            const submitBtn = document.getElementById('submitInquiryBtn');
            const confirmSubmitBtn = document.getElementById('confirmSubmitBtn');
            const selectedFilesDiv = document.getElementById('selectedFiles');
            const errorDiv = document.getElementById('fileTypeError');

            // Initialize the Bootstrap Modal objects (Assuming IDs 'confirmationModal' and 'successModal' exist)
            const confirmationModal = form ? new bootstrap.Modal(document.getElementById('confirmationModal')) : null;
            const successModal = document.getElementById('successModal') ? new bootstrap.Modal(document.getElementById('successModal')) : null;

            // PHP variables passed to JS (Ensure these are correctly rendered from PHP)
            const messageStatus = "<?php echo $message_status ?? ''; ?>";
            const messageText = "<?php echo htmlspecialchars($message_text ?? '', ENT_QUOTES, 'UTF-8'); ?>";


            // Reply Form Elements (From the modal)
            const $replyForm = $('#replyForm');
            const $replyAttachments = $('#reply-attachments');
            const $replyFileContainer = $replyAttachments.closest('.mb-3');

            // Create the error message container for the reply form if it doesn't exist
            let $replyErrorDiv = $replyFileContainer.find('.reply-file-error');
            if ($replyFileContainer.length && !$replyErrorDiv.length) {
                $replyFileContainer.append('<div class="reply-file-error text-danger small mt-1"></div>');
                $replyErrorDiv = $replyFileContainer.find('.reply-file-error'); // Re-select the new div
            }
            const $replySubmitBtn = $replyForm.find('button[type="submit"]');


            // ==========================================================
            // === 2. VALIDATION FUNCTIONS ===
            // ==========================================================

            /**
             * Validation for the main New Inquiry form (PDF Only)
             */
            function checkNewInquiryFileValidity() {
                if (!fileInput) return true; // Skip if element not found

                const files = fileInput.files;
                errorDiv.textContent = '';
                selectedFilesDiv.innerHTML = '';

                if (files.length === 0) {
                    submitBtn.disabled = false;
                    return true;
                }

                let isValid = true;
                let invalidFileName = null;
                let fileNames = [];
                const allowedTypes = ['application/pdf'];

                for (let i = 0; i < files.length; i++) {
                    const file = files[i];
                    const fileType = file.type.toLowerCase();
                    const fileName = file.name.toLowerCase();
                    fileNames.push(file.name);

                    // Check MIME type or extension fallback
                    if (!allowedTypes.includes(fileType) && !fileName.endsWith('.pdf')) {
                        invalidFileName = file.name;
                        isValid = false;
                        break;
                    }
                }

                const displayClass = isValid ? 'text-muted' : 'text-danger';
                selectedFilesDiv.innerHTML = `<p class="${displayClass} small">Selected: ${fileNames.join(', ')}</p>`;

                if (!isValid) {
                    const parts = invalidFileName.split('.');
                    const extension = parts.length > 1 ? parts.pop().toUpperCase() : 'Unknown File Type';
                    errorDiv.textContent = `File "${invalidFileName}" is a ${extension} file. Only **PDF** attachments are allowed. Please remove or replace it.`;
                    submitBtn.disabled = true;
                    // fileInput.value = ''; // Optionally clear input
                    return false;
                }

                submitBtn.disabled = false;
                return true;
            }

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

                // *** STRICTLY PDF ONLY ***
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
                    $replyAttachments.val(''); // CLEAR THE FILE INPUT
                    return false;
                }

                $replySubmitBtn.prop('disabled', false);
                return true;
            }

            // ==========================================================
            // === 3. MODAL HANDLERS & EVENT LISTENERS ===
            // ==========================================================

            // New Inquiry Form Submission Handlers
            function showConfirmationModal(event) {
                event.preventDefault();
                if (!checkNewInquiryFileValidity() || !form.checkValidity()) {
                    form.reportValidity();
                    return false;
                }
                confirmationModal.show();
            }

            function handleServerResponse() {
                if (messageStatus === 'success' && messageText && successModal) {
                    document.getElementById('successModalMessage').textContent = messageText;
                    successModal.show();

                    const inquiryTabBtn = document.getElementById('your-inquiries-tab');
                    if (inquiryTabBtn) {
                        new bootstrap.Tab(inquiryTabBtn).show();
                    }
                } else if (messageStatus === 'error' && messageText) {
                    alert('An error occurred: ' + messageText);
                }

                // Clean up the URL
                if (messageStatus) {
                    const url = new URL(window.location.href);
                    url.searchParams.delete('status');
                    url.searchParams.delete('message');
                    window.history.replaceState({}, document.title, url.toString());
                }
            }


            // --- Event Listeners and Initialization for New Inquiry Form ---
            if (form && fileInput && submitBtn) {
                handleServerResponse();
                checkNewInquiryFileValidity();
                fileInput.addEventListener('change', checkNewInquiryFileValidity);
                form.addEventListener('submit', showConfirmationModal);

                if (confirmSubmitBtn) {
                    confirmSubmitBtn.addEventListener('click', () => {
                        confirmationModal.hide();
                        form.removeEventListener('submit', showConfirmationModal);
                        form.submit();
                        setTimeout(() => {
                            form.addEventListener('submit', showConfirmationModal);
                        }, 100);
                    });
                }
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

                // Final check on files before submission (ensures button hasn't been re-enabled)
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

                // Show spinner
                $('#conversation-history').html('<p class="text-center text-muted" id="loading-spinner"><i class="fas fa-spinner fa-spin"></i> Loading conversation...</p>');

                // Fetch data via AJAX
                $.ajax({
                    url: 'fetch_inquiry_data_member.php',
                    method: 'GET',
                    data: {
                        id: inquiryId
                    },
                    success: function(response) {
                        $('#conversation-history').html(response);
                    },
                    error: function(xhr) {
                        $('#conversation-history').html('<p class="text-danger">Error loading inquiry: ' + xhr.responseText + '</p>');
                        console.error("AJAX Error:", xhr.responseText);
                    }
                });
            });
        });
    </script>
    <script>
        // Ensure this script runs after the DOM is fully loaded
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

            // 4. Attach click listener to the body to catch dynamically created buttons
            // We listen on the document/body and delegate the event to elements with the specific class
            document.body.addEventListener('click', function(event) {

                // Check if the clicked element is the PDF viewer button or inside it
                let target = event.target.closest('.manual-pdf-viewer');

                if (target) {
                    event.preventDefault(); // Prevent default link behavior

                    const pdfUrl = target.getAttribute('data-pdf-url');

                    if (pdfUrl) {
                        // 5. Manually close the current (inquiry) modal


                        // 6. Wait for the transition to finish (300ms is standard Bootstrap transition time)
                        setTimeout(() => {
                            // Set the iframe source
                            document.getElementById('pdfIframe').src = pdfUrl;

                            // 7. Open the PDF viewer modal
                            pdfViewerModal.show();
                        }, 300);
                    }
                }
            });

            // 8. Cleanup: Clear the iframe src when the PDF modal is closed
            pdfViewerModalEl.addEventListener('hidden.bs.modal', function() {
                document.getElementById('pdfIframe').src = '';

                // OPTIONAL: Immediately re-open the inquiry modal when the viewer is closed
                // Uncomment the line below if you want the parent modal to reappear
                // inquiryModal.show(); 
            });
        });
    </script>
</body>

</html>