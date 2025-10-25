<?php
// Include your database connection file
require_once 'assets/includes/database.php';

// The PDO connection object is now available as $con

// Fetch the latest news article
try {
    $sqlArticle = "SELECT id, publish_date, preview_box_width, preview_box_height
                   FROM news_articles
                   ORDER BY id DESC
                   LIMIT 1";
    $stmtArticle = $con->prepare($sqlArticle);
    $stmtArticle->execute();
    $article = $stmtArticle->fetch(PDO::FETCH_ASSOC);

    if ($article) {
        $previewBoxWidth = htmlspecialchars($article['preview_box_width']);
        $previewBoxHeight = htmlspecialchars($article['preview_box_height']);
        $publishDate = htmlspecialchars($article['publish_date']);
        $newsId = $article['id'];

        // Fetch images related to the current news article
        $sqlImages = "SELECT image_path, top_position, left_position, width, height
                      FROM news_images
                      WHERE news_id = :news_id";
        $stmtImages = $con->prepare($sqlImages);
        $stmtImages->bindParam(':news_id', $newsId);
        $stmtImages->execute();
        $images = $stmtImages->fetchAll(PDO::FETCH_ASSOC);

        // Fetch border boxes related to the current news article
        $sqlBorders = "SELECT top_position, left_position, width, height, image_path
                       FROM news_borders
                       WHERE news_id = :news_id";
        $stmtBorders = $con->prepare($sqlBorders);
        $stmtBorders->bindParam(':news_id', $newsId);
        $stmtBorders->execute();
        $borders = $stmtBorders->fetchAll(PDO::FETCH_ASSOC);

        // Fetch content boxes related to the current news article
        $sqlContent = "SELECT content_text, top_position, left_position, width, height, font_size, font_weight, font_style, text_decoration
                       FROM news_content
                       WHERE news_id = :news_id";
        $stmtContent = $con->prepare($sqlContent);
        $stmtContent->bindParam(':news_id', $newsId);
        $stmtContent->execute();
        $contentBoxes = $stmtContent->fetchAll(PDO::FETCH_ASSOC);
    } else {
        echo "<p>No news article found.</p>";
        exit();
    }
} catch (PDOException $e) {
    echo "Database Error: " . $e->getMessage();
    exit();
}
?>
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Phillipine Expose</title>

    <link rel="icon" href="dashboard0/dist/assets/images/icon1.jpg" type="image/x-icon" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" integrity="sha512-9usAa10IRO0HhonpyAIVpjrylPvoDwiPUiKdWk5t3PyolY1cOd4DSE0Ga+ri4AuTroPR5aQvXU9xC6qOPnzFeg==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <style>
        #previewBox {
            width: <?php echo $previewBoxWidth; ?>;
            height: <?php echo $previewBoxHeight; ?>;
            border: 1px solid #333;
            position: relative;
            background-color: #f0f0f0;
            margin: 20px auto;
            overflow: hidden;
        }

        .preview-image {
            position: absolute;
            display: block;
            z-index: 2;
            /* Ensure uploaded images are on top */
        }

        .border-image {
            position: absolute;
            display: block;
            z-index: 1;
            /* Ensure border images are behind uploaded images */
        }

        .content-preview {
            position: absolute;
            white-space: pre-wrap;
            overflow: hidden;
            z-index: 3;
            /* Ensure text is on top of images */
        }

        <?php foreach ($contentBoxes as $index => $content): ?>#content_<?php echo $index; ?> {
            top: <?php echo htmlspecialchars($content['top_position']); ?>;
            left: <?php echo htmlspecialchars($content['left_position']); ?>;
            width: <?php echo htmlspecialchars($content['width']); ?>;
            height: <?php echo htmlspecialchars($content['height']); ?>;
            font-size: <?php echo htmlspecialchars($content['font_size']); ?>;
            font-weight: <?php echo htmlspecialchars($content['font_weight']); ?>;
            font-style: <?php echo htmlspecialchars($content['font_style']); ?>;
            text-decoration: <?php echo htmlspecialchars($content['text_decoration']); ?>;
        }

        <?php endforeach; ?>@media (max-width: 767px) {

            /* Adjust breakpoint if needed */
            .col-md-2 .card-body {
                display: flex;
                flex-direction: row;
                /* Stack the items within the card-body */
            }

            .container-fluid.mt-5.d-flex.justify-content-center.align-items-center {
                flex-direction: column;
                align-items: center;
                /* Keep items centered horizontally */
            }

            .container-fluid.mt-5.d-flex.justify-content-center.align-items-center img {
                margin-right: 0 !important;
                /* Remove right margin on small screens */
                margin-bottom: 15px;
                /* Add some vertical space between images */
            }

            .col-md-2 .card-body>div:nth-child(1) {
                /* Target the "Publication Date" container */
                order: 0;
                /* Keep it at the top */
            }

            .col-md-2 .card-body>div:nth-child(2) {
                /* Target the "other news 1" container */
                order: 2;
                /* Move it to the bottom */
            }

            .col-md-2 .card-body>div:nth-child(3) {
                /* Target the "other news 2" container */
                order: 1;
                /* Move it above "other news 1" */
            }
        }

        #legalnotice {
            text-align: center;
            /* Add this line */
        }

        #legalnotice .pin_container {
            width: 100%;
            max-width: 100wh;
            margin: 0 auto;
            position: relative;
            /* Remove any padding that might add unexpected space */
            display: flex;
            /* Make it a flex container */
            justify-content: center;
            /* Center the content horizontally */
            flex-wrap: wrap;
            /* Allow items to wrap to the next line */
            padding-left: 10px;
        }

        .latest-news-container {
            margin-top: 100px;
        }

        .card {
            margin-top: 0;
            /* Reset card top margin within the latest news container */
        }

        .card2 {
            display: inline-block;
            width: var(--card2_width);
            margin: 0;
            /* Ensure no margins are interfering with packing */
            margin-bottom: var(--gap);
            /* Use the gap variable for vertical spacing if needed */
            vertical-align: top;
            box-sizing: border-box;
            /* Add a border for visualization during debugging if needed */
            /* border: 1px solid #ccc; */
        }

        .card2 img {
            display: block;
            width: 100%;
            height: auto;
        }

        .card2-content {
            padding: 15px;
        }

        .card2-title {
            margin-top: 0;
            margin-bottom: 8px;
            font-size: 1em;
            font-weight: bold;
            color: #333;
        }

        .card2-description {
            font-size: 0.85em;
            color: #666;
        }

        .issue-dates-list {
            list-style: none;
            padding: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .issue-dates-list li form button {
            border: none;
            padding: 5px 10px;
            margin-bottom: 3px;
            text-align: center;
            text-decoration: none;
            color: inherit;
            width: auto;
        }

        #searchDate {
            margin-bottom: 5px;
            width: 80%;
            margin-left: auto;
            margin-right: auto;
            display: block;
        }

        .issue-dates-list li form button:hover {
            background-color: #f9f9f9;
            color: #FF6666;
        }

        .issue-dates-list-container {
            border: 1px solid #eee;
            border-radius: 5px;
            padding: 10px;
        }

        .card-body>.mb-2 {
            border: 1px solid #ccc;
            padding: 10px;
            border-radius: 5px;
            display: flex;
            flex-direction: column;
            align-items: stretch;
        }

        #searchDate {
            margin-bottom: 5px;
        }

        .card-footer a {
            display: block;
            padding: 8px 0;
            text-decoration: none;
            color: black;
        }

        .card-footer a:hover {
            border-top: 1px solid #eee;
            border-radius: 0 0 5px 5px;
            text-decoration: none;
            color: black;
            display: block;
            text-align: center;
            padding: 8px 0;
        }

        .card-header {
            background-color: #f8f9fa;
            /* A light background color */
            color: #333;
            /* Darker text color */
            padding: 12px 15px;
            /* Add some padding around the text */
            border-bottom: 2px solid #ddd;
            /* A subtle bottom border */
            text-align: center;
            /* Center the text */
            font-size: 1.1em;
            /* Slightly larger font size */
            font-weight: bold;
            /* Make it bold */
            border-radius: 5px 5px 0 0;
            /* Rounded top corners to match the card */
            margin-bottom: 10px;
            /* Add some space below the header */
        }

        .mb-2 .card-header img {
            height: 150px;
            /* Example fixed height */
            width: 100%;
            /* Make it take the full width of the header */
            object-fit: contain;
            /* Maintain aspect ratio and cover the container */

        }

        .mb-2 .card-body img {
            height: 300px;
            /* Example fixed height */
            width: 100%;
            /* Example percentage width */
            display: block;
            /* To center the image using margin auto */
            margin: 0 auto;
            /* Center the image horizontally */
            object-fit: contain;
            /* Maintain aspect ratio and fit within the container */
        }

        /* Styles for the banner */
        .banner {
            background-color: #e9ecef;
            /* Light gray background */
            padding: 20px;
            text-align: center;
            margin-top: 20px;
            /* Add some space above the banner */
            margin-bottom: 20px;
            /* Add some space below the banner */
            border-radius: 8px;
        }

        .banner h2 {
            color: #007bff;
            /* Blue heading */
            margin-bottom: 10px;
        }

        .banner p {
            color: #555;
            font-size: 1em;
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
                        <a class="nav-link active" href="index.php">HOME</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="about.php">ABOUT US</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="contactus.php">CONTACT US</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="login.php">LOGIN</a>
                    </li>
                </ul>

            </div>
        </div>
    </nav>

    <div class="container-fluid mt-5 d-flex justify-content-center align-items-center">
        <img src="assets/images/flag.jpg" alt="" class="img-fluid mt-3" style="height: 250px; margin-right: 20px;">
        <img src="assets/images/p2.jpg" alt="" class="img-fluid mt-3">
    </div>

    <div class="container-fluid text-center">
        <div class="row">
            <h1>Latest News </h1>

            <?php if ($article): ?>
                <p>Publish Date: <?php echo $publishDate; ?></p>

                <div id="previewBox">
                    <?php foreach ($images as $image): ?>
                        <img src="<?php echo htmlspecialchars($image['image_path']); ?>"
                            alt="Preview Image"
                            class="preview-image"
                            style="
                         top: <?php echo htmlspecialchars($image['top_position']); ?>;
                         left: <?php echo htmlspecialchars($image['left_position']); ?>;
                         width: <?php echo str_replace('px', '', htmlspecialchars($image['width'])); ?>px;
                         height: <?php echo str_replace('px', '', htmlspecialchars($image['height'])); ?>px;
                    ">
                    <?php endforeach; ?>

                    <?php foreach ($borders as $index => $border): ?>
                        <img src="<?php echo htmlspecialchars($border['image_path']); ?>"
                            alt="Border Image"
                            class="border-image"
                            style="
                         top: <?php echo htmlspecialchars($border['top_position']); ?>;
                         left: <?php echo htmlspecialchars($border['left_position']); ?>;
                         width: <?php echo str_replace('px', '', htmlspecialchars($border['width'])); ?>px;
                         height: <?php echo str_replace('px', '', htmlspecialchars($border['height'])); ?>px;
                    ">
                    <?php endforeach; ?>

                    <?php foreach ($contentBoxes as $index => $content): ?>
                        <div id="content_<?php echo $index; ?>" class="content-preview" style="
                    top: <?php echo htmlspecialchars($content['top_position']); ?>;
                    left: <?php echo htmlspecialchars($content['left_position']); ?>;
                    width: <?php echo htmlspecialchars($content['width']); ?>;
                    height: <?php echo htmlspecialchars($content['height']); ?>;
                    font-size: <?php echo htmlspecialchars($content['font_size']); ?>;
                    font-weight: <?php echo htmlspecialchars($content['font_weight']); ?>;
                    font-style: <?php echo htmlspecialchars($content['font_style']); ?>;
                    text-decoration: <?php echo htmlspecialchars($content['text_decoration']); ?>;
                "><?php echo nl2br(htmlspecialchars($content['content_text'])); ?></div>
                    <?php endforeach; ?>
                </div>

            <?php endif; ?>


        </div>
    </div>
    <div id="ctaCarousel" class="carousel slide mt-5" data-bs-ride="carousel">
        <div class="carousel-inner">
            <div class="carousel-item active" style="background-color: #dc3545; color: #fff;">
                <div class="container py-5 text-center">
                    <h2>Publish Your Legal Notice Today!</h2>
                    <p class="lead">Reach a wider audience quickly and efficiently.</p>
                    <a href="login.php" class="btn btn-warning btn-lg rounded-pill">Publish Now</a>
                </div>
            </div>
            <div class="carousel-item" style="background-color: #007bff; color: #fff;">
                <div class="container py-5 text-center">
                    <h2>Sign Up & Monitor Your Legal Notices</h2>
                    <p class="lead">Track inquiries, status updates, and payment transactions in one place.</p>
                    <a href="login.php" class="btn btn-warning btn-lg rounded-pill">Sign Up Free</a>
                </div>
            </div>
            <div class="carousel-item" style="background-color: #ffc107; color: #212529;">
                <div class="container py-5 text-center">
                    <h2>Secure and Easy Online Payments</h2>
                    <p class="lead">Manage your transactions with our secure payment gateway.</p>
                    <a href="login.php" class="btn btn-danger btn-lg rounded-pill">View Payment Options</a>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid mt-4">
        <div style="border-bottom: 1px solid black;"></div>
    </div>

    <div class="banner">
        <h2 style="color:black;">Latest Legal Notice Published</h2>
        <p>Your Official Source for Legal Updates</p>
    </div>

    <section id="legalnotice">

        <div class="pin_container">
            <?php

            for ($i = 0; $i < $fileCount; $i++) {
                echo '<div class="card2">';
                echo '    <img src="assets/images/newspaper/' . $latest_date . '/legalnotice' . ($i + 1) . '.jpg" alt="assets/images/newspaper/' . $latest_date . '/legal_notice' . ($i + 1) . '.jpg ' . ($i + 1) . '">';
                echo '</div>';
            }

            ?>
        </div>
    </section>
    <footer class="bg-dark text-light py-4">
        <div class="container">
            <div class="row justify-content-between align-items-center">
                <div class="col-md-6">
                    <h5 class="mb-3">Follow Us</h5>
                    <ul class="list-inline">
                        <li class="list-inline-item"><a href="#" class="text-light"><i class="fab fa-facebook-square fa-2x"></i></a></li>
                        <li class="list-inline-item"><a href="#" class="text-light"><i class="fab fa-twitter-square fa-2x"></i></a></li>
                        <li class="list-inline-item"><a href="#" class="text-light"><i class="fab fa-youtube-square fa-2x"></i></a></li>
                        <li class="list-inline-item"><a href="#" class="text-light"><i class="fab fa-instagram-square fa-2x"></i></a></li>
                        <li class="list-inline-item"><a href="#" class="text-light"><i class="fab fa-linkedin fa-2x"></i></a></li>
                    </ul>
                </div>

                <div class="col-md-6 text-md-end">
                    <p>&copy; <?php echo date("Y"); ?> Philippine Expose. All Rights Reserved.</p>
                </div>
            </div>
        </div>
    </footer>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.min.css">


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init();
    </script>

</body>

</html>