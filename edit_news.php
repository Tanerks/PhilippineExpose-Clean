<?php
include 'assets/includes/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $newsId = $_POST['id'];

    try {
        $sql = "SELECT title, published_date, content, image_path FROM news WHERE id = :id";
        $stmt = $con->prepare($sql);
        $stmt->bindParam(':id', $newsId, PDO::PARAM_INT);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($result) {
            echo json_encode([
                'title' => $result['title'],
                'published_date' => $result['published_date'],
                'content' => $result['content'],
                'image_path' => $result['image_path']
            ]);
        } else {
            echo json_encode(['error' => 'News record not found.']);
        }
    } catch (PDOException $e) {
        echo json_encode(['error' => $e->getMessage()]);
    }
} else {
    echo json_encode(['error' => 'Invalid request.']);
}
