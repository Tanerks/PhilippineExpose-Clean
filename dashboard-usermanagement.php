<?php
// dashboard-usermanagement.php

session_start();

// Include database connection


// Check if the user is logged in and is an admin. Redirect to login if not.
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: login.php");
    exit();
}
$userId = $_SESSION['user_id'];
// Initialize search term
$search_term = '';
if (isset($_GET['search'])) {
    $search_term = trim($_GET['search']);
}
require 'assets/includes/database.php';
// Build the SQL query with a search condition if a term is provided
$sql = "SELECT
    u.id,
    u.first_name,
    u.middle_name,
    u.last_name,
    u.email,
    u.contact_number,
    u.street_address,
    b.brgyDesc AS barangay_name,
    c.citymunDesc AS city_name,
    p.provDesc AS province_name,
    r.regDesc AS region_name,
    pp.filepath AS profile_picture_path,
    u.role
FROM users u
LEFT JOIN refbrgy b ON u.barangay_id = b.brgyCode
LEFT JOIN refcitymun c ON u.city_id = c.citymunCode
LEFT JOIN refprovince p ON u.province_id = p.provCode
LEFT JOIN refregion r ON u.region_id = r.regCode
LEFT JOIN (
    SELECT p1.user_id, p1.filepath
    FROM profile_pictures p1
    INNER JOIN (
        SELECT user_id, MAX(created_at) AS latest
        FROM profile_pictures
        GROUP BY user_id
    ) p2 ON p1.user_id = p2.user_id AND p1.created_at = p2.latest
) pp ON u.id = pp.user_id
";

if (!empty($search_term)) {
    $sql .= " WHERE u.first_name LIKE :search
              OR u.last_name LIKE :search
              OR u.email LIKE :search";
}

try {
    $stmt = $con->prepare($sql);
    if (!empty($search_term)) {
        $searchTermWithWildcards = '%' . $search_term . '%';
        $stmt->bindParam(':search', $searchTermWithWildcards, PDO::PARAM_STR);
    }
    $stmt->execute();
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Database error: " . $e->getMessage());
}

// Handle deleting users
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['delete_id'])) {
    $user_id_to_delete = $_GET['delete_id'];

    try {
        $delete_stmt = $con->prepare("DELETE FROM users WHERE id = :user_id");
        $delete_stmt->bindParam(':user_id', $user_id_to_delete, PDO::PARAM_INT);
        $delete_stmt->execute();
        // Optionally, add a success message or redirect
        header("Location: dashboard-usermanagement.php?delete=success" . (!empty($search_term) ? '&search=' . urlencode($search_term) : ''));
        exit();
    } catch (PDOException $e) {
        die("Database error deleting user: " . $e->getMessage());
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <title>User Management</title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <link rel="icon" href="dashboard0/dist/assets/images/icon1.jpg" type="image/x-icon" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" id="main-font-link" />
    <link rel="stylesheet" href="dashboard0/dist/assets/fonts/tabler-icons.min.css" />
    <link rel="stylesheet" href="dashboard0/dist/assets/fonts/material.css" />
    <link rel="stylesheet" href="dashboard0/dist/assets/css/style.css" id="main-style-link" />
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .circular-profile-img {
            border-radius: 50%;
            width: 50px;
            /* Adjust as needed */
            height: 50px;
            /* Adjust as needed */
            object-fit: cover;
            /* Ensure image fills the circle */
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
                    <li class="pc-item ">
                        <a href="dashboard-admin-inquiries.php" class="pc-link"><span class="pc-micon"><i class="ti ti-help"></i></span><span class="pc-mtext">Inquiries</span></a>
                    </li>

                    <li class="pc-item pc-caption">
                        <label>User Management</label>
                        <i class="ti ti-users"></i>
                    </li>
                    <li class="pc-item active">
                        <a href="dashboard-usermanagement.php" class="pc-link"><span class="pc-micon"><i class="ti ti-user"></i></span><span class="pc-mtext">Users Management</span></a>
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
                                <li class="breadcrumb-item">User Management</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <h5>User List</h5>
                        </div>
                        <div class="card-body">
                            <div class="search-container">
                                <form method="get">
                                    <div class="input-group">
                                        <input type="text" class="form-control" placeholder="Search First Name, Last Name, or Email" name="search" value="<?php echo htmlspecialchars($search_term); ?>">
                                        <button class="btn btn-primary" type="submit">Search</button>
                                    </div>
                                </form>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Profile Picture</th>
                                            <th>Full Name</th>
                                            <th>Email</th>
                                            <th>Contact Number</th>
                                            <th>Address</th>
                                            <th>Role</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (empty($users)): ?>
                                            <tr>
                                                <td colspan="7" class="text-center">No users found.</td>
                                            </tr>
                                        <?php else: ?>
                                            <?php foreach ($users as $user): ?>
                                                <tr>
                                                    <td>
                                                        <img src="<?php echo htmlspecialchars($user['profile_picture_path'] ?? 'assets/images/default_pic.gif'); ?>" alt="Profile Picture" class="circular-profile-img">
                                                    </td>
                                                    <td><?php
                                                        $fullName = $user['first_name'] . ' ';
                                                        if (!empty($user['middle_name'])) {
                                                            $fullName .= $user['middle_name'] . ' ';
                                                        }
                                                        $fullName .= $user['last_name'];
                                                        echo htmlspecialchars($fullName);
                                                        ?>
                                                    </td>
                                                    <td><?php echo htmlspecialchars($user['email']); ?></td>
                                                    <td><?php echo htmlspecialchars($user['contact_number'] ?? 'N/A'); ?></td>
                                                    <td><?php
                                                        $address = '';
                                                        if (!empty($user['street_address'])) {
                                                            $address .= htmlspecialchars($user['street_address']) . ', ';
                                                        }
                                                        if (!empty($user['barangay_name'])) {
                                                            $address .= htmlspecialchars($user['barangay_name']) . ', ';
                                                        }
                                                        if (!empty($user['city_name'])) {
                                                            $address .= htmlspecialchars($user['city_name']) . ', ';
                                                        }
                                                        if (!empty($user['province_name'])) {
                                                            $address .= htmlspecialchars($user['province_name']) . ', ';
                                                        }
                                                        if (!empty($user['region_name'])) {
                                                            $address .= htmlspecialchars($user['region_name']);
                                                        }
                                                        echo rtrim($address, ', ');
                                                        ?>
                                                    </td>
                                                    <td><?php echo htmlspecialchars($user['role']); ?></td>
                                                    <td>
                                                        <div class="action-buttons d-flex gap-2">

                                                            <form method="get" action="dashboard-admin-edituser.php" class="d-inline">
                                                                <input type="hidden" name="id" value="<?php echo htmlspecialchars($user['id']); ?>">
                                                                <button type="submit" class="btn btn-sm btn-primary" title="Edit User">
                                                                    <i class="fas fa-pencil-alt"></i> </button>
                                                            </form>

                                                            <a href="dashboard-usermanagement.php?delete_id=<?php echo htmlspecialchars($user['id']); ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this user?')" title="Delete User">
                                                                <i class="fas fa-trash-alt"></i> </a>
                                                        </div>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <?php include "footer.php" ?>

    <script src="dashboard0/dist/assets/js/plugins/popper.min.js"></script>
    <script src="dashboard0/dist/assets/js/plugins/simplebar.min.js"></script>
    <script src="dashboard0/dist/assets/js/plugins/bootstrap.min.js"></script>
    <script src="dashboard0/dist/assets/js/config.js"></script>
    <script src="dashboard0/dist/assets/js/pcoded.js"></script>
    <script src="dashboard0/dist/assets/js/layoutTheme.js"></script>
    <script src="dashboard0/dist/assets/js/plugins/apexcharts.min.js"></script>
    <script src="dashboard0/dist/assets/js/pages/dashboard-default.js"></script>
</body>

</html>