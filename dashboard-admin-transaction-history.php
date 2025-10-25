<?php
session_start();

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
    header("Location: access_denied.php"); // Replace with your desired page
    exit();
}

require 'assets/includes/database.php';
require_once "assets/includes/update_last_activity.php";

// --- PAGINATION LOGIC START ---

// 1. Configuration
$records_per_page = 10;

// 2. Get the current page number from the URL query string, defaulting to 1
// We use (int) to ensure the value is treated as an integer for security
$current_page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
$current_page = max(1, $current_page); // Ensure page number is at least 1

// 3. Calculate the offset for the SQL LIMIT clause
$offset = ($current_page - 1) * $records_per_page;

try {
    // a) Get the total number of records (for calculating total pages)
    $sqlCount = "SELECT COUNT(*) FROM payments";
    $stmtCount = $con->prepare($sqlCount);
    $stmtCount->execute();
    $total_records = $stmtCount->fetchColumn();

    // Calculate total pages
    $total_pages = ceil($total_records / $records_per_page);

    // Ensure current page doesn't exceed total pages
    if ($current_page > $total_pages && $total_pages > 0) {
        $current_page = $total_pages;
        $offset = ($current_page - 1) * $records_per_page;
    } elseif ($total_pages === 0) {
        $total_pages = 1; // Handle case where there are no records
    }

    // b) Fetch only the records for the current page
    // Use LIMIT and OFFSET with prepared statements for safety and pagination
    $sqlPayments = "SELECT payer_name, subject, amount, payment_method, payment_date FROM payments ORDER BY payment_date DESC LIMIT :limit OFFSET :offset";
    $stmtPayments = $con->prepare($sqlPayments);

    // Bind parameters as integers
    $stmtPayments->bindParam(':limit', $records_per_page, PDO::PARAM_INT);
    $stmtPayments->bindParam(':offset', $offset, PDO::PARAM_INT);

    $stmtPayments->execute();
    $payments = $stmtPayments->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // In a real application, log the error and display a generic message
    // echo "Database Error: " . $e->getMessage(); 
    $payments = []; // Initialize as an empty array to prevent errors
    $total_pages = 1;
    $total_records = 0;
}

// --- PAGINATION LOGIC END ---

// Now the rest of your dashboard-member.php content can go here,
// and you can use the $userId variable.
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
</head>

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
    <div class="pc-container">
        <div class="pc-content">
            <div class="page-header">
                <div class="page-block">
                    <div class="row align-items-center">
                        <div class="col-md-12">

                            <ul class="breadcrumb">
                                <li class="breadcrumb-item"><a href="dashboard-admin.php">Dashboard</a></li>
                                <li class="breadcrumb-item">Transaction History</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="container mt-5">
                <div class="card">
                    <div class="card-header">
                        <h5>All User Payments</h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover bg-white">
                                <thead class="table-dark">
                                    <tr>
                                        <th>Payer Name</th>
                                        <th>Subject</th>
                                        <th>Amount</th>
                                        <th>Payment Method</th>
                                        <th>Payment Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($payments)): ?>
                                        <?php foreach ($payments as $payment): ?>
                                            <tr>
                                                <td><?php echo htmlspecialchars($payment['payer_name']); ?></td>
                                                <td><?php echo htmlspecialchars($payment['subject']); ?></td>
                                                <td><?php echo htmlspecialchars($payment['amount']); ?></td>
                                                <td><?php echo htmlspecialchars($payment['payment_method']); ?></td>
                                                <td><?php echo htmlspecialchars($payment['payment_date']); ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="5" class="text-center">No payments found.</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>

                        <nav class="p-3">
                            <p class="text-center text-muted">Showing page <?php echo $current_page; ?> of <?php echo $total_pages; ?> (Total records: <?php echo $total_records; ?>)</p>
                            <ul class="pagination justify-content-center">
                                <?php if ($current_page > 1): ?>
                                    <li class="page-item">
                                        <a class="page-link" href="?page=<?php echo $current_page - 1; ?>">Previous</a>
                                    </li>
                                <?php else: ?>
                                    <li class="page-item disabled">
                                        <span class="page-link">Previous</span>
                                    </li>
                                <?php endif; ?>

                                <?php
                                // Logic to show a limited number of pages (e.g., current page, 2 before, 2 after)
                                $start_page = max(1, $current_page - 2);
                                $end_page = min($total_pages, $current_page + 2);

                                // Adjust for start
                                if ($start_page > 1) {
                                    echo '<li class="page-item"><a class="page-link" href="?page=1">1</a></li>';
                                    if ($start_page > 2) {
                                        echo '<li class="page-item disabled"><span class="page-link">...</span></li>';
                                    }
                                }

                                for ($i = $start_page; $i <= $end_page; $i++):
                                ?>
                                    <li class="page-item <?php echo ($i == $current_page) ? 'active' : ''; ?>">
                                        <a class="page-link" href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                                    </li>
                                <?php endfor; ?>

                                <?php
                                // Adjust for end
                                if ($end_page < $total_pages) {
                                    if ($end_page < $total_pages - 1) {
                                        echo '<li class="page-item disabled"><span class="page-link">...</span></li>';
                                    }
                                    echo '<li class="page-item"><a class="page-link" href="?page=' . $total_pages . '">' . $total_pages . '</a></li>';
                                }
                                ?>

                                <?php if ($current_page < $total_pages): ?>
                                    <li class="page-item">
                                        <a class="page-link" href="?page=<?php echo $current_page + 1; ?>">Next</a>
                                    </li>
                                <?php else: ?>
                                    <li class="page-item disabled">
                                        <span class="page-link">Next</span>
                                    </li>
                                <?php endif; ?>
                            </ul>
                        </nav>
                    </div>
                </div>
            </div>
        </div>


    </div>


    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx = document.getElementById('legalNoticesChart').getContext('2d');
        const yearSelect = document.getElementById('yearSelect');
        const totalNoticesElement = document.getElementById('totalNotices');
        let legalNoticesChart;

        function fetchLegalNoticeData(year) {
            fetch(`get_legal_notices_data.php?year=${year}`)
                .then(response => response.json())
                .then(data => {
                    if (legalNoticesChart) {
                        legalNoticesChart.destroy();
                    }

                    const monthNames = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
                    const formattedLabels = data.labels.map(ym => {
                        const [y, month] = ym.split('-');
                        return monthNames[parseInt(month) - 1];
                    });

                    const totalCount = data.counts.reduce((sum, count) => sum + count, 0);
                    totalNoticesElement.textContent = `Total Legal Notices : ${totalCount} `;

                    legalNoticesChart = new Chart(ctx, {
                        type: 'bar',
                        data: {
                            labels: formattedLabels,
                            datasets: [{
                                label: `Number of Legal Notices - ${year}`,
                                data: data.counts,
                                backgroundColor: 'rgba(54, 162, 235, 0.8)',
                                borderColor: 'rgba(54, 162, 235, 1)',
                                borderWidth: 1
                            }]
                        },
                        options: {
                            scales: {
                                y: {
                                    beginAtZero: true,
                                    title: {
                                        display: true,
                                        text: 'Number of Notices'
                                    }
                                },
                                x: {
                                    title: {
                                        display: true,
                                        text: 'Month'
                                    }
                                }
                            }
                        }
                    });
                })
                .catch(error => {
                    console.error('Error fetching legal notice data:', error);
                });
        }

        // Fetch data and render the chart on initial load (for the current year)
        // Check if elements exist before calling functions
        if (yearSelect) {
            fetchLegalNoticeData(yearSelect.value);
            // Event listener for year selection change
            yearSelect.addEventListener('change', function() {
                fetchLegalNoticeData(this.value);
            });
        }
    </script>
    <?php include "footer.php" ?>
    <script src="dashboard0/dist/assets/js/plugins/popper.min.js"></script>
    <script src="dashboard0/dist/assets/js/plugins/simplebar.min.js"></script>
    <script src="dashboard0/dist/assets/js/plugins/bootstrap.min.js"></script>
    <script src="dashboard0/dist/assets/js/config.js"></script>
    <script src="dashboard0/dist/assets/js/pcoded.js"></script>
    <script src="dashboard0/dist/assets/js/layoutTheme.js"></script>


    <script src="dashboard0/dist/assets/js/plugins/apexcharts.min.js"></script>
    <script src="dashboard0/dist/assets/js/pages/dashboard-default.js"></script>
    <script>
        function signOutAndSubmit() {
            const auth2 = gapi.auth2.getAuthInstance();
            if (auth2) {
                auth2.signOut().then(() => {
                    console.log('User signed out of Google.');
                    document.getElementById('logoutForm').submit(); // Submit the form after Google sign-out
                }).catch((error) => {
                    console.error('Error signing out of Google:', error);
                    document.getElementById('logoutForm').submit(); // Submit the form even if Google sign-out fails
                });
            } else {
                console.log('Google Auth instance not initialized.');
                document.getElementById('logoutForm').submit(); // Submit the form if Google Auth is not initialized
            }
        }

        function onLoad() {
            gapi.load('auth2', () => {
                gapi.auth2.init({
                    client_id: '1013224873425-2t7op3mg1ja4sc3sdnb7gre5kfndh7vu.apps.googleusercontent.com'
                }); // Replace with your actual client ID
            });
        }

        document.addEventListener('DOMContentLoaded', onLoad);

        function handleLogout(event) {
            event.preventDefault(); // Prevent the default form submission
            signOutAndSubmit(); // Call our combined function
        }
    </script>

</body>

</html>