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
                                        <span>User Settings</span>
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
                <div class="col-xl-12 col-md-12">
                    <div class="card bg-light-danger dashnum-card text-white overflow-hidden">
                        <span class="round small"></span>
                        <span class="round big"></span>
                        <div class="card-body">
                            <div class="row">
                                <div class="col">
                                    <div class="avtar avtar-lg">
                                        <i class="text-white ti ti-credit-card"></i>
                                    </div>
                                </div>
                                <div class="col-auto">
                                    <ul class="nav nav-pills justify-content-end mb-0" id="chart-tab-tab" role="tablist">
                                        <li class="nav-item" role="presentation">
                                            <button
                                                class="nav-link text-white active"
                                                id="chart-tab-home-tab"
                                                data-bs-toggle="pill"
                                                data-bs-target="#chart-tab-home"
                                                type="button"
                                                role="tab"
                                                aria-controls="chart-tab-home"
                                                aria-selected="true">Month</button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button
                                                class="nav-link text-white"
                                                id="chart-tab-profile-tab"
                                                data-bs-toggle="pill"
                                                data-bs-target="#chart-tab-profile"
                                                type="button"
                                                role="tab"
                                                aria-controls="chart-tab-profile"
                                                aria-selected="false">Year</button>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <div class="tab-content" id="chart-tab-tabContent">
                                <div class="tab-pane show active" id="chart-tab-home" role="tabpanel" aria-labelledby="chart-tab-home-tab" tabindex="0">
                                    <div class="row">
                                        <div class="col-6">
                                            <span class="text-white d-block f-34 f-w-500 my-2">323<i class="ti ti-file opacity-50"></i></span>
                                            <p class="mb-0 opacity-50">Total User</p>
                                        </div>
                                        <div class="col-6">
                                            <div id="tab-chart-1"></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="tab-pane" id="chart-tab-profile" role="tabpanel" aria-labelledby="chart-tab-profile-tab" tabindex="0">
                                    <div class="row">
                                        <div class="col-6">
                                            <span class="text-white d-block f-34 f-w-500 my-2">$29961 <i class="ti ti-arrow-down-right-circle opacity-50"></i></span>
                                            <p class="mb-0 opacity-50">C/W Last Year</p>
                                        </div>
                                        <div class="col-6">
                                            <div id="tab-chart-2"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
                    <script>
                        const sampleMonthlyData = {
                            '2024-08': 15,
                            '2024-09': 22,
                            '2024-10': 18,
                            '2024-11': 25,
                            '2024-12': 30,
                            '2025-01': 28,
                            '2025-02': 20,
                            '2025-03': 26,
                            '2025-04': 21,
                            '2025-05': 19 // Assuming current month for the sample
                        };

                        const sampleChartsContainer = document.getElementById('sample-charts-container');

                        for (const month in sampleMonthlyData) {
                            const chartDiv = document.createElement('div');
                            chartDiv.innerHTML = `<canvas id="sample-chart-${month}"></canvas>`;
                            sampleChartsContainer.appendChild(chartDiv);

                            const ctx = document.getElementById(`sample-chart-${month}`).getContext('2d');
                            const chart = new Chart(ctx, {
                                type: 'bar',
                                data: {
                                    labels: ['Newspapers'],
                                    datasets: [{
                                        label: `Newspapers Published in ${month}`,
                                        data: [sampleMonthlyData[month]],
                                        backgroundColor: 'rgba(102, 166, 54, 0.6)', // Example color
                                        borderColor: 'rgba(102, 166, 54, 1)',
                                        borderWidth: 1
                                    }]
                                },
                                options: {
                                    scales: {
                                        y: {
                                            beginAtZero: true,
                                            precision: 0
                                        }
                                    },
                                    plugins: {
                                        title: {
                                            display: true,
                                            text: `Newspapers in ${month}`,
                                            font: {
                                                size: 14
                                            }
                                        },
                                        legend: {
                                            display: false // Hide the label above the bar
                                        }
                                    }
                                }
                            });
                        }
                    </script>
                </div>
                <div class="col-xl-12 col-md-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h2>User List</h2>
                                <div>
                                    <label for="userSearch" class="form-label visually-hidden">Search Users:</label>
                                    <input type="search" class="form-control form-control-sm" id="userSearch" placeholder="Search users...">
                                </div>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-striped table-bordered">
                                    <thead>
                                        <tr>
                                            <th>Profile Picture</th>
                                            <th>Username</th>
                                            <th>Email</th>
                                            <th>Contact Number</th>
                                            <th>Address</th>
                                            <th>UserType</th>
                                            <th>Action</th>

                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td><img src="../../../assets/images/users1.jpg" alt="User 1" class="rounded-circle" width="40"></td>
                                            <td>johndoe</td>
                                            <td>john.doe@example.com</td>
                                            <td>123-456-7890</td>
                                            <td>123 Main Street, Anytown</td>
                                            <td>Admin</td>
                                            <td><button>Edit</button><button>Delete </button></td>
                                        </tr>
                                        <tr>
                                            <td><img src="../../../assets/images/users2.jpg" alt="User 1" class="rounded-circle" width="40"></td>
                                            <td>johndoe</td>
                                            <td>john.doe@example.com</td>
                                            <td>123-456-7890</td>
                                            <td>123 Main Street, Anytown</td>
                                            <td>Admin</td>
                                            <td><button>Edit</button><button>Delete </button></td>
                                        </tr>
                                        <tr>
                                            <td><img src="../../../assets/images/users1.jpg" alt="User 1" class="rounded-circle" width="40"></td>
                                            <td>johndoe</td>
                                            <td>john.doe@example.com</td>
                                            <td>123-456-7890</td>
                                            <td>123 Main Street, Anytown</td>
                                            <td>Admin</td>
                                            <td><button>Edit</button><button>Delete </button></td>
                                        </tr>
                                        <tr>
                                            <td><img src="../../../assets/images/users2.jpg" alt="User 1" class="rounded-circle" width="40"></td>
                                            <td>johndoe</td>
                                            <td>john.doe@example.com</td>
                                            <td>123-456-7890</td>
                                            <td>123 Main Street, Anytown</td>
                                            <td>Admin</td>
                                            <td><button>Edit</button><button>Delete </button></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>




                <script>
                    // JavaScript for handling button clicks will go here.
                </script>

                <!-- [ sample-page ] end -->
            </div>
            <!-- [ Main Content ] start -->

        </div>
    </div>

    <!-- [ Main Content ] end -->
    <footer class="pc-footer">
        <div class="footer-wrapper container-fluid">
            <div class="row">
                <div class="col my-1">
                    <p class="m-0">Copyright &copy; PHILIPPINE EXPOSÉ</p>
                </div>
                <div class="col-auto my-1">
                    <ul class="list-inline footer-link mb-0">
                        <li class="list-inline-item"><a href="https://codedthemes.com/" target="_blank">Home</a></li>
                        <li class="list-inline-item"><a href="https://codedthemes.com/privacy-policy/" target="_blank">Privacy Policy</a></li>
                        <li class="list-inline-item"><a href="https://codedthemes.com/contact/" target="_blank">Contact us</a></li>
                    </ul>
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


    <!-- [Page Specific JS] start -->
    <!-- Apex Chart -->
    <script src="../assets/js/plugins/apexcharts.min.js"></script>
    <script src="../assets/js/pages/dashboard-default.js"></script>
    <!-- [Page Specific JS] end -->
</body>
<!-- [Body] end -->

</html>