<?php
// Path to your database connection file
require_once "../../../assets/includes/database.php";

// Set the content type to application/json
header('Content-Type: application/json');

// Get the selected year from the GET request
$selectedYear = isset($_GET['year']) ? $_GET['year'] : date('Y'); // Default to current year if not provided

try {
    // SQL query to get the count of publish dates per month for the selected year
    $sql = "SELECT DATE_FORMAT(publish_date, '%Y-%m') AS publish_month, COUNT(*) AS count
            FROM newspaper
            WHERE YEAR(publish_date) = :year
            GROUP BY publish_month
            ORDER BY publish_month";

    $stmt = $con->prepare($sql);
    $stmt->bindParam(':year', $selectedYear, PDO::PARAM_INT);
    $stmt->execute();
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Create an array to hold counts for all months (0 if no publications)
    $monthlyCounts = array_fill(1, 12, 0);

    // Populate the array with the counts from the database
    foreach ($results as $row) {
        $month = intval(substr($row['publish_month'], 5, 2));
        $count = intval($row['count']);
        $monthlyCounts[$month] = $count;
    }

    // Format the data for JavaScript
    $formattedResults = [];
    for ($month = 1; $month <= 12; $month++) {
        $formattedResults[] = [
            'publish_month' => date('Y-m', strtotime($selectedYear . '-' . sprintf('%02d', $month) . '-01')),
            'count' => $monthlyCounts[$month],
        ];
    }

    // Encode the formatted results as JSON and output them
    echo json_encode($formattedResults);
} catch (PDOException $e) {
    // Handle database errors
    http_response_code(500); // Internal Server Error
    echo json_encode(['error' => 'Error fetching data: ' . $e->getMessage()]);
}
