<?php
ob_start(); // Add this to the very beginning (optional)
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);
ini_set('error_log', '/path/to/your/error_log.txt'); // CHANGE THIS TO YOUR ACTUAL LOG FILE PATH
header('Content-Type: application/json');

require_once 'vendor/autoload.php';
include 'assets/includes/database.php'; // Your PDO connection

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_token'])) {
    $idToken = $_POST['id_token'];
    error_log("Received ID token: $idToken"); // Log the ID token
    $client = new Google\Client(['client_id' => '1013224873425-2t7op3mg1ja4sc3sdnb7gre5kfndh7vu.apps.googleusercontent.com']);

    try {
        $payload = $client->verifyIdToken($idToken);
        if ($payload) {
            $googleUserId = $payload['sub'];
            $email = $payload['email'];
            $name = $payload['name'];

            // Split the full name into parts
            $nameParts = explode(' ', $name);
            $firstName = isset($nameParts[0]) ? $nameParts[0] : '';
            $lastName = isset($nameParts[count($nameParts) - 1]) ? $nameParts[count($nameParts) - 1] : '';
            $middleName = '';
            if (count($nameParts) > 2) {
                $middleParts = array_slice($nameParts, 1, count($nameParts) - 2);
                $middleName = implode(' ', $middleParts);
            }

            // Check if the user exists in your database (e.g., by google_user_id)
            $stmt = $con->prepare("SELECT id FROM users WHERE google_user_id = :google_user_id");
            $stmt->bindParam(':google_user_id', $googleUserId);
            $stmt->execute();
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            error_log("User " . ($user ? "found" : "not found") . " in database."); // Log user existence

            if (!$user) {
                // User does not exist, create a new user
                $insertStmt = $con->prepare("INSERT INTO users (google_user_id, email, first_name, middle_name, last_name, registration_date) VALUES (:google_user_id, :email, :first_name, :middle_name, :last_name, NOW())");
                $insertStmt->bindParam(':google_user_id', $googleUserId);
                $insertStmt->bindParam(':email', $email);
                $insertStmt->bindParam(':first_name', $firstName);
                $insertStmt->bindParam(':middle_name', $middleName);
                $insertStmt->bindParam(':last_name', $lastName);
                if ($insertStmt->execute()) {
                    $userId = $con->lastInsertId();
                    $_SESSION['user_id'] = $userId;
                    session_write_close(); // Explicitly save the session
                    error_log("New user registered and session set with user ID: $userId"); // Log session setting
                    echo json_encode(['status' => 'success', 'message' => 'New Google user registered and logged in']);
                } else {
                    $errorInfo = $insertStmt->errorInfo();
                    error_log("Error registering new Google user: " . $errorInfo[2] . ". Query: " . $insertStmt->queryString); // Log query and error
                    echo json_encode(['status' => 'error', 'message' => 'Error registering new Google user: ' . $errorInfo[2]]);
                }
            } else {
                // User exists, log them in by setting the session
                $_SESSION['user_id'] = $user['id'];
                session_write_close();  // Explicitly save the session
                error_log("User logged in. Session set with user ID: " . $user['id']); // Log session setting
                echo json_encode(['status' => 'success', 'message' => 'Google user logged in']);
            }
        } else {
            error_log('Invalid Google ID token');
            echo json_encode(['status' => 'error', 'message' => 'Invalid Google ID token']);
        }
    } catch (Google\Exception $e) {
        error_log("Google token verification failed: " . $e->getMessage()); // Log the exception
        echo json_encode(['status' => 'error', 'message' => 'Google token verification failed: ' . $e->getMessage()]);
    }
} else {
    error_log('Invalid request');
    echo json_encode(['status' => 'error', 'message' => 'Invalid request']);
}
