<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Phillipine Expose</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.min.css">
    <link rel="icon" href="dashboard0/dist/assets/images/icon1.jpg" type="image/x-icon" />
    <link href="assets/bootstrap-5.3.8-dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" integrity="sha512-9usAa10IRO0HhonpyAIVpjrylPvoDwiPUiKdWk5t3PyolY1cOd4DSE0Ga+ri4AuTroPR5aQvXU9xC6qOPnzFeg==" crossorigin="anonymous" referrerpolicy="no-referrer" />


    <style>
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

        #about .row {
            display: block;
            /* Override Bootstrap's row display */
        }

        #about .col-12 {
            /* Changed from #about .col-md-4 to take full width */
            width: 100%;
            margin-bottom: 20px;
        }

        #about .card {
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
            overflow-x: hidden;
            /* <--- THIS IS THE KEY FIX */
            display: flex;
            flex-direction: column;
            min-height: 100vh;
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
    </style>
</head>

<body>

    <?php
    date_default_timezone_set('Asia/Manila');
    $philippine_datetime = date('l, F j, Y h:i:s A');
    ?>

    <?php include "assets/includes/navbar-about.php" ?>

    <main>
        <section id="about" class="container py-5 mt-5">
            <h2 class="text-center mb-4">About Us</h2>
            <div class="row">
                <div class="col-12 mb-4" data-aos="fade-right" data-aos-delay="300">
                    <div class="card shadow-sm">
                        <img src="assets/images/edna1.jpg" class="card-img-left" alt="Our Team Member 1"
                            style="max-height: 530px;width:auto; object-fit: cover;">
                        <div class="card-body">
                            <h5 class="card-title" style="font-size: 3em;">Mrs. Edna Cuyno</h5>
                            <h5 class="card-title" style="font-size: 2em;">Founder & Publisher of PHILIPPINE EXPOSÉ</h5>
                            <div class=" text-scroll-container">
                                <p class="card-text initial-text">
                                    Mrs. Edna Cuyno, the publisher and founder of PHILIPPINE EXPOSÉ, is committed to
                                    the
                                    dissemination of investigative journalism that reveals the truth and illuminates
                                    the
                                    most significant issues. Mrs. Cuyno, who has a wealth of experience in the media
                                    industry,
                                    founded PHILIPPINE EXPOSÉ as a weekly publication with the objective of providing
                                    accurate, efficient news of both local and global events.
                                </p>
                                <p class="card-text initial-text">
                                    PHILIPPINE EXPOSÉ has developed into a respected voice in the media landscape
                                    under the leadership of Mrs. Cuyno. Every issue is a tribute to her dedication
                                    to social justice, accountability, and transparency, as the stories are not only
                                    researched thoroughly but also offer critical insights into the social issues
                                    that shape the world. Mrs. Cuyno is firm in her conviction that journalism is an
                                    effective means for social transformation, and she guarantees that PHILIPPINE
                                    EXPOSÉ remains at the center of media integrity.
                                </p>
                                <p class="card-text initial-text">
                                    PHILIPPINE EXPOSÉ seeks to engage, inform, and encourage its readers each week
                                    by providing stories that transcend the meaningless, thereby inspiring meaningful
                                    conversations and motivating action. Mrs. Cuyno's objective for the publication
                                    is to establish a platform where essential news can be shared and authoritative
                                    voices
                                    are acknowledged, thereby contributing to the development of a more informed,
                                    mindful, and accountable society.
                                </p>
                                <p class="card-text initial-text">
                                    PHILIPPINE EXPOSÉ's leadership continues to act as a catalyst for positive
                                    change, empowering individuals to make informed decisions and influencing public
                                    discourse.
                                    <span id="collapseAbout1" class="collapse">Learn more about their expertise
                                        and experience.</span>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12 mb-4" data-aos="fade-left" data-aos-delay="300">
                    <div class="card shadow-sm">
                        <img src="assets/images/papi.jpg" class="card-img-left" alt="Our Team Member 1"
                            style="max-height: 430px;width:400px; object-fit: cover;">
                        <div class="card-body">
                            <h5 class="card-title text-center" style="font-size: 3em;">Member of the Publishers of the Philippines, Inc. (PAPI)</h5>
                            <div class=" text-scroll-container">
                                <p class="card-text initial-text">
                                    PHILIPPINE EXPOSÉ is a member of the Publishers of the Philippines, Inc. (PAPI),
                                    a
                                    prestigious organization that is committed to enhancing the press's influence in
                                    the
                                    development of a democratic and informed society. We are members of PAPI, a
                                    group
                                    of reputable media organizations that are dedicated to the advancement of ethical
                                    journalism, media freedom, and the preservation of press rights in the
                                    Philippines.</p>
                                <p class="card-text initial-text">
                                    The continuous dedication of PHILIPPINE EXPOSÉ to maintaining the highest
                                    standards
                                    of editorial integrity, transparency, and professionalism in every story we
                                    publish
                                    is reflected in our membership in PAPI. We support our dedication to providing
                                    the
                                    public with responsible, unbiased, and impactful journalism that contributes to
                                    the
                                    development of a more informed and better-informed society by coordinating with
                                    our
                                    fellow members.</p>
                                <p class="card-text initial-text">
                                    PAPI also contributes to the ongoing development of the Philippine media
                                    landscape
                                    by advocating for press freedom and the critical role that the media plays in
                                    promoting accountability and good governance.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>


                <div class="col-12 mb-4" data-aos="fade-right" data-aos-delay="300">
                    <div class="card shadow-sm" style="display: flex; align-items: center;">
                        <img src="assets/images/dti1.jpg" class="card-img-left" alt="Our Team Member 1"
                            style="max-height: 680px;width:1000px; object-fit: cover;">
                        <div class="card-body">
                            <h5 class="card-title text-center" style="font-size: 3em;">Officially Registered with the Department of Trade and Industry (DTI)</h5>
                            <div class="text-scroll-container">
                                <p class="card-text initial-text" style="margin-top: 0;">
                                    PHILIPPINE EXPOSÉ is officially registered with the Department of Trade and Industry (DTI), operating under all legal and regulatory requirements for business and media entities in the Philippines. This registration affirms our commitment to operating as a legitimate and transparent publication, fully compliant with national business laws and ethical standards.</p>

                                <p class="card-text initial-text">
                                    Being DTI-registered not only strengthens our credibility as a weekly newspaper but also assures our readers, partners, and stakeholders that PHILIPPINE EXPOSÉ is a recognized and accountable institution in the Philippine media landscape.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>


                <div class="col-12 mb-4" data-aos="fade-right" data-aos-delay="300">
                    <div class="card shadow-sm" style="display: flex; align-items: center;">
                        <img src="assets/images/mayorspermit1.jpg" class="card-img-left" alt="Our Team Member 1"
                            style="max-height: 680px;width:1000px; object-fit: cover;">
                        <div class="card-body">
                            <h5 class="card-title text-center" style="font-size: 3em;">Local Government Accreditation</h5>
                            <div class="text-scroll-container">
                                <p class="card-text initial-text" style="margin-top: 0;">
                                    PHILIPPINE EXPOSÉ operates with a valid Mayor’s Permit, issued by the local government unit (LGU) where our business is based. This permit serves as official authorization for our newspaper to conduct operations within the city or municipality, in full compliance with local ordinances and regulatory requirements.

                                <p class="card-text initial-text">
                                    Securing a Mayor’s Permit reflects our commitment to lawful, transparent business practices and ensures that PHILIPPINE EXPOSÉ functions as a legitimate and accountable media organization within our community.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <?php
    include "assets/includes/footer.php"
    ?>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.min.css">
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>


    <script src="assets/bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init();
    </script>
</body>

</html>