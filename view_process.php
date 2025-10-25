<?php
require_once("assets/includes/database.php");

if (isset($_POST['publish_date'])) {
    $selected_date = $_POST['publish_date'];
    $date_folder = date('Y-m-d', strtotime($selected_date));
    $base_path = 'assets/images/newspaper/' . $date_folder . '/';

    // Function to check if a page exists and generate the image tag
    function displayPage($pageNumber, $side, $basePath, $altText)
    {
        $filePath = $basePath . 'page' . $pageNumber . '.jpg';
        if (file_exists($filePath)) {
            $class = ($side === 'left') ? 'contain-img-left' : 'contain-img-right';
            return '<img class="' . $class . '" src="' . htmlspecialchars($filePath) . '" alt="' . htmlspecialchars($altText) . '">';
        } else {
            return '<p>' . htmlspecialchars($altText) . ' not found.</p>';
        }
    }

    // Page 1 (Front Cover)
    echo '<div id="p1" class="paper">';
    echo '  <div class="front">';
    echo '    <div id="f1" class="front-content">';
    echo displayPage(1, 'front', $base_path, 'Philippine Expose Cover');
    echo '    </div>';
    echo '  </div>';
    echo '  <div class="back">';
    echo '    <div id="b1" class="back-content">';
    echo '      <div class="content">';
    echo displayPage(2, 'left', $base_path, 'Page 2 Content');
    echo '      </div>';
    echo '    </div>';
    echo '  </div>';
    echo '</div>';

    // Remaining Pages (assuming pairs)
    for ($i = 3; $i <= 8; $i += 2) {
        $pageNumberFront = $i;
        $pageNumberBack = $i + 1;
        $paperIndex = ceil($i / 2); // p2, p3, p4...

        echo '<div id="p' . $paperIndex . '" class="paper">';
        echo '  <div class="front">';
        echo '    <div id="f' . $paperIndex . '" class="front-content">';
        echo displayPage($pageNumberFront, 'right', $base_path, 'Page ' . $pageNumberFront);
        echo '    </div>';
        echo '  </div>';
        echo '  <div class="back">';
        echo '    <div id="b' . $paperIndex . '" class="back-content">';
        echo displayPage($pageNumberBack, 'left', $base_path, 'Page ' . $pageNumberBack . ' Content');
        echo '    </div>';
        echo '  </div>';
        echo '</div>';
    }
} else {
    echo "<p>No publish date was selected.</p>";
}
?>

<link rel="stylesheet" href="assets/css/style.css">
<script defer src="assets/js/main.js"></script>
<style>
    .book {
        /* Styles for your book container */
        display: flex;
        position: relative;
        perspective: 1500px;
    }

    .paper {
        width: 50%;
        height: 400px;
        position: absolute;
        top: 0;
        left: 0;
        transform-origin: left center;
        transition: transform 0.5s;
        border: 1px solid #ccc;
        background-color: white;
        display: flex;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    }

    .paper.flipped {
        transform: translateX(-100%) rotateY(-180deg);
        z-index: 1;
    }

    .front,
    .back {
        width: 100%;
        height: 100%;
        position: absolute;
        top: 0;
        left: 0;
        backface-visibility: hidden;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .back {
        transform: rotateY(180deg);
        background-color: #f7f7f7;
    }

    .front-content,
    .back-content {
        padding: 20px;
        text-align: center;
    }

    .contain-img-left,
    .contain-img-right,
    .cover-img {
        max-width: 100%;
        max-height: 100%;
        display: block;
        margin: 0 auto;
    }
</style>