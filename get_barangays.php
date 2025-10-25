<?php
// Include your database connection file
require_once 'assets/includes/database.php';

// Get the city/municipality code from the AJAX request
$citymunCode = isset($_GET['citymunCode']) ? $_GET['citymunCode'] : null;

if ($citymunCode) {
    try {
        // Prepare the SQL query to fetch barangays for the given city/municipality code
        $stmt = $con->prepare("SELECT brgyCode, brgyDesc FROM refbrgy WHERE citymunCode = :citymunCode ORDER BY brgyDesc");
        $stmt->bindParam(':citymunCode', $citymunCode);
        $stmt->execute();

        // Fetch all matching barangays as associative arrays
        $barangays = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Return the barangays as JSON
        header('Content-Type: application/json');
        echo json_encode($barangays);
    } catch (PDOException $e) {
        // Handle database errors
        http_response_code(500); // Internal Server Error
        echo json_encode(['error' => 'Error fetching barangays: ' . $e->getMessage()]);
    }
} else {
    // If no citymunCode is provided
    http_response_code(400); // Bad Request
    echo json_encode(['error' => 'Missing city/municipality code']);
}
