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
            width: 600px;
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
                                        <a href="#" class="dropdown-item">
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
                    <li class="pc-item nav-link active">
                        <a href="dashboard-admin.php" class="nav-link pc-link"><span class="pc-micon"><i class="ti ti-dashboard"></i></span><span
                                class="pc-mtext">Dashboard</span></a>
                    </li>
                    <li class="pc-item pc-caption">
                        <label>Newspaper</label>
                        <i class="ti ti-newspaper"></i>
                    </li>
                    <li class="pc-item">
                        <a href="dashboard-headline.php" class="pc-link"><span class="pc-micon"><i class="ti ti-news"></i></span><span
                                class="pc-mtext">Head Line</span></a>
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
                        <a href="#" class="pc-link"><span class="pc-micon"><i
                                    class="ti ti-credit-card"></i></span><span class="pc-mtext">Payment</span></a>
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
    <div class="pc-container">
        <div class="pc-content">
            <div class="container mt-4">
                <h1>Legal Notice</h1>
                <form action="save_notice.php" method="post">
                    <div id="main-container">
                        <div id="editor-section">
                            <textarea id="summernote" name="editordata"></textarea>
                            <div class="mt-2 row align-items-center">
                                <div class="col-md-3">
                                    <label for="publishDate" class="form-label">Published Date</label>
                                </div>
                                <div class="col-md-4">
                                    <input type="date" class="form-control" id="publishDate" name="publishDate">
                                </div>
                            </div>
                            <div class="row mt-2">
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
                            <div class="mt-2 row align-items-center">
                                <div class="col-md-3">
                                    <label for="rtc" class="form-label">Location</label>
                                </div>
                                <div class="col-md-4">
                                    <select class="form-select" id="rtc" name="rtc">
                                        <option value="City of Manila">City of Manila</option>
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
                            <div class="mt-2 row align-items-center">
                                <div class="col-md-3">
                                    <label for="legalNotice" class="form-label">Type of Legal Notice</label>
                                </div>
                                <div class="col-md-6">
                                    <input type="text" class="form-control" id="legalNotice" name="legalNotice">
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary mt-3">Save</button>
                        </div>
                        <div id="preview-container">
                            <h2>Home Page View</h2>
                            <div id="preview-content"></div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- [ Main Content ] end -->
    <?php include "footer.php" ?>
    <!-- Required Js -->
    <script src="dashboard0/dist/assets/js/plugins/popper.min.js"></script>
    <script src="dashboard0/dist/assets/js/plugins/simplebar.min.js"></script>
    <script src="dashboard0/dist/assets/js/plugins/bootstrap.min.js"></script>
    <script src="dashboard0/dist/assets/js/config.js"></script>
    <script src="dashboard0/dist/assets/js/pcoded.js"></script>
    <script src="dashboard0/dist/assets/js/layoutTheme.js"></script>


    <!-- [Page Specific JS] start -->
    <!-- Apex Chart -->

    <script src="dashboard0/dist/assets/js/plugins/apexcharts.min.js"></script>
    <script src="dashboard0/dist/assets/js/pages/dashboard-default.js"></script>
    <!-- [Page Specific JS] end -->

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-lite.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#summernote').summernote({
                placeholder: 'Type here...',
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

            function applySummernoteStylesToPreview() {
                var $summernoteEditable = $('.note-editor .note-editable');
                var $previewContent = $('#preview-content');

                if ($summernoteEditable.length && $previewContent.length) {
                    var styles = $summernoteEditable.prop('style');
                    var newStyles = '';
                    for (const property in styles) {
                        if (styles.hasOwnProperty(property) && property !== 'height') { // Exclude height
                            newStyles += `${property}: ${styles[property]}; `;
                        }
                    }
                    $previewContent.attr('style', newStyles);
                }
            }

            $('form').on('submit', function() {
                var styledContent = $('#preview-content').prop('outerHTML');
                $('#summernote').val(styledContent);
            });
        });
    </script>
    </script>

</body>
<!-- [Body] end -->

</html>