<?php
require 'assets/includes/database.php';

// Get the selected year from the GET request (default to current year)
$selectedYear = isset($_GET['year']) ? (int)$_GET['year'] : date('Y');

try {
    $monthlyCounts = [];
    for ($month = 1; $month <= 12; $month++) {
        $monthlyCounts[sprintf('%04d-%02d', $selectedYear, $month)] = 0; // Initialize all months to 0
    }

    $sql = "SELECT DATE_FORMAT(publish_date, '%Y-%m') AS month_year, COUNT(*) AS notice_count
            FROM legal_notices
            WHERE YEAR(publish_date) = :year
            GROUP BY DATE_FORMAT(publish_date, '%Y-%m')
            ORDER BY DATE_FORMAT(publish_date, '%Y-%m')";

    $stmt = $con->prepare($sql);
    $stmt->bindParam(':year', $selectedYear, PDO::PARAM_INT);
    $stmt->execute();
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($results as $row) {
        $monthlyCounts[$row['month_year']] = (int)$row['notice_count']; // Update counts for months with data
    }

    $labels = array_keys($monthlyCounts);
    $counts = array_values($monthlyCounts);

    $data = [
        'labels' => $labels,
        'counts' => $counts,
    ];

    header('Content-Type: application/json');
    echo json_encode($data);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
} finally {
    $stmt = null;
    $con = null;
}
