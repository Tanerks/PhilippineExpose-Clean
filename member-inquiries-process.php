<?php
session_start(); // Start the session if not already started

// Enable error reporting for debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Check if the user ID is available in the session
if (!isset($_SESSION['user_id'])) { // Assuming your user ID is stored as 'id' in the session
    // Redirect to login or handle unauthorized access
    header("Location: dashboard-member.php"); // Replace with your login page
    exit();
}

// Get the user ID from the session
$userId = $_SESSION['user_id'];

// Include database connection
require_once 'assets/includes/database.php';

$uploadDir = "assets/images/inquiries/";

echo "<h2>Debugging Information:</h2>"; // Add a heading for clarity
echo "User ID: " . htmlspecialchars($userId) . "<br>";
echo "Upload Directory: " . htmlspecialchars($uploadDir) . "<br>";
echo "Request Method: " . htmlspecialchars($_SERVER["REQUEST_METHOD"]) . "<br>";
echo "<pre>";
print_r($_FILES);
echo "</pre>";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $subject = $_POST["subject"];
    $message = $_POST["message"];
    $dateCreated = date("YmdHis");
    $pangilanUploadBase = "picture";

    try {
        // Prepare SQL statement to insert inquiry data
        $sql = "INSERT INTO inquiries (user_id, subject, message, date_sent) VALUES (:user_id, :subject, :message, NOW())";
        $stmt = $con->prepare($sql);
        $stmt->bindParam(':user_id', $userId, PDO::PARAM_INT);
        $stmt->bindParam(':subject', $subject);
        $stmt->bindParam(':message', $message);
        $stmt->execute();
        $inquiryId = $con->lastInsertId();

        echo "Inquiry submitted successfully! Inquiry ID: " . $inquiryId . "<br>";

        // Handle file uploads
        if (isset($_FILES["fileUpload"]) && !empty($_FILES["fileUpload"]["name"][0])) {
            $totalFiles = count($_FILES["fileUpload"]["name"]);
            for ($i = 0; $i < $totalFiles; $i++) {
                $originalFileName = basename($_FILES["fileUpload"]["name"][$i]);
                $fileType = pathinfo($originalFileName, PATHINFO_EXTENSION);
                $pangilanUpload = $pangilanUploadBase . "_" . ($i + 1);
                $newFileName = $userId . "_" . $dateCreated . "_" . $originalFileName . "_" . $pangilanUpload . "." . $fileType;
                $targetFilePath = $uploadDir . $newFileName;

                echo "Attempting to upload file: " . htmlspecialchars($originalFileName) . "<br>";
                echo "Temporary file path: " . htmlspecialchars($_FILES["fileUpload"]["tmp_name"][$i]) . "<br>";
                echo "Target file path: " . htmlspecialchars($targetFilePath) . "<br>";

                $allowTypes = array('jpg', 'jpeg', 'png', 'gif');
                if (in_array($fileType, $allowTypes)) {
                    if (move_uploaded_file($_FILES["fileUpload"]["tmp_name"][$i], $targetFilePath)) {
                        echo "File '" . htmlspecialchars($originalFileName) . "' moved to: " . htmlspecialchars($targetFilePath) . "<br>";
                        $sqlAttachment = "INSERT INTO attachments (inquiry_id, file_path, file_name, uploaded_on) VALUES (:inquiry_id, :file_path, :original_name, NOW())";
                        $stmtAttachment = $con->prepare($sqlAttachment);
                        $stmtAttachment->bindParam(':inquiry_id', $inquiryId, PDO::PARAM_INT);
                        $stmtAttachment->bindParam(':file_path', $targetFilePath);
                        $stmtAttachment->bindParam(':original_name', $originalFileName);
                        try {
                            $stmtAttachment->execute();
                            echo "Attachment details saved to database.<br>";
                        } catch (PDOException $e) {
                            echo "Database Error saving attachment: " . $e->getMessage() . "<br>";
                        }
                    } else {
                        echo "Error moving file '" . htmlspecialchars($originalFileName) . "' from temporary location.<br>";
                    }
                } else {
                    echo "Invalid file type for: " . htmlspecialchars($originalFileName) . ". Allowed types: jpg, jpeg, png, gif<br>";
                }
            }
        } else {
            echo "No file uploaded.<br>"; // Added message when no file is detected
        }

        // Redirect on success
        header("Location:dashboard-member-inquiries.php?inquiry_submitted=success");
        exit();
    } catch (PDOException $e) {
        echo "<h2>Database Error:</h2>";
        echo "Error Message: " . $e->getMessage() . "<br>";
        echo "SQL Query: " . $sql . "<br>";
        // Redirect on error
        header("Location: dashboard-member-inquiries.php?inquiry_error=database");
        exit();
    }
} else {
    echo "This script should only be accessed via POST method.<br>";
    header("Location: dashboard-member-inquries.php");
    exit();
}
