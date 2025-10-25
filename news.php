<?php
// Include your database connection file
require_once 'assets/includes/database.php';

// Pagination variables
$limit = 4; // Number of news articles per page (2 rows with 2 images each)
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// --- Fetch the total number of news articles for pagination ---
$totalNews = 0;
try {
    $stmtTotal = $con->prepare("SELECT COUNT(*) AS total FROM news");
    $stmtTotal->execute();
    $rowTotal = $stmtTotal->fetch(PDO::FETCH_ASSOC);
    $totalNews = $rowTotal['total'];
} catch (PDOException $e) {
    // Handle error
}
$totalPages = ceil($totalNews / $limit);

// --- Fetch news articles for the current page ---
$newsArticles = [];
try {
    $sql = "SELECT id, title, image_path FROM news ORDER BY published_date DESC LIMIT :limit OFFSET :offset";
    $stmt = $con->prepare($sql);
    $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
    $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    $newsArticles = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "Error fetching news: " . $e->getMessage();
}

// The rest of the PHP code remains the same, fetching other data.
// ... (code for visits, headline, and other sections)
$visits = 0;
try {
    $stmt = $con->prepare("SELECT count FROM visits WHERE id = 1");
    $stmt->execute();
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($row) {
        $visits = $row['count'];
    }
} catch (PDOException $e) {
    // Handle error, e.g., log it.
}

// --- Fetch the headline news article first ---
$headline = null;
try {
    $sqlHeadline = "SELECT id, title, content, image_path, published_date FROM news WHERE is_headline = 1 ORDER BY published_date DESC, id DESC LIMIT 1";
    $stmtHeadline = $con->prepare($sqlHeadline);
    $stmtHeadline->execute();
    $headline = $stmtHeadline->fetch(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "Error fetching headline: " . $e->getMessage();
}
$headline = null;
try {
    $sqlHeadline = "SELECT id, title, content, image_path, published_date FROM news WHERE is_headline = 1 ORDER BY published_date DESC, id DESC LIMIT 1";
    $stmtHeadline = $con->prepare($sqlHeadline);
    $stmtHeadline->execute();
    $headline = $stmtHeadline->fetch(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "Error fetching headline: " . $e->getMessage();
}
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
        // echo "<p>No news article found.</p>";
    }
} catch (PDOException $e) {
    echo "Database Error: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Philippine Expose</title>
    <link rel="icon" href="dashboard0/dist/assets/images/icon1.jpg" type="image/x-icon" />
    <link href="assets/bootstrap-5.3.8-dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.min.css">

    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        body {
            background-color: #f8f9fa;
        }

        .headline-img {
            aspect-ratio: 16/9;
            object-fit: cover;
            width: 100%;
        }

        /* --- New CSS for News Article Cards - FIXING DESIGN DAMAGE --- */
        .news-img {
            /* Ensures all images are the same height for clean rows */
            height: 300px;
            object-fit: cover;
            width: 100%;
        }

        .card-image-container {
            position: relative;
            overflow: hidden;
        }

        .card-equal-height {
            /* Remove card border for a cleaner, magazine-style look */
            border: none !important;
            border-radius: 0 !important;
        }

        .card-title-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            /* Semi-transparent dark background for title visibility */
            background-color: rgba(0, 0, 0, 0.6);
            padding: 10px 15px;
            transition: background-color 0.3s ease;
        }

        .card-equal-height:hover .card-title-overlay {
            background-color: rgba(0, 0, 0, 0.8);
        }

        .card-title-overlay h5 {
            font-size: 1.25rem;
            font-weight: 700;
        }

        /* --- Existing Styles (omitted for brevity, assume they are still here) --- */

        .other-news-img {
            height: 200px;
            object-fit: cover;
            width: 100%;
        }

        .other-news-title {
            font-size: 1.1rem;
            font-weight: bold;
            color: #333;
            transition: color 0.3s ease;
        }

        .other-news-card:hover .other-news-title {
            color: #0d6efd;
        }

        .read-more-link {
            font-weight: bold;
            color: #333;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .read-more-link:hover {
            color: #0d6efd;
            text-decoration: underline;
        }

        .legal-notice-image {
            width: 100%;
            height: auto;
            max-height: 150px;
            object-fit: contain;
        }

        /* Custom styles for the verification code inputs */
        .verification-code-input-container {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-bottom: 1rem;
        }

        .verification-code-input {
            width: 45px;
            height: 50px;
            text-align: center;
            font-size: 1.5rem;
            border: 2px solid #ced4da;
            border-radius: 0.25rem;
            font-weight: bold;
        }

        .verification-code-input::-webkit-outer-spin-button,
        .verification-code-input::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        .verification-code-input {
            -moz-appearance: textfield;
        }

        .verification-code-input:focus {
            border-color: #0d6efd;
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
            outline: none;
        }

        .modal-content {
            border-radius: 1rem;
        }

        /* New Navbar Styling */
        .navbar-custom {
            background-color: #286db1ff;
            /* Dark background color */
            padding-top: 1rem;
            padding-bottom: 1rem;
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 1000;
        }

        .navbar-container {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        /* This is the key change to make nav links inline */
        .navbar-nav {
            flex-direction: row;
            justify-content: center;
            align-items: center;
            flex-grow: 1;
        }

        .nav-links {
            display: flex;
            align-items: center;
        }

        .navbar-brand img {
            height: 50px;
            width: auto;
        }

        .nav-links .navbar-nav {
            display: inline-block;
        }

        .nav-links .nav-link {
            color: #fff;
            text-transform: uppercase;
            font-weight: bold;
            padding: 0.5rem 1rem;
        }

        .search-form {
            display: flex;
            align-items: center;
        }

        .search-input {
            border-radius: 50px;
            padding-left: 1rem;
            padding-right: 1rem;
        }

        .search-btn {
            background-color: #dc3545;
            color: #fff;
            border-radius: 50px;
            margin-left: -40px;
            padding-left: 25px;
            padding-right: 25px;
            border: none;
        }

        /* Responsive adjustments for the new navbar */


        /* Add this to your existing <style> block */

        /* --- Desktop Styles (Default) --- */

        /* Normal desktop clearance (Nav 1 height + Nav 2 height) */
        .content-clearance {
            margin-top: 130px;
        }

        /* Normal desktop position for Nav 2 */
        #secondNavbar {
            top: 100px;
        }

        /* Ensure desktop search bar is vertically centered with the logo */
        #firstNavbarContent #searchForm .search-button {
            /* Correct transform for desktop alignment */
            transform: translateY(-50%) !important;
        }


        /* --- Mobile Styles (max-width: 991.98px) --- */
        /* --- Desktop Styles (Default) --- */

        /* Normal desktop clearance (Nav 1 height + Nav 2 height) */
        .content-clearance {
            margin-top: 130px;
        }

        /* Normal desktop position for Nav 2 */
        #secondNavbar {
            top: 100px;
        }

        /* Ensure desktop search bar is vertically centered with the logo */
        #firstNavbarContent #searchForm .search-button {
            /* Correct transform for desktop alignment */
            transform: translateY(-50%) !important;
        }


        /* --- Mobile Styles (max-width: 991.98px) --- */
        /* --- Mobile Styles (max-width: 991.98px) --- */
        /* --- Mobile Styles (max-width: 991.98px) --- */
        @media (max-width: 991.98px) {

            /* 1. FORCE STACKING and CENTERING ON MOBILE (Nav 1) */
            #firstNavbarContent {
                flex-direction: column !important;
                /* Forces Logo, Search, Subscribe to stack */
                align-items: center !important;
                /* Centers the stacked items */
            }

            /* Ensure forms take up a decent width and stack cleanly */
            #searchForm,
            #subscribeForm {
                width: 90% !important;
                max-width: 90% !important;
                margin: 8px 0 !important;
                /* Add space between stacked elements */
            }

            /* 2. RECALCULATE NAV 2 POSITION */
            #secondNavbar {
                top: 210px !important;
                /* ADDED PADDING: Add vertical space around the content of the Second Navbar */
                padding: 15px 0 !important;
            }

            /* 🎯 FIX: Center the Toggler button vertically within the Second Navbar's container */
            #secondNavbar>.container-fluid {
                align-items: center !important;
            }


            /* 3. SET FINAL CONTENT CLEARANCE */
            .content-clearance {
                /* Updated margin-top to account for the new padding on Nav 2 */
                margin-top: 260px !important;
            }

            /* 4. Ensure mobile links stack when dropdown is opened (no change needed here) */
            #secondNavbarCollapse .navbar-nav {
                margin-top: 10px !important;
                flex-direction: column !important;
                align-items: center;
                padding: 10px 0;
            }

            .navbar-nav .nav-item {
                margin: 5px 0 !important;
            }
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

        @media (max-width: 991.98px) {
            .navbar {
                position: static;
            }

            .navbar-nav {
                flex-direction: column !important;
            }

            .navbar-collapse {
                width: 100%;
            }

            .navbar-toggler {
                display: block !important;
                margin-left: auto;
            }
        }

        /* Custom styles that complement Bootstrap for specific layouts and elements */
        .input-group .form-control,
        .input-group .btn {
            height: 100%;
            margin: 0;
            line-height: 1.5;
            border-radius: 0 .5rem .5rem 0;
        }

        .container {
            margin-top: 20px;
            margin-bottom: 30px;
        }
    </style>

</head>

<body>
    <?php date_default_timezone_set('Asia/Manila'); ?>

    <?php include "assets/includes/navbar-news.php" ?>

    <div class="content-clearance"></div>

    <div class="container">
        <div class="row g-4" style="margin-top: 60px;">
            <?php if (!empty($newsArticles)): ?>
                <?php foreach ($newsArticles as $row): ?>
                    <div class='col-md-6 col-12'>
                        <div class='card card-equal-height'>
                            <a href='view-news.php?id=<?php echo $row["id"]; ?>' class='text-decoration-none'>
                                <div class='card-image-container'>
                                    <?php if ($row["image_path"]): ?>
                                        <img src='assets/images/news/<?php echo htmlspecialchars($row["image_path"]); ?>' class='card-img-top news-img' alt='<?php echo htmlspecialchars($row["title"]); ?>'>
                                        <div class='card-title-overlay'>
                                            <h5 class='card-title m-0 text-white'><?php echo htmlspecialchars($row["title"]); ?></h5>
                                        </div>
                                    <?php else: ?>
                                        <div class='card-body text-center d-flex flex-column justify-content-center align-items-center'>
                                            <h5 class='card-title'><?php echo htmlspecialchars($row["title"]); ?></h5>
                                            <p class='card-text'>No image available.</p>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>No news found.</p>
            <?php endif; ?>
        </div>
    </div>

    <nav aria-label="Page navigation" class="d-flex justify-content-center mb-5">
        <ul class="pagination">
            <?php if ($page > 1): ?>
                <li class="page-item">
                    <a class="page-link" href="?page=<?php echo $page - 1; ?>" aria-label="Previous">
                        <span aria-hidden="true">&laquo;</span>
                    </a>
                </li>
            <?php endif; ?>

            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <li class="page-item <?php echo ($i == $page) ? 'active' : ''; ?>">
                    <a class="page-link" href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                </li>
            <?php endfor; ?>

            <?php if ($page < $totalPages): ?>
                <li class="page-item">
                    <a class="page-link" href="?page=<?php echo $page + 1; ?>" aria-label="Next">
                        <span aria-hidden="true">&raquo;</span>
                    </a>
                </li>
            <?php endif; ?>
        </ul>
    </nav>
    <?php
    include "assets/includes/footer.php";
    ?>


    <script src="assets/bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init();
    </script>
</body>

</html>