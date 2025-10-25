<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Phillipine Expose</title>
    <link rel="icon" href="dashboard0/dist/assets/images/icon1.jpg" type="image/x-icon" />
    <link href="assets/bootstrap-5.3.8-dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" integrity="sha512-9usAa10IRO0HhonpyAIVpjrylPvoDwiPUiKdWk5t3PyolY1cOd4DSE0Ga+ri4AuTroPR5aQvXU9xC6qOPnzFeg==" crossorigin="anonymous" referrerpolicy="no-referrer" />


    <style>
        .navbar-nav {
            flex-direction: row;
            justify-content: center;
            align-items: center;
            flex-grow: 1;
        }

        @media (max-width: 991.98px) {
            .navbar-container {
                flex-direction: column;
                align-items: center;
            }

            .nav-links {
                text-align: center;
                margin-top: 1rem;
            }
        }

        .nav-links {
            display: flex;
            align-items: center;
        }

        .navbar-nav .nav-link {
            color: #000;
        }

        .navbar-nav .nav-link:hover {
            /* Using your search button red for consistency */
            color: #dc3545;
        }

        .navbar-nav .nav-link.active {
            color: #dc3545;
            font-weight: 700;
        }

        #about .card {
            /* ... other card styles ... */
            min-height: 300px;
            /* Adjust this value as needed */
        }

        .animated-text {
            margin: 0;
        }

        .issue-dates-list {
            max-height: 340px;
            /* Adjust this value as needed */
            overflow: hidden;
            position: relative;
            /* For optional fading effect */
        }

        /* Optional fading effect */
        .issue-dates-list::before {
            content: "";
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 30px;
            background: linear-gradient(to top, rgba(255, 255, 255, 0.8), transparent);
        }

        .card-footer a {
            display: block;
            padding: 8px 0;
            text-decoration: none;
            color: #007bff;
            /* Bootstrap primary color */
        }

        .card-footer a:hover {
            text-decoration: underline;
        }



        #about .col-12 {
            /* Changed from #about .col-md-4 to take full width */
            width: 100%;
            margin-bottom: 20px;
        }

        */ #about .card {
            display: flex;
            /* Enable flexbox */
            flex-direction: row;
            /* Arrange image and text horizontally */
            align-items: flex-start;
            /* Align items to the top */
            overflow: hidden;
            /* To contain the image if object-fit crops */
        }

        #about .card-img-left {
            margin-top: 20px;
            padding: 10px;
            width: 40%;
            /* Adjust as needed for the image width relative to the text */
            height: auto;
            /* Maintain aspect ratio */
            max-height: 400px;
            /* Set a maximum height for the image */
            object-fit: cover;
            /* Try 'cover' or 'contain' based on desired effect */
        }

        #about .flex-row-reverse {
            flex-direction: row-reverse;
        }

        #about .flex-row-reverse .card-img-left {
            margin-left: 20px;
            margin-right: 0;
        }

        #about .card-body {
            flex-grow: 1;
            padding: 1rem;
            text-align: left;
            display: flex;
            flex-direction: column;
            justify-content: flex-start;
            /* Optionally set a max-height for the card body */
            /* max-height: 400px; */
        }

        .text-scroll-container {
            overflow-y: auto;
            max-height: 300px;
            /* Adjust this value to control the scrolling text area */
        }

        @media (max-width: 768px) {
            #about .card {
                flex-direction: column;
                /* Stack image and text on smaller screens */
                align-items: stretch;
                /* Make items take full width */
            }

            #about .card-img-left {
                width: 100%;
                max-height: none;
                /* Let the height adjust based on content */
                object-fit: contain !important;
                /* Or 'cover' depending on preference */
                margin-left: 0 !important;
                margin-right: 0 !important;
            }

            .text-scroll-container {
                display: block;
                /* Ensure it's a block-level element */
                overflow-y: auto;
                /* Enable scrolling on smaller screens */
                max-height: 90vh;
                /* Set a maximum height relative to the viewport height */
                flex-grow: 1;

            }
        }

        @media (min-width: 769px) {

            .text-scroll-container {
                overflow-y: hidden;
                /* Hide vertical scrollbar on larger screens */
                max-height: none;
                /* Allow full height on larger screens if you prefer */
            }
        }

        /* Align text to the right when image is on the right for other cards */
        #about .flex-row-reverse:not(:first-child) .card-body {
            text-align: end;
        }

        #about .col-12:first-child .card-body h5.card-title {
            text-align: center;
        }

        p.card-text {
            text-indent: 2em;
            /* Adjust the value as needed */
        }

        .initial-text {
            overflow-x: hidden;
            /* Prevent horizontal scrolling */
            position: relative;
            /* Keep this if you had other absolute positioned elements inside */
        }

        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            /* Ensure the body is at least the height of the viewport */
        }

        main {
            flex: 1;
            /* This makes the main content expand to fill available space */
        }

        footer {
            /* Your existing footer styles */
            background-color: #212529;
            color: #fff;
            padding: 1rem 0;
            /* Add any other styles you have for your footer */
        }

        #about {
            margin-top: 80px;
            /* Adjust as needed */
        }

        .office-location-card {
            margin-top: 120px;
            /* Adjust as needed */
        }
    </style>
</head>

<body>

    <?php
    date_default_timezone_set('Asia/Manila');
    $philippine_datetime = date('l, F j, Y h:i:s A');
    include "assets/includes/navbar-contactus.php";
    ?>



    </nav>
    <main>
        <section id="about" class="container-fluid my-5 pt-5 ">
            <div class="container-fluid">
                <div class="row justify-content-center mb-5">
                    <div class="col-lg-4 mb-4">
                        <div class="card p-3 text-center equal-height-card" data-aos="zoom-in">
                            <a href="#" data-bs-toggle="modal" data-bs-target="#officeLocationModal">
                                <img src="assets/images/newspaper/philexpose-map.jpg" class="img-fluid rounded mb-2" alt="Office Location Map" style="max-width: 200px; margin: 0 auto; display: block;">
                            </a>
                            <div>
                                <h5 class="fw-bold mb-1">Office Location</h5>
                                <p class="mb-0">
                                    Philippine Exposé is located at Block 9, Lot 12, Bignay Street, Mon El Subdivision, Sucat, Parañaque City.
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 mb-4">
                        <div class="card p-3 text-center equal-height-card" data-aos="zoom-in">
                            <a href="#" data-bs-toggle="modal" data-bs-target="#officeHoursModal">
                                <img src="assets/images/workinghours.jpg" class="img-fluid rounded mb-2" alt="Office Hours Map" style="max-width: 200px; margin: 0 auto; display: block;">
                            </a>
                            <div>
                                <h5 class="fw-bold mb-1">Office Hours</h5>
                                <p class="mb-0">
                                    Office hours are from 8 AM to 6 PM, Monday to Friday.
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 mb-4">
                        <div class="card p-3 text-center equal-height-card" data-aos="zoom-in">
                            <a href="#" data-bs-toggle="modal" data-bs-target="#anotherInfoModal">
                                <img src="assets/images/telephone.jpg" class="img-fluid rounded mb-2" alt="Another Info Map" style="max-width: 200px; margin: 0 auto; display: block;">
                            </a>
                            <div>
                                <h5 class="fw-bold mb-1">Office Contact Number</h5>
                                <p class="mb-0">
                                    Landline:(02)8842-8680
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="officeLocationModal" tabindex="-1" aria-labelledby="officeLocationModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-lg">
                    <div class="modal-content">
                        <div class="modal-body">
                            <img src="assets/images/newspaper/philexpose-map.jpg" class="img-fluid" alt="Full-size Office Location Image" />
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="officeHoursModal" tabindex="-1" aria-labelledby="officeHoursModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-lg">
                    <div class="modal-content">
                        <div class="modal-body">
                            <img src="assets/images/workinghours.jpg" class="img-fluid" alt="Full-size Office Hours Image" />
                        </div>
                    </div>
                </div>
            </div>


        </section>
    </main>

    <style>
        /* ... your existing styles ... */

        #about .card {
            /* ... other card styles ... */
            min-height: 300px;
            /* Adjust this value as needed */
        }

        #about .row {
            display: flex;
            flex-wrap: wrap;
            margin-top: 20px;
            /* Example top margin */
        }

        #about .col-lg-4 {
            display: flex;
        }

        #about .card {
            flex: 1;
        }

        .navbar-nav .nav-link.active {
            color: #ff0000 !important;
            font-weight: bold !important;

        }
    </style>


    <?php
    include "assets/includes/footer.php"
    ?>


    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>


    <script src="assets/bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init();
    </script>
</body>

</html>