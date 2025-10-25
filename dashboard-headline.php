<?php
session_start();
require_once "assets/includes/update_last_activity.php";
// Check if the user is logged in (if the 'user_id' session variable is NOT set)
if (!isset($_SESSION['user_id'])) {
    // If not logged in, redirect them to the login page
    header("Location: login.php");
    exit();
}

// If the user is logged in, you can retrieve their ID for use on this page
$userId = $_SESSION['user_id'];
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



    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 20px;
        }

        label {
            font-size: 18px;
            font-weight: bold;
            display: block;
            margin-top: 10px;
        }

        input[type="text"],
        textarea,
        select,
        input[type="date"] {
            width: 100%;
            max-width: 500px;
            padding: 8px;
            font-size: 16px;
            margin-bottom: 10px;
        }

        textarea {
            height: 80px;
            resize: vertical;
        }

        .style-options {
            margin-bottom: 10px;
        }

        .style-options label {
            display: inline-block;
            margin-right: 5px;
        }

        .style-options input[type="number"] {
            width: 60px;
            padding: 5px;
            font-size: 14px;
            margin-right: 10px;
        }

        .style-options button {
            padding: 5px 10px;
            font-size: 14px;
            margin-right: 5px;
        }

        #previewBox {
            width: 100%;
            height: 400px;
            border: 1px solid #333;
            position: relative;
            background-color: #f0f0f0;
            margin-bottom: 20px;
            overflow: hidden;
        }

        .draggable {
            position: absolute;
            padding: 5px;
            border: 1px dashed #aaa;
            background: #fff;
            cursor: grab;
        }

        .contentPreview {
            /* Changed ID to class for multiple instances */
            font-size: 18px;
            color: #333;
            top: 20px;
            left: 20px;
            width: 300px;
            white-space: pre-wrap;
            display: none;
            /* Initially hidden */
            position: absolute;
            cursor: move;
        }

        .preview-image-container {
            position: absolute;
            display: none;
            width: auto;
            height: auto;
        }

        .preview-image {
            display: block;
            width: 100%;
            /* Make the image fill its container width */
            height: 100%;
            /* Maintain aspect ratio */
        }

        #contentOptionsContainer {
            margin-top: 20px;
            display: flex;
            flex-direction: column;
            gap: 15px;
            /* Increased gap for better separation */
            width: 100%;
            /* Ensure it takes full available width in its container */
            max-width: 500px;
            /* Match the max-width of other form elements for consistency */
        }

        .content-option-set {
            border: 1px solid #ccc;
            padding: 10px;
            margin-bottom: 0;
            /* Removed redundant margin as gap is used in the container */
        }

        .content-option-set label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            /* Re-emphasize the label */
        }

        .content-option-set textarea {
            width: 97%;

            max-width: none;
            height: 100px;
            /* Slightly increased height for better visibility */
            resize: vertical;
            margin-bottom: 10px;
        }

        .style-options {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .style-options label {
            display: inline-block;
            margin-right: 5px;
            font-weight: normal;
        }

        .style-options input[type="number"] {
            width: 50px;
            padding: 5px;
            font-size: 14px;
            margin-right: 0;
        }

        .style-options button {
            padding: 6px 12px;
            font-size: 14px;
            cursor: pointer;
            background-color: #f9f9f9;
            /* Default button background */
            border: 1px solid #ccc;
        }

        .style-options button:hover {
            background-color: #e0e0e0;
            /* Hover effect for all buttons */
            border-color: #b3b3b3;
        }

        .style-options button.active {
            background-color: #d0e7ff;
            /* Background color when active (bold) */
            border-color: #7ab4ff;
            font-weight: bold;
            /* Keep the bold text for visual confirmation */
        }

        .style-options button {
            padding: 6px 12px;
            /* Slightly adjusted button padding */
            font-size: 14px;
        }

        #contentOptionsContainer {
            margin-top: 20px;

        }

        .contentPreview.bold {
            font-weight: bold;

        }

        .contentPreview.italic {
            font-style: italic;
        }

        .contentPreview.underline {
            text-decoration: underline;
        }

        .contentPreview.justify {
            text-align: justify;
        }

        .ui-resizable-handle {
            background: #eee;
            border: 1px solid #ccc;
            font-size: 0.1px;
            display: block;
            position: absolute;
            z-index: 90;
        }

        .ui-resizable-n,
        .ui-resizable-s {
            height: 5px;
            top: auto;
            bottom: auto;
            left: 0;
            width: 100%;
        }

        .ui-resizable-n {
            top: -3px;
        }

        .ui-resizable-s {
            bottom: -3px;
        }

        .ui-resizable-e,
        .ui-resizable-w {
            width: 5px;
            top: 0;
            height: 100%;
            left: auto;
            right: auto;
        }

        .ui-resizable-e {
            right: -3px;
        }

        .ui-resizable-w {
            left: -3px;
        }

        .ui-resizable-se,
        .ui-resizable-sw,
        .ui-resizable-ne,
        .ui-resizable-nw {
            width: 8px;
            height: 8px;
        }

        .ui-resizable-se {
            right: -3px;
            bottom: -3px;
        }

        .ui-resizable-sw {
            left: -3px;
            bottom: -3px;
        }

        .ui-resizable-ne {
            right: -3px;
            top: -3px;
        }

        .ui-resizable-nw {
            left: -3px;
            top: -3px;
        }

        .content-option-set {
            border: 1px solid #ccc;
            padding: 10px;
            margin-bottom: 15px;
        }
    </style>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
    <script>
        $(function() {
            // Your existing jQuery UI and JavaScript code
            $("#previewBox").resizable({
                handles: "n, e, s, w, ne, se, sw, nw"
            });

            let contentCounter = 0;
            let imageCounter = 1;
            let borderCounter = 1000;

            function initializeDraggableResizable(element) {
                $(element).draggable({
                    containment: "#previewBox"
                }).resizable({
                    containment: "#previewBox",
                    handles: "n, e, s, w, ne, se, sw, nw"
                });
            }

            function initializeContentResizable(element) {
                $(element).resizable({
                    containment: "#previewBox",
                    handles: "n, e, s, w, ne, se, sw, nw",
                    resize: function(event, ui) {
                        $(this).css({
                            'width': ui.size.width + 'px',
                            'height': ui.size.height + 'px'
                        });
                    }
                }).draggable({
                    containment: "#previewBox"
                });
            }

            $('#loadContentOptions').on('click', function() {
                contentCounter++;
                const contentId = 'contentPreview_' + contentCounter;
                const optionsId = 'contentOptions_' + contentCounter;

                const newContentDiv = $('<div class="contentPreview draggable" id="' + contentId + '">New Content</div>').appendTo('#previewBox').show().css('z-index', 10);
                initializeContentResizable(newContentDiv);

                const hiddenFields = `
                                <input type="hidden" id="${contentId}_top" name="${contentId}_top">
                                <input type="hidden" id="${contentId}_left" name="${contentId}_left">
                                <input type="hidden" id="${contentId}_width" name="${contentId}_width">
                                <input type="hidden" id="${contentId}_height" name="${contentId}_height">
                                <input type="hidden" id="${contentId}_fontSize" name="fontSizeContent_${contentCounter}">
                                <input type="hidden" id="${contentId}_fontWeight" name="fontWeightContent_${contentCounter}">
                                <input type="hidden" id="${contentId}_fontStyle" name="fontStyleContent_${contentCounter}">
                                <input type="hidden" id="${contentId}_textDecoration" name="textDecorationContent_${contentCounter}">
                        `;

                const newOptionsDiv = $('<div class="content-option-set mb-3" id="' + optionsId + '"></div>').append(`
                                <label for="contentInput_${contentCounter}" class="form-label">Content:</label>
                                <textarea id="contentInput_${contentCounter}" name="contentInput_${contentCounter}" class="form-control" placeholder="Write your news content here..."></textarea>
                                <div class="style-options d-flex align-items-center gap-2 mt-2">
                                        <label for="fontSizeContent_${contentCounter}" class="form-label m-0">Font Size:</label>
                                        <input type="number" id="fontSizeContent_${contentCounter}" name="fontSizeContent_${contentCounter}" class="form-control form-control-sm" min="10" max="300" value="18" style="width: 60px;"> px
                                        <button type="button" class="boldContent btn btn-outline-secondary btn-sm" data-target="${contentId}"><b>B</b></button>
                                        <button type="button" class="italicContent btn btn-outline-secondary btn-sm" data-target="${contentId}"><i>I</i></button>
                                        <button type="button" class="underlineContent btn btn-outline-secondary btn-sm" data-target="${contentId}"><u>U</u></button>
                                        <button type="button" class="justifyContent btn btn-outline-secondary btn-sm" data-target="${contentId}">J</button>
                                </div>
                                ${hiddenFields}
                        `).appendTo('#contentOptionsContainer');

                const fontSizeInput = newOptionsDiv.find('input[name="fontSizeContent_' + contentCounter + '"]');
                const contentPreview = $('#' + contentId);

                newOptionsDiv.find('textarea').on('input', function() {
                    const targetNumber = $(this).attr('id').split('_')[1];
                    const targetElement = $('#contentPreview_' + targetNumber);
                    targetElement.html($(this).val().replace(/\n/g, '<br>') || "New Content");

                    if (targetElement.data('ui-resizable')) {
                        targetElement.resizable('destroy');
                    }
                    initializeContentResizable(targetElement);
                });

                fontSizeInput.on('change', function() {
                    contentPreview.css('font-size', $(this).val() + 'px');
                });

                newOptionsDiv.find('.boldContent').on('click', function() {
                    contentPreview.toggleClass('bold');
                    $(this).toggleClass('active');
                });

                newOptionsDiv.find('.italicContent').on('click', function() {
                    contentPreview.toggleClass('italic');
                    $(this).toggleClass('active');
                });

                newOptionsDiv.find('.underlineContent').on('click', function() {
                    contentPreview.toggleClass('underline');
                    $(this).toggleClass('active');
                });

                newOptionsDiv.find('.justifyContent').on('click', function() {
                    contentPreview.toggleClass('justify');
                    $(this).toggleClass('active');
                });
            });

            $('#addImageUpload').on('click', function() {
                imageCounter++;
                const newImageInput = `<input type="file" id="imageUpload_${imageCounter}" name="imageUpload[]" accept="image/jpeg" class="form-control form-control-sm mb-2"><br>`;
                const hiddenFields = `
                                <input type="hidden" name="imageTop[]" data-image-id="${imageCounter}">
                                <input type="hidden" name="imageLeft[]" data-image-id="${imageCounter}">
                                <input type="hidden" name="imageWidth[]" data-image-id="${imageCounter}">
                                <input type="hidden" name="imageHeight[]" data-image-id="${imageCounter}">
                        `;
                $('#imageUploadContainer').append(newImageInput).append(hiddenFields);
            });

            $('#imageUploadContainer').on('change', 'input[type="file"]', function(e) {
                const fileInput = $(this);
                const file = e.target.files?.[0];
                const currentCounter = fileInput.attr('id').split('_')[1];
                const previewContainer = $('#imageWrapper_' + currentCounter);

                if (previewContainer.length) {
                    previewContainer.remove();
                }

                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        const wrapperId = 'imageWrapper_' + currentCounter;
                        const imageId = 'imagePreview_' + currentCounter;

                        const newImageWrapper = $(`<div id="${wrapperId}" class="preview-image-container draggable"></div>`).appendTo('#previewBox').show().css('z-index', 5);
                        const newImage = $(`<img id="${imageId}" class="preview-image" src="${e.target.result}" alt="Image Preview" class="img-fluid">`).appendTo(newImageWrapper);

                        $(`input[name="imageTop[]"][data-image-id="${currentCounter}"]`).val('');
                        $(`input[name="imageLeft[]"][data-image-id="${currentCounter}"]`).val('');
                        $(`input[name="imageWidth[]"][data-image-id="${currentCounter}"]`).val('');
                        $(`input[name="imageHeight[]"][data-image-id="${currentCounter}"]`).val('');

                        newImage.on('load', function() {
                            newImageWrapper.css({
                                width: $(this).width() + 'px',
                                height: $(this).height() + 'px'
                            });
                            initializeDraggableResizable(newImageWrapper);
                        });
                    };
                    reader.readAsDataURL(file);
                }
            });

            $('#addBorderBox').on('click', function() {
                borderCounter++;
                const imageUrl = 'assets/images/shapes/border.jpg';
                const wrapperId = 'borderWrapper_' + borderCounter;
                const imageId = 'borderPreview_' + borderCounter;

                const newBorderWrapper = $(`<div id="${wrapperId}" class="preview-image-container draggable"></div>`).appendTo('#previewBox').show().css('z-index', 1);
                const newBorderImage = $(`<img id="${imageId}" class="preview-image img-fluid" src="${imageUrl}" alt="Border Image">`).appendTo(newBorderWrapper);

                newBorderImage.on('load', function() {
                    newBorderWrapper.css({
                        width: $(this).width() + 'px',
                        height: $(this).height() + 'px'
                    });
                    initializeDraggableResizable(newBorderWrapper);

                    $('#newsForm').append(`
                                        <input type="hidden" name="borderTop[]" data-border-id="${borderCounter}">
                                        <input type="hidden" name="borderLeft[]" data-border-id="${borderCounter}">
                                        <input type="hidden" name="borderWidth[]" data-border-id="${borderCounter}">
                                        <input type="hidden" name="borderHeight[]" data-border-id="${borderCounter}">
                                `);
                });
            });

            $('#newsForm').on('submit', function(event) {
                $('#publishDate').val($('#publishDateInput').val());

                $('.contentPreview').each(function(index) {
                    const id = $(this).attr('id');
                    $('#' + id + '_top').val($(this).css('top'));
                    $('#' + id + '_left').val($(this).css('left'));
                    $('#' + id + '_width').val($(this).css('width'));
                    $('#' + id + '_height').val($(this).css('height'));
                    $('#' + id + '_fontSize').val($(this).css('font-size'));
                    $('#' + id + '_fontWeight').val($(this).css('font-weight'));
                    $('#' + id + '_fontStyle').val($(this).css('font-style'));

                    let textDecorationValue = $(this).css('text-decoration');
                    if ($(this).hasClass('justify')) {
                        textDecorationValue += ' justify';
                    }
                    $('#' + id + '_textDecoration').val(textDecorationValue);
                });

                $('.preview-image-container').each(function(index) {
                    const wrapper = $(this);
                    const img = wrapper.find('.preview-image');
                    const idParts = wrapper.attr('id').split('_');
                    const type = idParts[0] === 'imageWrapper' ? 'image' : (idParts[0] === 'borderWrapper' ? 'border' : null);
                    const dataId = idParts[1];

                    if (type === 'border') {
                        const topVal = wrapper.css('top');
                        const leftVal = wrapper.css('left');
                        const widthVal = img.width();
                        const heightVal = img.height();

                        $(`input[name="borderTop[]"][data-border-id="${dataId}"]`).val(topVal);
                        $(`input[name="borderLeft[]"][data-border-id="${dataId}"]`).val(leftVal);
                        $(`input[name="borderWidth[]"][data-border-id="${dataId}"]`).val(widthVal);
                        $(`input[name="borderHeight[]"][data-border-id="${dataId}"]`).val(heightVal);
                    } else if (type === 'image') {
                        const topVal = wrapper.css('top');
                        const leftVal = wrapper.css('left');
                        const widthVal = img.width();
                        const heightVal = img.height();

                        $(`input[name="imageTop[]"][data-image-id="${dataId}"]`).val(topVal);
                        $(`input[name="imageLeft[]"][data-image-id="${dataId}"]`).val(leftVal);
                        $(`input[name="imageWidth[]"][data-image-id="${dataId}"]`).val(widthVal);
                        $(`input[name="imageHeight[]"][data-image-id="${dataId}"]`).val(heightVal);
                    }
                });

                $('#previewBoxWidth').val($('#previewBox').css('width'));
                $('#previewBoxHeight').val($('#previewBox').css('height'));

                // event.preventDefault();
            });

            // Initialize the first content box

        });
    </script>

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
                    <li class="pc-item pc-caption nav-link">
                        <label>Dashboard</label>
                        <i class="ti ti-dashboard"></i>
                    </li>
                    <li class="pc-item  nav-link">
                        <a href="dashboard-admin.php" class=" pc-link"><span class="pc-micon"><i class="ti ti-dashboard"></i></span><span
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
    <!-- [ Sidebar Menu ] end -->



    <!-- [ Main Content ] start -->
    <div class="pc-container">
        <div class="pc-content">
            <!-- [ Main Content ] start -->
            <div class="row">
                <!-- [ sample-page ] start -->
                <div id="previewBox">
                </div>

                <form action="submit-headline.php" method="post" enctype="multipart/form-data" id="newsForm">
                    <div class="container-fluid     ">
                        <div class="row">
                            <div class="col">
                                <div class="col-md-8">
                                    <label for="publishDateInput" class="form-label">Publish Date:</label>
                                    <input type="date" id="publishDateInput" name="publishDateInput" class="form-control">
                                </div>
                            </div>
                            <div class="col">
                                <div class="col-md-8">
                                    <label class="form-label">Upload Images (JPEG only):</label>
                                    <div id="imageUploadContainer">
                                        <input type="file" id="imageUpload_1" name="imageUpload[]" accept="image/jpeg" class="form-control form-control-sm mb-2">
                                        <input type="hidden" name="imageTop[]" data-image-id="1">
                                        <input type="hidden" name="imageLeft[]" data-image-id="1">
                                        <input type="hidden" name="imageWidth[]" data-image-id="1">
                                        <input type="hidden" name="imageHeight[]" data-image-id="1">
                                    </div>
                                    <button type="button" id="addImageUpload" class="btn btn-secondary btn-sm mt-2">Add Another Image</button>
                                </div>
                            </div>
                            <div class="col">
                                <div class="col-md-6">
                                    <button type="button" id="addBorderBox" class="btn btn-info">Add Border Box</button>
                                </div>

                            </div>
                            <div class="col">
                            </div>
                        </div>
                    </div>


                    <div id="contentOptionsContainer">
                    </div>

                    <div class="row mb-3 align-items-start">
                        <div class="col-md-6">
                            <button type="button" id="loadContentOptions" class="btn btn-primary">Add Content </button>
                        </div>

                    </div>

                    <div class="row mb-3">

                        <div class="col-md-6">
                            <button type="submit" class="btn btn-success">Submit News</button>
                        </div>
                    </div>

                    <input type="hidden" id="publishDate" name="publishDate">
                    <input type="hidden" id="previewBoxWidth" name="previewBoxWidth">
                    <input type="hidden" id="previewBoxHeight" name="previewBoxHeight">

                </form>
                <!-- [ sample-page ] end -->
            </div>
            <!-- [ Main Content ] end -->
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
</body>
<!-- [Body] end -->

</html>