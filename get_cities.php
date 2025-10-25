<?php
// Include your database connection file
require_once 'assets/includes/database.php';

// Get the province code from the AJAX request
$provCode = isset($_GET['provCode']) ? $_GET['provCode'] : null;

if ($provCode) {
    try {
        // Prepare the SQL query to fetch cities for the given province code
        $stmt = $con->prepare("SELECT citymunCode, citymunDesc FROM refcitymun WHERE provCode = :provCode ORDER BY citymunDesc");
        $stmt->bindParam(':provCode', $provCode);
        $stmt->execute();

        // Fetch all matching cities as associative arrays
        $cities = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Return the cities as JSON
        header('Content-Type: application/json');
        echo json_encode($cities);
    } catch (PDOException $e) {
        // Handle database errors
        http_response_code(500); // Internal Server Error
        echo json_encode(['error' => 'Error fetching municipalities: ' . $e->getMessage()]);
    }
} else {
    // If no provCode is provided
    http_response_code(400); // Bad Request
    echo json_encode(['error' => 'Missing province code']);
}
