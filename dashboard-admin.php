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
    // For example, to an admin dashboard or an access denied page
    header("Location: access_denied.php"); // Replace with your desired page
    exit();
}
require 'assets/includes/database.php';
require_once "assets/includes/update_last_activity.php";
// At the top of your dashboard page after session start:
// Count total registered users
$stmtTotalUsers =  $con->query("SELECT COUNT(*) FROM user_register_view where account_active = 1");
$totalUsers = $stmtTotalUsers->fetchColumn();


// Count online users (last activity within 5 minutes)
$stmtOnlineUsers = $con->query("SELECT COUNT(*) FROM online_users_view ");
$stmtOnlineUsers->execute();
$onlineUsers = $stmtOnlineUsers->fetchColumn();

// **NEW PURE PHP LOGIC FOR ONLINE USERS LIST**
// Fetch the list of online users to display in the modal
$stmtOnlineUsersList = $con->query("SELECT full_name FROM online_users_view ");;
$stmtOnlineUsersList->execute();
$onlineUsersArray = $stmtOnlineUsersList->fetchAll(PDO::FETCH_ASSOC);


$selectedYear = isset($_GET['year']) ? $_GET['year'] : date('Y');

// Prepare SQL query to get monthly totals for each payment method
$sql = "SELECT
            MONTH(payment_date) AS month,
            SUM(CASE WHEN payment_method = 'paypal' THEN amount ELSE 0 END) AS paypal_total,
            SUM(CASE WHEN payment_method = 'gcash' THEN amount ELSE 0 END) AS gcash_total,
            SUM(CASE WHEN payment_method = 'banktransfer' THEN amount ELSE 0 END) AS bank_total
        FROM payments
        WHERE YEAR(payment_date) = :year
        GROUP BY MONTH(payment_date)
        ORDER BY MONTH(payment_date)";

$stmt = $con->prepare($sql);
$stmt->execute(['year' => $selectedYear]);

$monthlyData = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Initialize arrays for Chart.js
$months = array_fill(1, 12, 0); // Initialize with 12 months, starting from 1
$paypalData = $gcashData = $bankData = array_fill(1, 12, 0);

foreach ($monthlyData as $row) {
    $month = (int) $row['month'];
    $paypalData[$month] = $row['paypal_total'];
    $gcashData[$month] = $row['gcash_total'];
    $bankData[$month] = $row['bank_total'];
}

// Re-index arrays to be 0-based for JavaScript
$paypalData = array_values($paypalData);
$gcashData = array_values($gcashData);
$bankData = array_values($bankData);

// Calculate total for each payment method for the selected year
$totalPaypal = array_sum($paypalData);
$totalGcash = array_sum($gcashData);
$totalBank = array_sum($bankData);

$totalPayments = $totalPaypal + $totalGcash + $totalBank;

// Get a list of years from the database for the dropdown
$yearsStmt = $con->query("SELECT DISTINCT YEAR(payment_date) AS year FROM payments ORDER BY year DESC");
$years = $yearsStmt->fetchAll(PDO::FETCH_COLUMN);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <title> PHILIPPINE EXPOSÉ</title>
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
                    <li class="pc-item nav-link active">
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
            <div class="container mt-5">
                <div class="card">
                    <div class="card-body">
                        <div class="welcome-card d-flex align-items-center">
                            <div class="me-3">
                                <img src="<?php echo htmlspecialchars($profile_picture_path); ?>" alt="" class="rounded-circle" style="height: 100px; width: 100px; object-fit: cover;" />
                            </div>
                            <div>
                                <p class="welcome-text mb-0" style="font-size:30px">Welcome,</p>
                                <h5 class="full-name mb-0" style="font-size:30px">
                                    <?php
                                    if ($user) {
                                        $firstName = htmlspecialchars(trim($user['first_name']));
                                        $middleName = htmlspecialchars(trim($user['middle_name']));
                                        $lastName = htmlspecialchars(trim($user['last_name']));
                                        echo $firstName . (empty($middleName) ? '' : ' ' . $middleName) . ' ' . $lastName;
                                    } else {
                                        echo "User data not found.";
                                    }
                                    ?>
                                </h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row px-3">
            <div class="pc-content">
                <div class="row">
                    <div class="col-md-6">
                        <div class="card text-center">
                            <div class="card-body">
                                <h5 class="card-title">Registered Users</h5>
                                <p class="display-4"><?php echo $totalUsers; ?></p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card text-center">
                            <div class="card-body">
                                <h5 class="card-title">Online Users</h5>
                                <p class="display-4 text-success"><?php echo $onlineUsers; ?></p>
                                <button type="button" class="btn btn-primary mt-2" data-bs-toggle="modal" data-bs-target="#onlineUsersModal">
                                    View Online Users
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row px-3">
            <div class="col-md-6">
                <div class="card mt-4 p-3">
                    <div class="card-header">
                        <h6 id="totalNotices"></h6>
                        Legal Notices Per Month and Year
                        <label for="yearSelect" class="form-label">Select Year:</label>
                        <select class="form-select" id="yearSelect">
                            <?php
                            $startYear = 1995;
                            $currentYear = date('Y');
                            for ($year = $currentYear; $year >= $startYear; $year--) {
                                echo '<option value="' . $year . '"' . ($year === $currentYear ? ' selected' : '') . '>' . $year . '</option>';
                            }
                            ?>
                        </select>
                    </div>
                    <div class="card-body">
                        <canvas id="legalNoticesChart" width="100" height="100"></canvas>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card mt-4 p-3">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Payment Totals</h5>
                        <form method="GET" class="d-flex align-items-center">
                            <label for="year-select" class="form-label me-2 mb-0">Select Year:</label>
                            <select name="year" id="year-select" class="form-select w-auto" onchange="this.form.submit()">
                                <?php foreach ($years as $year): ?>
                                    <option value="<?= $year ?>" <?= ($year == $selectedYear) ? 'selected' : '' ?>><?= $year ?></option>
                                <?php endforeach; ?>
                            </select>
                        </form>
                    </div>
                    <div class="card-body">
                        <div class="mb-4">
                            <h6 class="text-center">PayPal Payments (Year <?= $selectedYear ?>)</h6>
                            <canvas id="paypalChart" width="100" height="40"></canvas>
                            <div class="text-center mt-2">
                                <strong>Total: ₱<?= number_format($totalPaypal, 2) ?></strong>
                            </div>
                        </div>
                        <hr>
                        <div class="mb-4">
                            <h6 class="text-center">GCash Payments (Year <?= $selectedYear ?>)</h6>
                            <canvas id="gcashChart" width="100" height="40"></canvas>
                            <div class="text-center mt-2">
                                <strong>Total: ₱<?= number_format($totalGcash, 2) ?></strong>
                            </div>
                        </div>
                        <hr>
                        <!-- <div class="mb-4">
                            <h6 class="text-center">Bank Transfer Payments (Year <?= $selectedYear ?>)</h6>
                            <canvas id="bankChart" width="100" height="40"></canvas>
                            <div class="text-center mt-2">
                                <strong>Total: ₱<?= number_format($totalBank, 2) ?></strong>
                            </div>
                        </div> -->
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Global Chart Configuration for consistency
        Chart.defaults.font.family = 'Arial, sans-serif';
        Chart.defaults.plugins.tooltip.mode = 'index';
        Chart.defaults.plugins.tooltip.intersect = false;

        // --- Chart for Legal Notices (Bar Chart with improved styling) ---

        const ctxLegalNotices = document.getElementById('legalNoticesChart').getContext('2d');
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
                    totalNoticesElement.innerHTML = `<strong>Total Legal Notices: ${totalCount}</strong>`; // Use strong for total

                    legalNoticesChart = new Chart(ctxLegalNotices, {
                        type: 'bar',
                        data: {
                            labels: formattedLabels,
                            datasets: [{
                                label: `Legal Notices - ${year}`,
                                data: data.counts,
                                backgroundColor: 'rgba(54, 162, 235, 1)', // Solid Blue
                                borderColor: 'rgba(54, 162, 235, 1)',
                                borderWidth: 1,
                                borderRadius: 4, // Add slight rounding to bars
                            }]
                        },
                        options: {
                            responsive: true,
                            plugins: {
                                legend: {
                                    display: false // Hide legend as it's repetitive
                                },
                                title: {
                                    display: true,
                                    text: `Legal Notices Filed Per Month (${year})`,
                                    font: {
                                        size: 16
                                    }
                                }
                            },
                            scales: {
                                y: {
                                    beginAtZero: true,
                                    title: {
                                        display: true,
                                        text: 'Number of Notices',
                                        font: {
                                            weight: 'bold'
                                        }
                                    },
                                    ticks: {
                                        precision: 0 // Ensure whole numbers
                                    }
                                },
                                x: {
                                    title: {
                                        display: true,
                                        text: 'Month',
                                        font: {
                                            weight: 'bold'
                                        }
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
        fetchLegalNoticeData(yearSelect.value);

        // Event listener for year selection change
        yearSelect.addEventListener('change', function() {
            fetchLegalNoticeData(this.value);
        });

        // --- Charts for Payment Totals (Switched to Line Charts with Area Fill) ---

        const labels = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];

        // Function to create an Area Line Chart for Payments
        function createPaymentChart(elementId, labelText, dataArray, color) {
            new Chart(document.getElementById(elementId).getContext('2d'), {
                type: 'line', // Switched to line chart
                data: {
                    labels: labels,
                    datasets: [{
                        label: labelText,
                        data: dataArray,
                        fill: true, // Fill the area under the line
                        backgroundColor: color.replace('1)', '0.15)'), // Lighter fill color
                        borderColor: color,
                        tension: 0.4, // Smooth the line
                        pointRadius: 4, // Make data points visible
                        pointBackgroundColor: color,
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            title: {
                                display: true,
                                text: 'Amount (₱)',
                                font: {
                                    weight: 'bold'
                                }
                            },
                            // Custom tick format for currency
                            ticks: {
                                callback: function(value, index, ticks) {
                                    return '₱' + value.toLocaleString();
                                }
                            }
                        },
                        x: {
                            title: {
                                display: true,
                                text: 'Month',
                                font: {
                                    weight: 'bold'
                                }
                            }
                        }
                    }
                }
            });
        }

        // PayPal Chart (Blue)
        createPaymentChart(
            'paypalChart',
            'PayPal Monthly Total (₱)',
            <?= json_encode($paypalData) ?>,
            'rgba(0, 123, 255, 1)'
        );

        // GCash Chart (Purple for distinction)
        createPaymentChart(
            'gcashChart',
            'GCash Monthly Total (₱)',
            <?= json_encode($gcashData) ?>,
            'rgba(156, 39, 176, 1)' // Using a distinct purple color
        );

        // Bank Transfer Chart (Green)
        //     createPaymentChart(
        //         'bankChart',
        //         'Bank Transfer Monthly Total (₱)',
        //         <?= json_encode($bankData) ?>,
        //         'rgba(40, 167, 69, 1)'
        //     );
        // 
    </script>
    <?php include "footer.php" ?>
    <script src="dashboard0/dist/assets/js/plugins/popper.min.js"></script>
    <script src="dashboard0/dist/assets/js/plugins/simplebar.min.js"></script>
    <script src="dashboard0/dist/assets/js/plugins/bootstrap.min.js"></script>
    <script src="dashboard0/dist/assets/js/config.js"></script>
    <script src="dashboard0/dist/assets/js/pcoded.js"></script>
    <script src="dashboard0/dist/assets/js/layoutTheme.js"></script>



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

    <div class="modal fade" id="onlineUsersModal" tabindex="-1" aria-labelledby="onlineUsersModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="onlineUsersModalLabel">Online Users</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <ul id="onlineUsersList" class="list-group">
                        <?php if (count($onlineUsersArray) > 0): ?>
                            <?php foreach ($onlineUsersArray as $user): ?>
                                <li class="list-group-item"><?php echo htmlspecialchars($user['full_name']); ?></li>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <li class="list-group-item">No users are currently online.</li>
                        <?php endif; ?>
                    </ul>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
</body>

</html>