<?php
session_start();
$verifyEmail = $_SESSION['verify_email'] ?? '';
// Include your database connection file
// Assuming 'assets/includes/database.php' establishes a PDO connection named $con
require_once 'assets/includes/database.php';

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

// Pagination variables
$limit = 10; // Number of legal notices per page
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
// Ensure $page is at least 1
$page = max(1, $page);
$offset = ($page - 1) * $limit;

// --- Fetch the total number of legal notices for pagination ---
$totalNotices = 0;
try {
    $stmtTotal = $con->prepare("SELECT COUNT(*) AS total FROM legal_notices");
    $stmtTotal->execute();
    $rowTotal = $stmtTotal->fetch(PDO::FETCH_ASSOC);
    $totalNotices = $rowTotal['total'];
} catch (PDOException $e) {
    // Handle error
    // Consider a more robust error handling mechanism for production
}
$totalPages = ceil($totalNotices / $limit);

// Fetch the latest news article (This block seems to be from another page, but is kept as originally provided)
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
        // Initialize variables to prevent undefined errors in HTML/CSS
        $previewBoxWidth = '0px';
        $previewBoxHeight = '0px';
        $contentBoxes = [];
    }
} catch (PDOException $e) {
    echo "Database Error: " . $e->getMessage();
    exit();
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

        .navbar-nav .nav-link.active {
            color: #ff0000 !important;
            font-weight: bold !important;

        }

        .container {
            margin-top: 20px;
            margin-bottom: 30px;
        }

        /* Styles for individual legal notice cards */
        .legal-notice-card {
            display: flex;
            flex-direction: column;
            height: 100%;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.05);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            background-color: #fff;
        }

        .legal-notice-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
        }

        .legal-notice-image-container {
            width: 100%;
            height: 250px;
            /* Fixed height for the image container */
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #f8f9fa;
            /* Light background for consistency */
        }

        .legal-notice-image {
            width: 100%;
            height: 100%;
            object-fit: contain;
            /* Use 'contain' to show entire image without cropping */
            cursor: pointer;
            /* Change cursor to pointer for the direct link */
            transition: transform 0.3s ease;
        }

        .legal-notice-image:hover {
            transform: scale(1.03);
            /* Slight zoom on hover for the image */
        }

        .legal-notice-body {
            padding: 15px;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .legal-notice-title {
            font-size: 1.25rem;
            font-weight: bold;
            margin-bottom: 8px;
            line-height: 1.3;
        }

        .legal-notice-title a {
            color: #343a40;
            /* Darker color for better readability */
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .legal-notice-title a:hover {
            color: #007bff;
            /* Primary blue on hover */
        }

        .legal-notice-author {
            font-size: 0.95rem;
            color: #6c757d;
            /* Muted color for author */
            margin-bottom: 5px;
        }

        .legal-notice-publish-date {
            font-size: 0.85rem;
            color: #6c757d;
        }

        /* Adjustments for no image available */
        .no-image-placeholder {
            background-color: #e9ecef;
            color: #6c757d;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100%;
            font-size: 1rem;
            text-align: center;
        }


        /* Existing styles */
        .card-equal-height {
            display: flex;
            flex-direction: column;
            height: 100%;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }

        .card-body-equal-height {
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            max-height: 400px;
            overflow-y: auto;
        }

        .row-cols-md-2>* {
            flex-basis: calc(50% - 1rem);
        }

        .preview-content {
            overflow: visible;
            position: relative;
        }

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
        }

        .border-image {
            position: absolute;
            display: block;
            z-index: 1;
        }

        .content-preview {
            position: absolute;
            white-space: pre-wrap;
            overflow: hidden;
            z-index: 3;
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
            .col-md-2 .card-body {
                display: flex;
                flex-direction: row;
            }

            .container-fluid.mt-5.d-flex.justify-content-center.align-items-center {
                flex-direction: column;
                align-items: center;
            }

            .container-fluid.mt-5.d-flex.justify-content-center.align-items-center img {
                margin-right: 0 !important;
                margin-bottom: 15px;
            }

            .col-md-2 .card-body>div:nth-child(1) {
                order: 0;
            }

            .col-md-2 .card-body>div:nth-child(2) {
                order: 2;
            }

            .col-md-2 .card-body>div:nth-child(3) {
                order: 1;
            }
        }

        .card2 {
            display: inline-block;
            width: var(--card2_width);
            margin: 0;
            margin-bottom: var(--gap);
            vertical-align: top;
            box-sizing: border-box;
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
            color: #333;
            padding: 12px 15px;
            border-bottom: 2px solid #ddd;
            text-align: center;
            font-size: 1.1em;
            font-weight: bold;
            border-radius: 5px 5px 0 0;
            margin-bottom: 10px;
        }

        .mb-2 .card-header img {
            height: 150px;
            width: 100%;
            object-fit: contain;
        }

        .mb-2 .card-body img {
            height: 300px;
            width: 100%;
            display: block;
            margin: 0 auto;
            object-fit: contain;
        }

        .banner {
            background-color: #e9ecef;
            padding: 20px;
            text-align: center;
            margin-top: 20px;
            margin-bottom: 20px;
            border-radius: 8px;
        }

        .banner h2 {
            color: #007bff;
            margin-bottom: 10px;
        }

        .banner p {
            color: #555;
            font-size: 1em;
        }

        .card {
            overflow: hidden;
        }

        .card-title {
            font-size: 1.25rem;
            font-weight: bold;
            transition: color 0.3s ease;
        }

        .card-text-container {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background-color: rgba(0, 0, 0, 0.7);
            color: white;
            padding: 10px;
            text-align: center;
        }

        .card-img-top {
            object-fit: cover;
            height: 250px;
        }

        .card:hover .card-title {
            color: #007bff;
            cursor: pointer;
        }

        .pagination {
            justify-content: center;
            margin-top: 20px;
        }

        .page-item.active .page-link {
            background-color: #007bff;
            border-color: #007bff;
        }
    </style>
</head>

<body>
    <?php
    date_default_timezone_set('Asia/Manila');
    $philippine_datetime = date('l, F j, Y h:i:s A');
    ?>

    <?php include "assets/includes/navbar-legalnotice.php" ?>

    <div class="container-fluid mt-4">
        <div style="border-bottom: 1px solid black;"></div>
    </div>

    <div class="banner">
        <h2 style="color:black;">Latest Legal Notice Published</h2>
        <p>Your Official Source for Legal Updates</p>
    </div>

    <section id="legalnotice">
        <div class="pin_container">
            <div class="container">
                <h1>Latest Legal Notices</h1>
                <?php
                try {
                    $sql = "SELECT id, first_name, middle_name, last_name, title, file_path, publish_date
                            FROM legal_notices
                            ORDER BY publish_date DESC
                            LIMIT :limit OFFSET :offset";
                    $stmt = $con->prepare($sql);
                    $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
                    $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
                    $stmt->execute();
                    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

                    if ($results) {
                        echo '<div class="row row-cols-1 row-cols-md-2 g-4">';
                        foreach ($results as $row) {
                            $fullName = trim($row['first_name'] . ' ' . $row['middle_name'] . ' ' . $row['last_name']);
                            $viewPageUrl = "view-legalnotice.php?id=" . $row['id']; // Define the link once
                ?>
                            <div class="col">
                                <div class="legal-notice-card">
                                    <div class="legal-notice-image-container">
                                        <?php if (!empty($row['file_path'])): ?>
                                            <a href="<?php echo $viewPageUrl; ?>" class="d-block w-100 h-100 d-flex justify-content-center align-items-center">
                                                <img src="<?php echo htmlspecialchars($row['file_path']); ?>"
                                                    class="legal-notice-image"
                                                    alt="<?php echo htmlspecialchars($row['title']); ?>">
                                            </a>
                                        <?php else: ?>
                                            <div class="no-image-placeholder">No Image Available</div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="legal-notice-body">
                                        <h5 class="legal-notice-title">
                                            <a href="<?php echo $viewPageUrl; ?>">
                                                <?php echo htmlspecialchars($row['title']); ?>
                                            </a>
                                        </h5>
                                        <h6 class="legal-notice-author"><?php echo htmlspecialchars($fullName); ?></h6>
                                        <p class="legal-notice-publish-date">Published on: <?php echo htmlspecialchars($row['publish_date']); ?></p>
                                    </div>
                                </div>
                            </div>
                <?php
                        }
                        echo '</div>';
                    } else {
                        echo '<p class="alert alert-info">No legal notices found.</p>';
                    }
                } catch (PDOException $e) {
                    die("Database error: " . $e->getMessage());
                } finally {
                    // $stmt = null;
                    // $con = null;
                }
                ?>
                <nav aria-label="Page navigation">
                    <ul class="pagination">
                        <?php if ($page > 1): ?>
                            <li class="page-item">
                                <a class="page-link" href="?page=<?php echo $page - 1; ?>" aria-label="Previous">
                                    <span aria-hidden="true">&laquo;</span>
                                </a>
                            </li>
                        <?php endif; ?>

                        <?php
                        // Only show relevant page links (e.g., current, and a couple before/after)
                        $startPage = max(1, $page - 2);
                        $endPage = min($totalPages, $page + 2);

                        if ($startPage > 1) {
                            echo '<li class="page-item"><a class="page-link" href="?page=1">1</a></li>';
                            if ($startPage > 2) {
                                echo '<li class="page-item disabled"><span class="page-link">...</span></li>';
                            }
                        }

                        for ($i = $startPage; $i <= $endPage; $i++): ?>
                            <li class="page-item <?php echo ($i == $page) ? 'active' : ''; ?>">
                                <a class="page-link" href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                            </li>
                        <?php endfor; ?>

                        <?php
                        if ($endPage < $totalPages) {
                            if ($endPage < $totalPages - 1) {
                                echo '<li class="page-item disabled"><span class="page-link">...</span></li>';
                            }
                            echo '<li class="page-item"><a class="page-link" href="?page=' . $totalPages . '">' . $totalPages . '</a></li>';
                        }
                        ?>

                        <?php if ($page < $totalPages): ?>
                            <li class="page-item">
                                <a class="page-link" href="?page=<?php echo $page + 1; ?>" aria-label="Next">
                                    <span aria-hidden="true">&raquo;</span>
                                </a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </nav>
            </div>
        </div>
    </section>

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