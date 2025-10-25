<?php
// Include your database connection file
require_once 'assets/includes/database.php';

// Get the region code from the AJAX request
$regCode = isset($_GET['regCode']) ? $_GET['regCode'] : null;

if ($regCode) {
    try {
        // Prepare the SQL query to fetch provinces for the given region code
        $stmt = $con->prepare("SELECT provCode, provDesc FROM refprovince WHERE regCode = :regCode ORDER BY provDesc");
        $stmt->bindParam(':regCode', $regCode);
        $stmt->execute();

        // Fetch all matching provinces as associative arrays
        $provinces = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Return the provinces as JSON
        header('Content-Type: application/json');
        echo json_encode($provinces);
    } catch (PDOException $e) {
        // Handle database errors
        http_response_code(500); // Internal Server Error
        echo json_encode(['error' => 'Error fetching provinces: ' . $e->getMessage()]);
    }
} else {
    // If no regCode is provided
    http_response_code(400); // Bad Request
    echo json_encode(['error' => 'Missing region code']);
}
