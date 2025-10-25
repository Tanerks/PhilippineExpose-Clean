<?php
// legalnotice-delete-process.php

// Include the database connection file
require 'assets/includes/database.php'; // Adjust the path if necessary

// Function to safely delete a file
function safeDeleteFile($filePath)
{
    if (file_exists($filePath)) {
        if (unlink($filePath)) {
            return true; // File deleted successfully
        } else {
            return false; // Error deleting file
        }
    } else {
        return true; // File doesn't exist (considered success)
    }
}

// Check if the form was submitted using the POST method
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Check if the 'id' parameter exists in the POST data
    if (isset($_POST['id']) && is_numeric($_POST['id'])) {
        // Sanitize the ID to prevent SQL injection
        $id = (int)$_POST['id'];

        try {
            // 1. Retrieve the image filename from the database before deleting the record
            $selectSql = "SELECT file_path FROM legal_notices WHERE id = :id";
            $selectStmt = $con->prepare($selectSql);
            $selectStmt->bindParam(':id', $id, PDO::PARAM_INT);
            $selectStmt->execute();
            $result = $selectStmt->fetch(PDO::FETCH_ASSOC);

            if ($result && $result['file_path']) {
                $imagePathToDelete = 'assets/images/legalnotice/' . $result['file_path']; // Construct full path
            } else {
                $imagePathToDelete = null; // No image associated with the record
            }

            // 2. SQL query to delete the legal notice from the database
            $sql = "DELETE FROM legal_notices WHERE id = :id";
            $stmt = $con->prepare($sql);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();

            // Check if the deletion was successful
            if ($stmt->rowCount() > 0) {
                $deletionSuccess = true;
                $message = "Legal notice deleted successfully.";
                // 3. Delete the image file if it exists
                if ($imagePathToDelete) {
                    if (safeDeleteFile($imagePathToDelete)) {
                        $message .= " Associated image deleted successfully.";
                    } else {
                        $message = "Legal notice deleted successfully, but error deleting the image.";
                        $deletionSuccess = false; //set to false because there is an error.
                    }
                } else {
                    $message .= " No associated image found.";
                }
                //set success or error.
                if ($deletionSuccess) {
                    header("Location: dashboard-legalnotice.php?success=true&message=" . urlencode($message));
                } else {
                    header("Location: dashboard-legalnotice.php?error=true&message=" . urlencode($message));
                }

                exit();
            } else {
                $message = "Error: Unable to delete legal notice. It may not exist.";
                header("Location: dashboard-legalnotice.php?error=true&message=" . urlencode($message));
                exit();
            }
        } catch (PDOException $e) {
            // Handle database errors
            $message = "Database error: " . $e->getMessage();
            header("Location: dashboard-legalnotice.php?error=true&message=" . urlencode($message));
            exit(); //important to add exit()
        } finally {
            // Close the database connection
            $stmt = null;
            $con = null;
        }
    } else {
        // If the 'id' parameter is missing or invalid, display an error message
        $message = "Error: Invalid request. Missing or invalid ID.";
        header("Location: dashboard-legalnotice.php?error=true&message=" . urlencode($message));
        exit();
    }
} else {
    // If the request method is not POST, display an error message
    $message = "Error: Invalid request method.";
    header("Location: dashboard-legalnotice.php?error=true&message=" . urlencode($message));
    exit();
}
