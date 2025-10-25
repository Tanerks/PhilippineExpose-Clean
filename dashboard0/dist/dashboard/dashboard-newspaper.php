<!DOCTYPE html>
<html lang="en">
<!-- [Head] start -->

<head>
    <title> PHILIPPINE EXPOSÉ</title>
    <!-- [Meta] -->
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />

    <meta name="keywords" content="Berry, Dashboard UI Kit, Bootstrap 5, Admin Template, Admin Dashboard, CRM, CMS, Bootstrap Admin Template" />
    <meta name="author" content="CodedThemes" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-SgOJa3DmI69IUzQ2PVdRZhwQ+dy64/BUtbMJw1MZ8t5HZApcHrRKUc4W0kG879m7" crossorigin="anonymous">
    <!-- [Favicon] icon -->
    <link rel="icon" href="../assets/images/icon1.svg" type="image/x-icon" />
    <!-- [Google Font] Family -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" id="main-font-link" />
    <!-- [Tabler Icons] https://tablericons.com -->
    <link rel="stylesheet" href="../assets/fonts/tabler-icons.min.css" />
    <!-- [Material Icons] https://fonts.google.com/icons -->
    <link rel="stylesheet" href="../assets/fonts/material.css" />
    <!-- [Template CSS Files] -->
    <link rel="stylesheet" href="../assets/css/style.css" id="main-style-link" />
    <link rel="stylesheet" href="../assets/css/style-preset.css" id="preset-style-link" />


    <style>
        .table-responsive table {
            /* Target the table inside the responsive container */
            width: 100%;
            border-collapse: collapse;
            /* Collapse internal cell borders */
            border: 1px solid #dee2e6;
            /* Add a border to the entire table */
        }

        th,
        td {
            padding: 8px;
            text-align: left;
        }

        thead th {
            background-color: #f8f9fa;
            border-bottom: 1px solid #dee2e6;
        }

        tfoot th {
            background-color: #f8f9fa;
            border-bottom: 1px solid #dee2e6;
        }

        tbody tr {
            border-bottom: 1px solid #eee;
            /* Light horizontal dividers */
        }

        tbody tr:last-child {
            border-bottom: none;
        }

        .btn {
            border-radius: 20px;
        }

        /* No vertical borders needed as border-collapse is used */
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
            <a href="dashboard.php" class="b-brand">
                <!-- ========   change your logo hear   ============ -->
                <img src="../assets/images/p2.jpg" alt="" class="logo logo-lg" />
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
                    <li class="pc-h-item d-none d-md-inline-flex">
                        <form class="header-search">
                            <i class="ti ti-search icon-search"></i>
                            <input type="search" class="form-control" placeholder="Search here..." />
                            <button class="btn btn-light-secondary btn-search"><i class="ti ti-adjustments-horizontal"></i></button>
                        </form>
                    </li>
                </ul>
            </div>
            <!-- [Mobile Media Block end] -->
            <div class="ms-auto">
                <ul class="list-unstyled">

                    <li class="pc-h-item">
                        <label class="pc-head-link head-link-secondary arrow-none me-0">
                            <input type="checkbox" id="p_dark_mode" class="d-none">
                            <i class="ti ti-sun" id="p_mode_icon"></i>
                        </label>
                    </li>

                    <li class="dropdown pc-h-item">
                        <a class="pc-head-link head-link-secondary dropdown-toggle arrow-none me-0" data-bs-toggle="dropdown" href="#"
                            role="button" aria-haspopup="false" aria-expanded="false">
                            <i class="ti ti-bell"></i>
                        </a>
                        <div class="dropdown-menu dropdown-notification dropdown-menu-end pc-h-dropdown">
                            <div class="dropdown-header">
                                <a href="#!" class="link-primary float-end text-decoration-underline">Mark as all read</a>
                                <h5>All Notification <span class="badge bg-warning rounded-pill ms-1">01</span></h5>
                            </div>
                            <div class="dropdown-header px-0 text-wrap header-notification-scroll position-relative"
                                style="max-height: calc(100vh - 215px)">
                                <div class="list-group list-group-flush w-100">
                                    <div class="list-group-item">
                                        <select class="form-select">
                                            <option value="all">All Notification</option>
                                            <option value="new">New</option>
                                            <option value="unread">Unread</option>
                                            <option value="other">Other</option>
                                        </select>
                                    </div>
                                    <a class="list-group-item list-group-item-action">
                                        <div class="d-flex">
                                            <div class="flex-shrink-0">
                                                <img src="../assets/images/user/avatar-2.jpg" alt="user-image" class="user-avtar" />
                                            </div>
                                            <div class="flex-grow-1 ms-1">
                                                <span class="float-end text-muted">2 min ago</span>
                                                <h5>John Doe</h5>
                                                <p class="text-body fs-6">It is a long established fact that a reader will be distracted </p>
                                                <div class="badge rounded-pill bg-light-danger">Unread</div>
                                                <div class="badge rounded-pill bg-light-warning">New</div>
                                            </div>
                                        </div>
                                    </a>
                                    <a class="list-group-item list-group-item-action">
                                        <div class="d-flex">
                                            <div class="flex-shrink-0">
                                                <div class="user-avtar bg-light-success"><i class="ti ti-building-store"></i></div>
                                            </div>
                                            <div class="flex-grow-1 ms-1">
                                                <span class="float-end text-muted">3 min ago</span>
                                                <h5>Store Verification Done</h5>
                                                <p class="text-body fs-6">We have successfully received your request.</p>
                                                <div class="badge rounded-pill bg-light-danger">Unread</div>
                                            </div>
                                        </div>
                                    </a>
                                    <a class="list-group-item list-group-item-action">
                                        <div class="d-flex">
                                            <div class="flex-shrink-0">
                                                <div class="user-avtar bg-light-primary"><i class="ti ti-mailbox"></i></div>
                                            </div>
                                            <div class="flex-grow-1 ms-1">
                                                <span class="float-end text-muted">5 min ago</span>
                                                <h5>Check Your Mail.</h5>
                                                <p class="text-body fs-6">All done! Now check your inbox as you're in for a sweet treat! </p>
                                                <button class="btn btn-sm btn-primary">Mail <i class="ti ti-brand-telegram"></i></button>
                                            </div>
                                        </div>
                                    </a>
                                    <a class="list-group-item list-group-item-action">
                                        <div class="d-flex">
                                            <div class="flex-shrink-0">
                                                <img src="../assets/images/user/avatar-1.jpg" alt="user-image" class="user-avtar" />
                                            </div>
                                            <div class="flex-grow-1 ms-1">
                                                <span class="float-end text-muted">8 min ago</span>
                                                <h5>John Doe</h5>
                                                <p class="text-body fs-6">Uploaded two file on &nbsp;<strong>21 Jan 2020</strong></p>
                                                <div class="notification-file d-flex p-3 bg-light-secondary rounded">
                                                    <i class="ti ti-arrow-bar-to-down"></i>
                                                    <h5 class="m-0">demo.jpg</h5>
                                                </div>
                                            </div>
                                        </div>
                                    </a>
                                    <a class="list-group-item list-group-item-action">
                                        <div class="d-flex">
                                            <div class="flex-shrink-0">
                                                <img src="../assets/images/user/avatar-3.jpg" alt="user-image" class="user-avtar" />
                                            </div>
                                            <div class="flex-grow-1 ms-1">
                                                <span class="float-end text-muted">10 min ago</span>
                                                <h5>Joseph William</h5>
                                                <p class="text-body fs-6">It is a long established fact that a reader will be distracted </p>
                                                <div class="badge rounded-pill bg-light-success">Confirmation of Account</div>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                            </div>
                            <div class="dropdown-divider"></div>
                            <div class="text-center py-2">
                                <a href="#!" class="link-primary">Mark as all read</a>
                            </div>
                        </div>
                    </li>

                    <li class="dropdown pc-h-item header-user-profile">
                        <a class="pc-head-link head-link-primary dropdown-toggle arrow-none me-0" data-bs-toggle="dropdown" href="#"
                            role="button" aria-haspopup="false" aria-expanded="false">
                            <img src="../assets/images/user/avatar-2.jpg" alt="user-image" class="user-avtar" />
                            <span>
                                <i class="ti ti-settings"></i>
                            </span>
                        </a>
                        <div class="dropdown-menu dropdown-user-profile dropdown-menu-end pc-h-dropdown">
                            <div class="dropdown-header">
                                <h4>Good Morning, <span class="small text-muted"> John Doe</span></h4>
                                <p class="text-muted">Project Admin</p>
                                <form class="header-search">
                                    <i class="ti ti-search icon-search"></i>
                                    <input type="search" class="form-control" placeholder="Search profile options" />
                                </form>
                                <hr />
                                <div class="profile-notification-scroll position-relative" style="max-height: calc(100vh - 280px)">
                                    <div class="upgradeplan-block bg-light-warning rounded">
                                        <h4>Explore full code</h4>
                                        <p class="text-muted">Buy now to get full access of code files</p>
                                        <a href="https://codedthemes.com/item/berry-bootstrap-5-admin-template/" target="_blank"
                                            class="btn btn-warning">Buy Now</a>
                                    </div>
                                    <hr />
                                    <div class="settings-block bg-light-primary rounded">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" role="switch" id="flexSwitchCheckDefault" />
                                            <label class="form-check-label" for="flexSwitchCheckDefault">Start DND Mode</label>
                                        </div>
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" role="switch" id="flexSwitchCheckChecked" checked />
                                            <label class="form-check-label" for="flexSwitchCheckChecked">Allow Notifications</label>
                                        </div>
                                    </div>
                                    <hr />
                                    <a href="#" class="dropdown-item">
                                        <i class="ti ti-settings"></i>
                                        <span>Account Settings</span>
                                    </a>
                                    <a href="#" class="dropdown-item">
                                        <i class="ti ti-user"></i>
                                        <span>Social Profile</span>
                                    </a>
                                    <a href="../pages/login-v3.html" class="dropdown-item">
                                        <i class="ti ti-logout"></i>
                                        <span>Logout</span>
                                    </a>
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
                <a href="dashboard.php" class="b-brand">
                    <!-- ========   Change your logo from here   ============ -->
                    <img src="../assets/images/logo-dark.svg" alt="" class="logo logo-lg" />
                </a>
            </div>
            <div class="navbar-content">
                <ul class="pc-navbar">
                    <li class="pc-item pc-caption">
                        <label>Dashboard</label>
                        <i class="ti ti-dashboard"></i>
                    </li>
                    <li class="pc-item">
                        <a href="dashboard.php" class="pc-link"><span class="pc-micon"><i class="ti ti-dashboard"></i></span><span
                                class="pc-mtext">Dashboard</span></a>
                    </li>

                    <li class="pc-item pc-caption">
                        <label>Online Newspaper</label>
                        <i class="ti ti-newspaper"></i>
                    </li>
                    <li class="pc-item">
                        <a href="dashboard-newspaper.php" class="pc-link"><span class="pc-micon"><i class="ti ti-news"></i></span><span
                                class="pc-mtext">Newspaper</span></a>
                    </li>
                    <li class="pc-item">
                        <a href="../dashboard/dashboard.php" class="pc-link"><span class="pc-micon"><i class="ti ti-file"></i></span><span
                                class="pc-mtext">Legal Notice</span></a>
                    </li>

                    <li class="pc-item pc-caption">
                        <label>Transaction</label>
                        <i class="ti ti-currency-dollar"></i>
                    </li>
                    <li class="pc-item">
                        <a href="#" class="pc-link"><span class="pc-micon"><i
                                    class="ti ti-credit-card"></i></span><span class="pc-mtext">Payment</span></a>
                    </li>
                    <li class="pc-item">
                        <a href="#" class="pc-link"><span class="pc-micon"><i class="ti ti-help"></i></span><span class="pc-mtext">Inquiries</span></a>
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
                    <li class="pc-item"><a href="../other/sample-page.html" class="pc-link"><span class="pc-micon"><i
                                    class="ti ti-lifebuoy"></i></span><span class="pc-mtext">Help & Support</span></a></li>
                    <li class="pc-item"><a href="https://codedthemes.gitbook.io/berry-bootstrap/" target="_blank" class="pc-link"><span
                                class="pc-micon"><i class="ti ti-settings"></i></span><span class="pc-mtext">Setting</span></a></li>
                    <li class="pc-item"><a href="https://codedthemes.gitbook.io/berry-bootstrap/" target="_blank" class="pc-link"><span
                                class="pc-micon"><i class="ti ti-logout"></i></span><span class="pc-mtext">Logout</span></a></li>
                </ul>

            </div>
        </div>
    </nav>
    <!-- [ Sidebar Menu ] end -->



    <!-- [ Main Content ] start -->
    <div class="pc-container">
        <div class="pc-content">
            <div class="row">
                <!-- [ sample-page ] start -->




                <div class="row" style="height: 85vh;">
                    <div class="col-xl-4 col-md-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-12">
                                        <h2>Online Newspaper List</h2>
                                        <div class="table-responsive table-primary">
                                            <div class="d-flex justify-content-between align-items-center mb-4">
                                                <div class="d-flex align-items-center">
                                                    <label for="searchInput" class="form-label small visually-hidden">Search:</label>
                                                    <input type="date" id="searchInput" class="form-control form-control-sm mr-2" placeholder="Search..." style="margin-right:100px;">
                                                    <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#addPagesModal" style="border-radius: 10px;">Add News</button>
                                                </div>
                                            </div>
                                            <table class="table bg-light-primary table-bordered table-hover">
                                                <thead>
                                                    <tr>
                                                        <th>Published Date</th>
                                                        <th>Upload Date</th>
                                                        <th>Actions</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    require_once "../../../assets/includes/database.php";

                                                    $limit = 5;
                                                    $page = isset($_GET['page']) ? intval($_GET['page']) : 1;
                                                    $start = ($page - 1) * $limit;

                                                    $sql_count = "SELECT COUNT(*) FROM newspaper";
                                                    $stmt_count = $con->prepare($sql_count);
                                                    $stmt_count->execute();
                                                    $total_records = $stmt_count->fetchColumn();
                                                    $total_pages = ceil($total_records / $limit);

                                                    $sql = "SELECT newspaper_id, publish_date, created_date FROM newspaper ORDER BY publish_date DESC LIMIT :start, :limit";
                                                    $stmt = $con->prepare($sql);
                                                    $stmt->bindParam(':start', $start, PDO::PARAM_INT);
                                                    $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
                                                    $stmt->execute();
                                                    $strtable = "";
                                                    while ($row = $stmt->fetch()) {
                                                        $timestamp_publish = strtotime($row['publish_date']);
                                                        $formattedPublishDate = date("F j, Y", $timestamp_publish);
                                                        $strtable .= "<tr><td>" . htmlspecialchars($formattedPublishDate) . "</td>";
                                                        $timestamp_created = strtotime($row['created_date']);
                                                        $formattedCreatedDate = date("F j, Y", $timestamp_created);
                                                        $strtable .= "<td>" . htmlspecialchars($formattedCreatedDate) . "</td>";
                                                        $strtable .= "<td><div class='d-flex'>";
                                                        // Corrected Edit Link
                                                        $strtable .= "<a href='newspaper_process.php?editnews=1&editnewsid=" . md5($row['newspaper_id']) . "' class='btn btn-sm btn-primary mr-1' style='margin-right: 10px;' >Edit</a>";
                                                        // Corrected Delete Link with publish_date
                                                        $strtable .= "<a href='newspaper_process.php?delete_newspaper=1&actualid=" . $row['newspaper_id'] . "&publish_date=" . urlencode($row['publish_date']) . "' class='btn btn-sm btn-danger' onclick=\"return confirm('Are you sure you want to delete this newspaper?');\">Delete</a>";
                                                        $strtable .= "</div></td></tr>";
                                                    }
                                                    echo $strtable;
                                                    ?>
                                                </tbody>
                                                <tfoot>
                                                    <tr>
                                                        <td colspan="3">
                                                            <nav aria-label="Page navigation">
                                                                <ul class="pagination justify-content-center">
                                                                    <?php if ($page > 1): ?>
                                                                        <li class="page-item"><a class="page-link" href="?page=<?php echo ($page - 1); ?>" aria-label="Previous"><span aria-hidden="true">&laquo;</span></a></li>
                                                                    <?php endif; ?>
                                                                    <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                                                                        <li class="page-item <?php echo ($i == $page) ? 'active' : ''; ?>"><a class="page-link" href="?page=<?php echo $i; ?>"><?php echo $i; ?></a></li>
                                                                    <?php endfor; ?>
                                                                    <?php if ($page < $total_pages): ?>
                                                                        <li class="page-item"><a class="page-link" href="?page=<?php echo ($page + 1); ?>" aria-label="Next"><span aria-hidden="true">&raquo;</span></a></li>
                                                                    <?php endif; ?>
                                                                </ul>
                                                            </nav>
                                                        </td>
                                                    </tr>
                                                </tfoot>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal fade" id="addPagesModal" tabindex="-1" aria-labelledby="addPagesModalLabel" aria-hidden="true">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="addPagesModalLabel">Add Latest News, Pages & Legal Notices</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <form action="../dashboard/newspaper_process.php" method="POST" enctype="multipart/form-data">
                                            <div class="mb-3">
                                                <label for="publish_date" class="form-label">Publish Date</label>
                                                <input type="date" class="form-control" id="publish_date" name="publish_date" required>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <h6 class="mb-3">Latest News</h6>
                                                    <div class="mb-3">
                                                        <label for="latest_news1" class="form-label">Latest News 1</label>
                                                        <input type="file" class="form-control" id="latest_news1" name="latest_news1">
                                                    </div>
                                                    <div class="mb-3">
                                                        <label for="other_news1" class="form-label">Other News 1</label>
                                                        <input type="file" class="form-control" id="other_news1" name="other_news1">
                                                    </div>
                                                    <div class="mb-3">
                                                        <label for="other_news2" class="form-label">Other News 2</label>
                                                        <input type="file" class="form-control" id="other_news2" name="other_news2">
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <h6 class="mb-3">Pages</h6>
                                                    <?php for ($i = 1; $i <= 8; $i++): ?>
                                                        <div class="mb-3">
                                                            <label for="page<?php echo $i; ?>" class="form-label">Page <?php echo $i; ?></label>
                                                            <input type="file" class="form-control" id="page<?php echo $i; ?>" name="page<?php echo $i; ?>">
                                                        </div>
                                                    <?php endfor; ?>
                                                </div>
                                                <div class="col-md-4">
                                                    <h6 class="mb-3">Legal Notices</h6>
                                                    <div id="legalNoticesContainer">
                                                        <div class="mb-3">
                                                            <label for="legal_notice_1" class="form-label">Legal Notice 1</label>
                                                            <input type="file" class="form-control" id="legal_notice_1" name="legal_notice[]">
                                                        </div>
                                                    </div>
                                                    <button type="button" class="btn btn-sm btn-outline-secondary" id="addLegalNotice">Add More</button>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                <button type="submit" class="btn btn-primary" name="add_newspaper">Add News</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <script>
                            document.addEventListener('DOMContentLoaded', function() {
                                const legalNoticesContainer = document.getElementById('legalNoticesContainer');
                                const addLegalNoticeButton = document.getElementById('addLegalNotice');
                                let legalNoticeCount = 1;

                                addLegalNoticeButton.addEventListener('click', function() {
                                    legalNoticeCount++;
                                    const newLegalNoticeDiv = document.createElement('div');
                                    newLegalNoticeDiv.classList.add('mb-3');
                                    newLegalNoticeDiv.innerHTML = `
                        <label for="legal_notice_${legalNoticeCount}" class="form-label">Legal Notice ${legalNoticeCount}</label>
                        <input type="file" class="form-control" id="legal_notice_${legalNoticeCount}" name="legal_notice[]">
                    `;
                                    legalNoticesContainer.appendChild(newLegalNoticeDiv);
                                });
                            });
                        </script>
                    </div>

                    <div class="col-xl-8 col-md-12">
                        <div class="d-flex justify-content-between align-items-center ">
                            <div>
                                <label for="yearFilter" class="form-label">Select Year:</label>
                                <select class="form-select" id="yearFilter" style="width: 200px;">
                                    <?php
                                    $currentYear = date('Y');
                                    $startYear = 1995;

                                    for ($year = $currentYear; $year >= $startYear; $year--) {
                                        echo '<option value="' . $year . '">' . $year . '</option>';
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="card bg-light-secondary dashnum-card text-black overflow-hidden" style="width: 150px;text-align:center;">
                                <div class="card-body text-center">
                                    <h5 class="card-title">Total Newspapers</h5>
                                    <p class="card-text" id="total-newspapers">
                                        <?php
                                        require_once "../../../assets/includes/database.php";
                                        $sql_count = "SELECT COUNT(*) FROM newspaper";
                                        $stmt_count = $con->prepare($sql_count);
                                        $stmt_count->execute();
                                        $total_records = $stmt_count->fetchColumn();
                                        echo $total_records;
                                        ?>
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="card bg-light-primary dashnum-card text-white overflow-hidden">
                            <span class="round small"></span>
                            <span class="round big"></span>
                            <div class="card-body">
                                <div class="row">

                                    <div class="col-auto">
                                    </div>
                                </div>
                                <div class="tab-content" id="month-tab-tabContent">
                                    <div class="tab-pane fade show active" id="monthly-chart-container" role="tabpanel" aria-labelledby="monthly-tab" tabindex="0">
                                        <canvas id="monthly-chart" style="width:100%; max-height: 300px;"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
                    <script>
                        // Your existing JavaScript code here (it should still work)
                        const monthNames = ["January", "February", "March", "April", "May", "June",
                            "July", "August", "September", "October", "November", "December"
                        ];

                        const monthlyChartCtx = document.getElementById('monthly-chart').getContext('2d');
                        let monthlyChart;
                        const yearFilter = document.getElementById('yearFilter');
                        const currentYear = new Date().getFullYear();

                        async function fetchDataAndCreateMonthlyChart(year) {
                            try {
                                const response = await fetch(`newspaperdata.php?year=${year}`);
                                if (!response.ok) {
                                    throw new Error(`HTTP error! status: ${response.status}`);
                                }
                                const data = await response.json();

                                const labels = data.map(item => {
                                    const parts = item.publish_month.split('-');
                                    const monthIndex = parseInt(parts[1]) - 1;
                                    return monthNames[monthIndex];
                                });
                                const publishData = data.map(item => parseInt(item.count));

                                if (monthlyChart) {
                                    monthlyChart.destroy();
                                }

                                monthlyChart = new Chart(monthlyChartCtx, {
                                    type: 'line',
                                    data: {
                                        labels: labels,
                                        datasets: [{
                                            label: 'Published Newspaper',
                                            data: publishData,
                                            backgroundColor: 'rgba(102, 166, 54, 0.6)',
                                            borderColor: 'rgba(102, 166, 54, 1)',
                                            borderWidth: 2,
                                            fill: false,
                                            pointRadius: 5,
                                            pointHoverRadius: 8,
                                        }]
                                    },
                                    options: {
                                        responsive: true,
                                        plugins: {
                                            title: {
                                                display: true,
                                                text: 'Newspapers Published in ' + year,
                                                font: {
                                                    size: 16
                                                }
                                            },
                                            legend: {
                                                position: 'bottom',
                                                display: false
                                            }
                                        },
                                        scales: {
                                            y: {
                                                beginAtZero: true,
                                                precision: 0,
                                                ticks: {
                                                    stepSize: 1
                                                }
                                            },
                                            x: {
                                                position: 'bottom',
                                                ticks: {
                                                    autoSkip: false,
                                                    maxRotation: 45
                                                }
                                            }
                                        },
                                        elements: {
                                            line: {
                                                tension: 0.4
                                            }
                                        }
                                    }
                                });

                            } catch (error) {
                                console.error('Error fetching or processing data for chart:', error);
                            }
                        }

                        fetchDataAndCreateMonthlyChart(currentYear);

                        yearFilter.addEventListener('change', function() {
                            const selectedYear = this.value;
                            fetchDataAndCreateMonthlyChart(selectedYear);
                        });

                        document.addEventListener('DOMContentLoaded', function() {
                            const legalNoticesContainer = document.getElementById('legalNoticesContainer');
                            const addLegalNoticeButton = document.getElementById('addLegalNotice');
                            let legalNoticeCount = 1;

                            addLegalNoticeButton.addEventListener('click', function() {
                                legalNoticeCount++;
                                const newLegalNoticeDiv = document.createElement('div');
                                newLegalNoticeDiv.classList.add('mb-3');
                                newLegalNoticeDiv.innerHTML = `
                        <label for="legal_notice_${legalNoticeCount}" class="form-label">Legal Notice ${legalNoticeCount}</label>
                        <input type="file" class="form-control" id="legal_notice_${legalNoticeCount}" name="legal_notice[]" multiple>
                    `;
                                legalNoticesContainer.appendChild(newLegalNoticeDiv);
                            });

                            // Make the initial legal notice field also support multiple uploads
                            const initialLegalNotice = document.querySelector('#legalNoticesContainer input[type="file"]');
                            if (initialLegalNotice) {
                                initialLegalNotice.setAttribute('multiple', '');
                            }
                        });
                        document.addEventListener('DOMContentLoaded', function() {
                            const publishDateInput = document.getElementById('publish_date');
                            const availabilityMessage = document.createElement('div');
                            availabilityMessage.classList.add('form-text');
                            publishDateInput.parentNode.appendChild(availabilityMessage);
                            const addNewsButton = document.querySelector('button[name="add_newspaper"]');

                            function checkDateAvailability(selectedDate) {
                                if (selectedDate) {
                                    fetch('check_date_availability.php?publish_date=' + selectedDate)
                                        .then(response => response.text())
                                        .then(data => {
                                            if (data === 'unavailable') {
                                                availabilityMessage.textContent = 'This date is already taken.';
                                                availabilityMessage.classList.add('text-danger');
                                                availabilityMessage.classList.remove('text-success');
                                                addNewsButton.disabled = true; // Disable the button
                                            } else if (data === 'available') {
                                                availabilityMessage.textContent = 'This date is available.';
                                                availabilityMessage.classList.add('text-success');
                                                availabilityMessage.classList.remove('text-danger');
                                                addNewsButton.disabled = false; // Enable the button
                                            } else if (data === 'invalid_date_format') {
                                                availabilityMessage.textContent = 'Invalid date format.';
                                                availabilityMessage.classList.add('text-danger');
                                                availabilityMessage.classList.remove('text-success');
                                                addNewsButton.disabled = true; // Disable on invalid format
                                            } else {
                                                availabilityMessage.textContent = 'Error checking availability.';
                                                availabilityMessage.classList.add('text-danger');
                                                availabilityMessage.classList.remove('text-success');
                                                addNewsButton.disabled = true; // Disable on error
                                            }
                                        })
                                        .catch(error => {
                                            console.error('Error checking date availability:', error);
                                            availabilityMessage.textContent = 'Error checking availability.';
                                            availabilityMessage.classList.add('text-danger');
                                            availabilityMessage.classList.remove('text-success');
                                            addNewsButton.disabled = true; // Disable on fetch error
                                        });
                                } else {
                                    availabilityMessage.textContent = '';
                                    addNewsButton.disabled = false; // Enable if no date is selected
                                }
                            }

                            publishDateInput.addEventListener('change', function() {
                                const selectedDate = this.value;
                                checkDateAvailability(selectedDate);
                            });

                            const modal = new bootstrap.Modal(document.getElementById('addPagesModal'));
                            modal._element.addEventListener('show.bs.modal', function() {
                                const existingAlert = this.querySelector('.modal-body .form-text');
                                if (existingAlert) {
                                    existingAlert.remove();
                                    publishDateInput.parentNode.appendChild(availabilityMessage);
                                    availabilityMessage.textContent = '';
                                }
                                publishDateInput.value = '';
                                addNewsButton.disabled = false; // Ensure button is enabled when modal is shown
                            });
                        });
                        document.addEventListener('DOMContentLoaded', function() {
                            const searchInput = document.getElementById('searchInput');
                            const newspaperTableBody = document.querySelector('.table tbody'); // Get the table body

                            searchInput.addEventListener('change', function() {
                                const selectedDate = this.value;

                                // Make an AJAX request to fetch filtered data
                                fetch(`filter_date.php?publish_date=${selectedDate}`)
                                    .then(response => response.text())
                                    .then(data => {
                                        // Update the table body with the received data
                                        newspaperTableBody.innerHTML = data;
                                    })
                                    .catch(error => {
                                        console.error('Error fetching filtered newspapers:', error);
                                        newspaperTableBody.innerHTML = '<tr><td colspan="3">Error fetching data.</td></tr>';
                                    });
                            });
                        });
                    </script>

                    <!-- [ Main Content ] end -->
                    <footer class="pc-footer">
                        <div class="footer-wrapper container-fluid">
                            <div class="row">
                                <div class="col my-1">
                                    <p class="m-0">Copyright &copy; PHILIPPINE EXPOSÉ</p>
                                </div>

                            </div>
                        </div>
                    </footer>
                    <!-- Required Js -->
                    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js" integrity="sha384-k6d4wzSIapyDyv1kpU366/PK5hCdSbCRGRCMv+eplOQJWyd1fbcAu9OCUj5zNLiq" crossorigin="anonymous"></script>
                    <script src="../assets/js/plugins/popper.min.js"></script>
                    <script src="../assets/js/plugins/simplebar.min.js"></script>
                    <script src="../assets/js/plugins/bootstrap.min.js"></script>
                    <script src="../assets/js/config.js"></script>
                    <script src="../assets/js/pcoded.js"></script>
                    <script src="../assets/js/layoutTheme.js"></script>





                    <!-- [Page Specific JS] end -->
</body>
<!-- [Body] end -->

</html>