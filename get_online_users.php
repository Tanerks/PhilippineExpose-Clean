<?php
// Include your database connection file
require 'assets/includes/database.php';

// Check for a valid database connection
if (!$con) {
    die("Connection failed: Database connection error.");
}

// Prepare the SQL query to select users who were active within the last 5 minutes
// and concatenate their full names.
$stmtOnlineUsers = $con->prepare("
    SELECT CONCAT(first_name, ' ', middle_name, ' ', last_name) AS full_name
    FROM users
    WHERE last_activity >= (NOW() - INTERVAL 5 MINUTE)
");

$onlineUsers = [];
try {
    $stmtOnlineUsers->execute();
    while ($row = $stmtOnlineUsers->fetch(PDO::FETCH_ASSOC)) {
        // Trim any extra spaces from the concatenated name
        $onlineUsers[] = trim($row['full_name']);
    }
} catch (PDOException $e) {
    // Log the error but don't show it to the user
    error_log("Database query failed: " . $e->getMessage());
    // Send a generic error message
    echo json_encode(['error' => 'An error occurred while fetching online users.']);
    exit;
}

// Set the content type to JSON and echo the result
header('Content-Type: application/json');
echo json_encode($onlineUsers);

// Close the database connection
$con = null;
