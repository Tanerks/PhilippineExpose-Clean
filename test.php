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

$modal_inquiry = null;
$modal_replies = [];

// ------------------- LOAD MODAL DETAILS (WITH FULL NAME JOIN) -------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['view_inquiry_id'])) {
    $modal_id = $_POST['view_inquiry_id'];

    // 1. Load the selected inquiry (to get the customer's name and details)
    $stmt = $con->prepare("SELECT * FROM all_inquiries_view WHERE inquiry_id = ?");
    $stmt->execute([$modal_id]);
    $modal_inquiry = $stmt->fetch(PDO::FETCH_ASSOC);

    // 2. Load replies and JOIN with user_register_view
    // ASSUMPTION: 'inquiry_replies.sender_id' stores the numeric 'userid' for admin/staff replies, 
    // or a non-numeric value for system/customer messages.
    $replies_sql = "
        SELECT 
            r.sender_id, 
            r.message_text, 
            r.date_sent, 
            urv.full_name AS sender_full_name  -- Alias the fetched name from the user view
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

        // Check if the reply is from a registered user (Admin/Staff)
        if (!empty($reply['sender_full_name'])) {
            $display_name = htmlspecialchars($reply['sender_full_name']);
        }
        // Assume any reply *not* found in user_register_view is the customer's reply or system message.
        // For replies coming from the customer, we use the name from the main inquiry record.
        else {
            $display_name = htmlspecialchars($customer_name);
        }

        // Add the new display_name field to the reply array
        $reply['display_name'] = $display_name;
        $modal_replies[] = $reply;
    }
}
// ----------------------------------------------------------


// ------------------- SEARCH HANDLING ----------------------
$search_term = $_GET['search'] ?? '';
$search_condition = '';
$search_param_value = null;
$pagination_query = '';

if (!empty($search_term)) {
    $search_condition = " WHERE full_name LIKE :search_param OR subject LIKE :search_param ";
    $search_param_value = '%' . $search_term . '%';
    $pagination_query = '&search=' . urlencode($search_term);
}
// ----------------------------------------------------------


// ------------------- PAGINATION CONFIG --------------------
$inquiries_per_page = 10;
$currentPage = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
if ($currentPage < 1) $currentPage = 1;
// ----------------------------------------------------------


// ------------------- MESSAGE HANDLING ---------------------
$message_status = $_GET['status'] ?? null;
$message_text = '';

if (isset($_GET['message'])) {
    $raw_message = urldecode($_GET['message']);
    $message_text = $raw_message;
}
// ----------------------------------------------------------


// ------------------- FETCH INQUIRIES ----------------------
try {
    // 1️⃣ Get total inquiries count
    $count_sql = "SELECT COUNT(inquiry_id) AS total FROM all_inquiries_view " . $search_condition;
    $count_stmt = $con->prepare($count_sql);

    if (!empty($search_term)) {
        $count_stmt->bindParam(':search_param', $search_param_value, PDO::PARAM_STR);
    }

    $count_stmt->execute();
    $total_inquiries = $count_stmt->fetch(PDO::FETCH_ASSOC)['total'];

    $totalPages = ceil($total_inquiries / $inquiries_per_page);
    if ($currentPage > $totalPages && $totalPages > 0) {
        $currentPage = $totalPages;
    }

    $offset = ($currentPage - 1) * $inquiries_per_page;

    // 2️⃣ Get paginated inquiries
    $inquiry_sql = "
        SELECT inquiry_id, subject, full_name, date_sent, status, user_id 
        FROM all_inquiries_view 
        " . $search_condition . "
        ORDER BY date_sent DESC
        LIMIT :limit OFFSET :offset
    ";

    $stmt = $con->prepare($inquiry_sql);

    if (!empty($search_term)) {
        $stmt->bindParam(':search_param', $search_param_value, PDO::PARAM_STR);
    }

    $stmt->bindParam(':limit', $inquiries_per_page, PDO::PARAM_INT);
    $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    $inquiries = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $message_status = 'error';
    $message_text = 'Error fetching inquiries: ' . htmlspecialchars($e->getMessage());
    $inquiries = [];
    $totalPages = 1;
}

// ------------------- HTML START -------------------

// Assuming you have a header file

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
                        <a class="pc-head-link head-link-primary dropdown-toggle arrow-none me-0" data-bs-toggle="dropdown" href="#"
                            role="button" aria-haspopup="false" aria-expanded="false">
                            <?php include "assets/includes/member-profile-picture.php" ?>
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
                            <h5>Customer Inquiries</h5>
                            <div class="float-end">
                                <form method="get" class="d-flex align-items-center">
                                    <div class="input-group input-group-sm">
                                        <input type="text" class="form-control" placeholder="Search Email/Name" name="search" value="<?php echo htmlspecialchars($search_term); ?>">
                                        <button class="btn btn-primary" type="submit">Search</button>
                                        <?php if (!empty($search_term)): ?>
                                            <a href="dashboard-admin-inquiries.php" class="btn btn-secondary btn-sm ms-2">Clear</a>
                                        <?php endif; ?>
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

                                                        <form method="POST" action="inquiry_action_processor.php" style="display:inline;">
                                                            <input type="hidden" name="inquiry_id" value="<?php echo $inquiry['inquiry_id']; ?>">
                                                            <input type="hidden" name="action" value="complete">
                                                            <button type="submit" class="btn btn-sm btn-success" title="Mark as Completed">
                                                                <i class="fas fa-check"></i>
                                                            </button>
                                                        </form>

                                                        <form method="POST" action="inquiry_action_processor.php" style="display:inline;">
                                                            <input type="hidden" name="inquiry_id" value="<?php echo $inquiry['inquiry_id']; ?>">
                                                            <input type="hidden" name="action" value="decline">
                                                            <button type="submit" class="btn btn-sm btn-dark" title="Decline Request">
                                                                <i class="fas fa-ban"></i>
                                                            </button>
                                                        </form>

                                                        <button class="btn btn-sm btn-primary view-inquiry-btn"
                                                            data-id="<?php echo $inquiry['inquiry_id']; ?>"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#inquiryDetailsModal"
                                                            title="View & Reply">
                                                            <i class="fas fa-envelope"></i>
                                                        </button>

                                                        <button class="btn btn-sm btn-danger delete-inquiry-btn"
                                                            data-id="<?php echo $inquiry['inquiry_id']; ?>"
                                                            title="Delete Inquiry">
                                                            <i class="fas fa-trash-alt"></i>
                                                        </button>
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
</body>

</html>