<?php
if (isset($_POST['publish_date'])) {
    $publishedDate = htmlspecialchars($_POST['publish_date']);
} else {
    echo "No publish date was submitted.";
}
?>




<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Online Newspaper</title>

    <link rel="icon" href="dashboard0/dist/assets/images/icon1.jpg" type="image/x-icon" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" integrity="sha512-9usAa10IRO0HhonpyAIVpjrylPvoDwiPUiKdWk5t3PyolY1cOd4DSE0Ga+ri4AuTroPR5aQvXU9xC6qOPnzFeg==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="https://kit.fontawesome.com/0eff7a4a3b.js" crossorigin="anonymous"></script>
    <script defer src="assets/js/main.js"></script>

    <style>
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
            height: 10px;
            background: linear-gradient(to top, rgba(255, 255, 255, 0.8), transparent);
        }

        .card-footer a {
            display: block;
            padding: 8px 0;
            text-decoration: none;
            color: rgb(11, 11, 11);
            /* Bootstrap primary color */
        }

        .issue-dates-list li {
            margin-bottom: 5px;
            text-align: center;
            text-decoration: none;
        }

        .issue-dates-list li button {
            text-decoration: none;
            /* Remove underlines from the date buttons */
            color: rgb(8, 8, 8);
            /* Keep the link color */
            border: none;
            background: none;
            padding: 0;
            cursor: pointer;
        }

        .issue-dates-list li button:hover {
            text-decoration: none;
            font-weight: bold;
            /* Ensure no underline on hover */
        }



        .card-footer a:hover {
            text-decoration: none;
            /* Ensure no underline on hover either */
            font-weight: bold;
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
            display: flex;
            flex-direction: column;
            min-height: 130vh;
            /* Ensure the body is at least the height of the viewport */
        }

        main {
            flex: 1;
            /* This makes the main content expand to fill available space */
        }

        footer {
            margin-top: 500px;
            /* Push the footer to the bottom */
        }
    </style>
</head>

<body>

    <?php
    date_default_timezone_set('Asia/Manila');
    $philippine_datetime = date('l, F j, Y h:i:s A');
    ?>

    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container-fluid d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center">
                <span class="navbar-text text-light me-3"><?php echo $philippine_datetime; ?></span>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                    aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
            </div>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link " href="index.php">HOME</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="about.php">ABOUT US</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link " href="contactus.php">CONTACT US</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link " href="login.php">LOGIN</a>
                    </li>
                </ul>

            </div>
        </div>
    </nav>

    <main class="mt-5">
        <section id="about" class="container">
            <div class="row justify-content-center">
                <div class="col-md-3 left-column" style="margin-top:140px;">
                    <div class="mb-2" style="height: 500px; border: 1px solid #ccc;">
                        <div class="card-header mb-2" style="text-align: center;margin-top:30px;">
                            Publication Date
                        </div>

                        <input type="date" id="searchDate" class="form-control form-control-sm" onchange="searchPublicationDate()" style="text-align: center; width: 150px; margin: 0 auto; display: block;">

                        <ul class="list-unstyled issue-dates-list" id="publicationDatesList">
                            <?php
                            require_once("assets/includes/database.php");
                            $sql = "SELECT publish_date FROM newspaper ORDER BY publish_date DESC";
                            $result = $con->query($sql);

                            if ($result) {
                                if ($result->rowCount() > 0) {
                                    while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
                                        $rawDate = $row["publish_date"];
                                        $timestamp = strtotime($rawDate);
                                        $formattedDate = date("F j, Y", $timestamp);

                                        echo '<li>';
                                        echo '<form action="view.php" method="post">';
                                        echo '<input type="hidden" name="publish_date" value="' . htmlspecialchars($rawDate) . '">';
                                        echo '<button type="submit" class="btn btn-link p-0">' . htmlspecialchars($formattedDate) . '</button>';
                                        echo '</form>';
                                        echo '</li>';
                                    }
                                } else {
                                    echo "<li>No dates found</li>";
                                }
                            } else {
                                $errorInfo = $con->errorInfo();
                                echo "<li>Error executing query: " . htmlspecialchars($errorInfo[2]) . "</li>";
                            }
                            ?>
                        </ul>
                        <div class="card-footer bg-white border-top-0 p-0 text-center">
                            <a href="#">See More</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-9 right-column">
                    <div class="d-flex flex-column align-items-center">
                        <div class="d-flex justify-content-between mb-3 w-100">
                            <button id="prev-btn" class="btn btn-outline-secondary" style="height: 50px;width:50px;">
                                <i class="fas fa-arrow-circle-left" style="font-size: 30px;"></i>
                            </button>
                            <button id="next-btn" class="btn btn-outline-secondary" style=" height: 50px;width:50px;">
                                <i class="fas fa-arrow-circle-right" style="font-size: 30px;"></i>
                            </button>
                        </div>

                        <div id="book" class="book box-border">
                            <div id="p1" class="paper">
                                <div class="front">
                                    <div id="f1" class="front-content">
                                        <img class="cover-img" src="assets/images/newspaper/<?php echo $publishedDate ?>/page1.jpg" alt="Philippine Expose Cover">
                                    </div>
                                </div>
                                <div class="back">
                                    <div id="b1" class="back-content">
                                        <div class="content">
                                            <img class="contain-img-left" src="assets/images/newspaper/<?php echo $publishedDate ?>/page2.jpg" alt="Page 2 Content">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div id="p2" class="paper">
                                <div class="front">
                                    <div id="f2" class="front-content">
                                        <img class="contain-img-right" src="assets/images/newspaper/<?php echo $publishedDate ?>/page3.jpg" alt="Page 2 Cover">
                                    </div>
                                </div>
                                <div class="back">
                                    <div id="b2" class="back-content">
                                        <img class="contain-img-left" src="assets/images/newspaper/<?php echo $publishedDate ?>/page4.jpg" alt="Latest News 1">
                                    </div>
                                </div>
                            </div>

                            <div id="p3" class="paper">
                                <div class="front">
                                    <div id="f2" class="front-content">
                                        <img class="contain-img-right" src="assets/images/newspaper/<?php echo $publishedDate ?>/page5.jpg" alt="Page 2 Cover">
                                    </div>
                                </div>
                                <div class="back">
                                    <div id="b2" class="back-content">
                                        <img class="contain-img-left" src="assets/images/newspaper/<?php echo $publishedDate ?>/page6.jpg" alt="Latest News 1">
                                    </div>
                                </div>
                            </div>
                            <div id="p4" class="paper">
                                <div class="front">
                                    <div id="f2" class="front-content">
                                        <img class="contain-img-right" src="assets/images/newspaper/<?php echo $publishedDate ?>/page7.jpg" alt="Page 2 Cover">
                                    </div>
                                </div>
                                <div class="back">
                                    <div id="b2" class="back-content">
                                        <img class="contain-img-left" src="assets/images/newspaper/<?php echo $publishedDate ?>/page8.jpg" alt="Latest News 1">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer class="bg-dark text-light py-4">
        <div class="container">
            <div class="row justify-content-between align-items-center">
                <div class="col-md-6">
                    <h5 class="mb-3">Follow Us</h5>
                    <ul class="list-inline">
                        <li class="list-inline-item"><a href="#" class="text-light"><i
                                    class="fab fa-facebook-square fa-2x"></i></a></li>
                        <li class="list-inline-item"><a href="#" class="text-light"><i
                                    class="fab fa-twitter-square fa-2x"></i></a></li>
                        <li class="list-inline-item"><a href="#" class="text-light"><i
                                    class="fab fa-youtube-square fa-2x"></i></a></li>
                        <li class="list-inline-item"><a href="#" class="text-light"><i
                                    class="fab fa-instagram-square fa-2x"></i></a></li>
                        <li class="list-inline-item"><a href="#" class="text-light"><i
                                    class="fab fa-linkedin fa-2x"></i></a></li>
                    </ul>
                </div>

                <div class="col-md-6 text-md-end">
                    <p>&copy; <?php echo date("Y"); ?> Philippine Expose. All Rights Reserved.</p>
                </div>
            </div>
        </div>
    </footer>


    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.min.css">
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init();
    </script>
    <script>
        function searchPublicationDate() {
            const selectedDate = document.getElementById('searchDate').value; // Format is YYYY-MM-DD
            const dateList = document.getElementById('publicationDatesList');
            const listItems = dateList.getElementsByTagName('li');
            let foundMatch = false;

            // Convert selected date to the format Month Day, Year for comparison
            const selectedTimestamp = selectedDate ? new Date(selectedDate) : null;
            const formattedSelectedDate = selectedTimestamp ? new Intl.DateTimeFormat('en-US', {
                year: 'numeric',
                month: 'long',
                day: 'numeric'
            }).format(selectedTimestamp) : "";

            for (let i = 0; i < listItems.length; i++) {
                const listItem = listItems[i];
                const dateText = listItem.textContent.trim();

                if (formattedSelectedDate && dateText === formattedSelectedDate) {
                    listItem.style.display = "";
                    foundMatch = true;
                } else {
                    listItem.style.display = "none";
                }
            }

            // Inform the user if no matching date was found
            const noMatchMessage = document.getElementById('noMatchMessage');
            if (!foundMatch && formattedSelectedDate) {
                if (!noMatchMessage) {
                    const messageElement = document.createElement('li');
                    messageElement.id = 'noMatchMessage';
                    messageElement.textContent = 'No matching date found.';
                    messageElement.style.color = 'red';
                    messageElement.style.textAlign = 'center';
                    dateList.appendChild(messageElement);
                } else {
                    noMatchMessage.style.display = "";
                }
            } else if (noMatchMessage) {
                noMatchMessage.style.display = "none";
            }
        }
    </script>
</body>

</html>