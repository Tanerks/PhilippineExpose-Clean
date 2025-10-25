<?php
// Include your database connection file
require_once 'assets/includes/database.php';

// The PDO connection object is now available as $con

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve and sanitize the publish date
    $publishDate = isset($_POST['publishDate']) ? htmlspecialchars($_POST['publishDate']) : null;

    // Handle the uploaded images
    $imagePaths = [];
    $imageTops = $_POST['imageTop'] ?? [];
    $imageLefts = $_POST['imageLeft'] ?? [];
    $imageWidths = $_POST['imageWidth'] ?? [];
    $imageHeights = $_POST['imageHeight'] ?? [];

    echo "<pre>FILES Array:\n";
    print_r($_FILES['imageUpload']);
    echo "</pre>";

    if (isset($_FILES['imageUpload']) && is_array($_FILES['imageUpload']['error'])) {
        $numFiles = count($_FILES['imageUpload']['name']);
        for ($i = 0; $i < $numFiles; $i++) {
            echo "<p>Processing image " . ($i + 1) . "</p>";
            if ($_FILES['imageUpload']['error'][$i] == 0) {
                $targetDir = "assets/images/headlines/";
                if (!is_dir($targetDir)) {
                    mkdir($targetDir, 0755, true);
                }
                $originalFilename = basename($_FILES['imageUpload']['name'][$i]);
                $imageFileType = strtolower(pathinfo($originalFilename, PATHINFO_EXTENSION));
                $newFilename = '';
                if ($publishDate) {
                    $newFilename .= str_replace('-', '', $publishDate) . '_';
                }
                $newFilename .= ($i + 1) . '.' . $imageFileType;
                $targetFile = $targetDir . $newFilename;

                $tempFile = $_FILES['imageUpload']['tmp_name'][$i];
                $moved = move_uploaded_file($tempFile, $targetFile);

                if ($moved) {
                    $imagePaths[] = htmlspecialchars($targetFile);
                    echo "<p style='color: green;'>Image " . ($i + 1) . " moved successfully to: " . htmlspecialchars($targetFile) . "</p>";
                    // You might want to store $imagePaths in your database later
                } else {
                    $error = error_get_last();
                    echo "<p style='color: red;'>Error moving uploaded image " . ($i + 1) . ".</p>";
                    echo "<p style='color: red;'>Temporary File: " . htmlspecialchars($tempFile) . "</p>";
                    echo "<p style='color: red;'>Target File: " . htmlspecialchars($targetFile) . "</p>";
                    if ($error !== null) {
                        echo "<p style='color: red;'>PHP Error: " . htmlspecialchars($error['message']) . "</p>";
                    }
                }
            } elseif ($_FILES['imageUpload']['error'][$i] != 4) { // Ignore UPLOAD_ERR_NO_FILE for optional uploads
                echo "<p style='color: orange;'>Error uploading image " . ($i + 1) . ": " . ($_FILES['imageUpload']['error'][$i] ?? 'Unknown error') . "</p>";
            }
        }
    } else {
        echo "<p>No images were uploaded or an error occurred with the image upload array.</p>";
    }

    // Retrieve preview box dimensions
    $previewBoxWidth = isset($_POST['previewBoxWidth']) ? htmlspecialchars($_POST['previewBoxWidth']) : null;
    $previewBoxHeight = isset($_POST['previewBoxHeight']) ? htmlspecialchars($_POST['previewBoxHeight']) : null;

    // Retrieve border box data
    $borderTops = $_POST['borderTop'] ?? [];
    $borderLefts = $_POST['borderLeft'] ?? [];
    $borderWidths = $_POST['borderWidth'] ?? [];
    $borderHeights = $_POST['borderHeight'] ?? [];

    try {
        // Prepare the SQL INSERT statement for the main news article
        $sql = "INSERT INTO news_articles (publish_date, preview_box_width, preview_box_height)
                        VALUES (:publish_date, :preview_box_width, :preview_box_height)";
        $stmt = $con->prepare($sql);
        $stmt->bindParam(':publish_date', $publishDate);
        $stmt->bindParam(':preview_box_width', $previewBoxWidth);
        $stmt->bindParam(':preview_box_height', $previewBoxHeight);
        $stmt->execute();

        $newsId = $con->lastInsertId();

        // Insert image information into the news_images table
        foreach ($imagePaths as $index => $path) {
            $imageTop = isset($imageTops[$index]) ? htmlspecialchars($imageTops[$index]) : null;
            $imageLeft = isset($imageLefts[$index]) ? htmlspecialchars($imageLefts[$index]) : null;
            $imageWidth = isset($imageWidths[$index]) ? htmlspecialchars($imageWidths[$index]) : null;
            $imageHeight = isset($imageHeights[$index]) ? htmlspecialchars($imageHeights[$index]) : null;

            $sqlImage = "INSERT INTO news_images (news_id, image_path, top_position, left_position, width, height)
                                            VALUES (:news_id, :image_path, :top_position, :left_position, :width, :height)";
            $stmtImage = $con->prepare($sqlImage);
            $stmtImage->bindParam(':news_id', $newsId);
            $stmtImage->bindParam(':image_path', $path);
            $stmtImage->bindParam(':top_position', $imageTop);
            $stmtImage->bindParam(':left_position', $imageLeft);
            $stmtImage->bindParam(':width', $imageWidth);
            $stmtImage->bindParam(':height', $imageHeight);
            $stmtImage->execute();
        }

        // Insert border box information into the news_borders table
        foreach ($borderTops as $index => $top) {
            $borderLeft = isset($borderLefts[$index]) ? htmlspecialchars($borderLefts[$index]) : null;
            $borderWidth = isset($borderWidths[$index]) ? htmlspecialchars($borderWidths[$index]) : null;
            $borderHeight = isset($borderHeights[$index]) ? htmlspecialchars($borderHeights[$index]) : null;

            $sqlBorder = "INSERT INTO news_borders (news_id, top_position, left_position, width, height, image_path)
                                            VALUES (:news_id, :top_position, :left_position, :width, :height, :image_path)";
            $stmtBorder = $con->prepare($sqlBorder);
            $stmtBorder->bindParam(':news_id', $newsId);
            $stmtBorder->bindParam(':top_position', $top);
            $stmtBorder->bindParam(':left_position', $borderLeft);
            $stmtBorder->bindParam(':width', $borderWidth);
            $stmtBorder->bindParam(':height', $borderHeight);
            $borderImagePath = 'assets/images/shapes/border.jpg'; // Assign the string to a variable
            $stmtBorder->bindParam(':image_path', $borderImagePath); // Pass the variable
            $stmtBorder->execute();
        }

        // Handle the content boxes
        $i = 1;
        while (isset($_POST['contentInput_' . $i])) {
            // Retrieve the content and decode HTML entities.
            $content = isset($_POST['contentInput_' . $i]) ? html_entity_decode($_POST['contentInput_' . $i], ENT_QUOTES, 'UTF-8') : null;

            $contentTop = isset($_POST['contentPreview_' . $i . '_top']) ? htmlspecialchars($_POST['contentPreview_' . $i . '_top']) : null;
            $contentLeft = isset($_POST['contentPreview_' . $i . '_left']) ? htmlspecialchars($_POST['contentPreview_' . $i . '_left']) : null;
            $contentWidth = isset($_POST['contentPreview_' . $i . '_width']) ? htmlspecialchars($_POST['contentPreview_' . $i . '_width']) : null;
            $contentHeight = isset($_POST['contentPreview_' . $i . '_height']) ? htmlspecialchars($_POST['contentPreview_' . $i . '_height']) : null;
            $contentFontSize = isset($_POST['fontSizeContent_' . $i]) ? htmlspecialchars($_POST['fontSizeContent_' . $i]) : null;
            $contentFontWeight = isset($_POST['fontWeightContent_' . $i]) ? htmlspecialchars($_POST['fontWeightContent_' . $i]) : null;
            $contentFontStyle = isset($_POST['fontStyleContent_' . $i]) ? htmlspecialchars($_POST['fontStyleContent_' . $i]) : null;
            $contentTextDecoration = isset($_POST['textDecorationContent_' . $i]) ? htmlspecialchars($_POST['textDecorationContent_' . $i]) : null;

            // Prepare the SQL INSERT statement for content boxes
            $sqlContent = "INSERT INTO news_content (news_id, content_text, top_position, left_position, width, height, font_size, font_weight, font_style, text_decoration)
                                            VALUES (:news_id, :content_text, :top_position, :left_position, :width, :height, :font_size, :font_weight, :font_style, :text_decoration)";
            $stmtContent = $con->prepare($sqlContent);
            $stmtContent->bindParam(':news_id', $newsId);
            $stmtContent->bindParam(':content_text', $content); // Use the decoded content here.
            $stmtContent->bindParam(':top_position', $contentTop);
            $stmtContent->bindParam(':left_position', $contentLeft);
            $stmtContent->bindParam(':width', $contentWidth);
            $stmtContent->bindParam(':height', $contentHeight);
            $stmtContent->bindParam(':font_size', $contentFontSize);
            $stmtContent->bindParam(':font_weight', $contentFontWeight);
            $stmtContent->bindParam(':font_style', $contentFontStyle);
            $stmtContent->bindParam(':text_decoration', $contentTextDecoration);
            $stmtContent->execute();

            $i++;
        }

        // Redirect to the form page after successful processing
        header("Location: dashboard-headline.php"); // Use a GET parameter to indicate success
        exit(); // Make sure to exit to prevent further execution
    } catch (PDOException $e) {
        echo "Database Error: " . $e->getMessage();
    }
} else {
    echo "<p>No data received.</p>";
}
