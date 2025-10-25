<?php
// Assuming database.php is in assets/includes/
include 'assets/includes/database.php';

try {
    $stmt = $con->prepare("SELECT regCode AS id, regDesc AS name FROM refregion ORDER BY regDesc");
    $stmt->execute();
    $regions = $stmt->fetchAll(PDO::FETCH_ASSOC);
    header('Content-Type: application/json'); // Important: Set the correct content type
    echo json_encode($regions);
} catch (PDOException $e) {
    http_response_code(500);
    header('Content-Type: application/json');
    echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
}
