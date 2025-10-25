<?php
require_once "assets/includes/database.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!isset($_POST['id']) || empty($_POST['id'])) {
        echo "error_no_id";
        exit();
    }

    $id = intval($_POST['id']);

    try {
        // 1. Get image path from DB
        $stmt = $con->prepare("SELECT image_path FROM news WHERE id = :id");
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        $stmt->execute();
        $news = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$news) {
            echo "error_not_found";
            exit();
        }

        $imagePath = $news['image_path'];

        // 2. Delete DB record
        $deleteStmt = $con->prepare("DELETE FROM news WHERE id = :id");
        $deleteStmt->bindParam(":id", $id, PDO::PARAM_INT);

        if ($deleteStmt->execute()) {
            // 3. Delete file if exists
            $fullPath = "assets/images/news/" . $imagePath;
            if (!empty($imagePath) && file_exists($fullPath)) {
                if (unlink($fullPath)) {
                    echo "success"; // DB + File deleted
                } else {
                    echo "success_db_only"; // DB deleted, file failed
                }
            } else {
                echo "success_db_only"; // DB deleted, no file found
            }
        } else {
            echo "error_delete_failed";
        }
    } catch (PDOException $e) {
        echo "error_db: " . $e->getMessage();
    }
} else {
    echo "error_invalid_request";
}
