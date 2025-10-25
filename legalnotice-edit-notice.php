<?php
// edit_notice-process.php

// Include the database connection file
require 'assets/includes/database.php'; // Adjust the path if necessary

// Define the target directory for uploaded images
$targetDir = 'assets/images/legalnotice/';

// Check if the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize and validate the input data
    $id = isset($_POST['id']) ? (int)$_POST['id'] : 0; // Ensure ID is an integer
    $publishDate = isset($_POST['publishDate']) && $_POST['publishDate'] !== '' ? $_POST['publishDate'] : null;
    $firstName = ucwords(strtolower($_POST['firstName']));
    $middleName = isset($_POST['middleName']) ? ucwords(strtolower($_POST['middleName'])) : null;
    $lastName = ucwords(strtolower($_POST['lastName']));
    $title = ucwords(strtolower($_POST['noticeTitle']));
    $contactNumber = isset($_POST['contactNumber']) ? $_POST['contactNumber'] : null;
    $rtc = ucwords(strtolower($_POST['rtc']));
    $content = $_POST['editordata'];

    // Validate required fields
    $missingFields = array();
    if ($id <= 0) {
        $missingFields[] = 'id';
    }
    if (empty($firstName)) {
        $missingFields[] = 'firstName';
    }
    if (empty($lastName)) {
        $missingFields[] = 'lastName';
    }
    if (empty($title)) {
        $missingFields[] = 'noticeTitle';
    }
    if (empty($content)) {
        $missingFields[] = 'editordata';
    }

    if (!empty($missingFields)) {
        echo "Error: Missing required fields: " . implode(", ", $missingFields);
        exit; // Stop execution
    }

    // Handle file upload
    $imagePath = null; // Initialize image path
    $uploadError = ""; // Initialize error message
    if (isset($_FILES['uploadFile']) && $_FILES['uploadFile']['error'] === UPLOAD_ERR_OK) {
        $fileTmpPath = $_FILES['uploadFile']['tmp_name'];
        $fileName = basename($_FILES['uploadFile']['name']);
        $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        $newFileName = uniqid('', true) . '.' . $fileExt; // Generate unique filename
        $targetFilePath = $targetDir . $newFileName;

        // Allowed file extensions (you might want to adjust this)
        $allowedExtensions = array('jpg', 'jpeg', 'png', 'gif');

        if (in_array($fileExt, $allowedExtensions)) {
            if (move_uploaded_file($fileTmpPath, $targetFilePath)) {
                $imagePath = $targetFilePath; // Save the path to the database
            } else {
                $uploadError = "Error moving uploaded file.";
                // Consider logging this error instead of echoing
            }
        } else {
            $uploadError = "Invalid file type. Only JPG, JPEG, PNG, and GIF are allowed.";
        }
    } elseif (isset($_FILES['uploadFile']) && $_FILES['uploadFile']['error'] !== UPLOAD_ERR_NO_FILE) {
        $uploadError = "File upload error: " . $_FILES['uploadFile']['error'];
        // Handle other upload errors, consider logging
    }

    try {
        // Prepare the SQL query for updating the legal notice
        $sql = "UPDATE legal_notices SET 
                    publish_date = ?,
                    title = ?,
                    first_name = ?,
                    middle_name = ?,
                    last_name = ?,
                    contact_number = ?,
                    rtc = ?,
                    content = ?";
        //add image path
        if ($imagePath != null) {
            $sql .= ", file_path = ?";
        }
        $sql .= " WHERE id = ?";

        $stmt = $con->prepare($sql);
        $stmt->bindParam(1, $publishDate);
        $stmt->bindParam(2, $title);
        $stmt->bindParam(3, $firstName);
        $stmt->bindParam(4, $middleName);
        $stmt->bindParam(5, $lastName);
        $stmt->bindParam(6, $contactNumber);
        $stmt->bindParam(7, $rtc);
        $stmt->bindParam(8, $content);

        $paramIndex = 9;
        if ($imagePath != null) {
            $stmt->bindParam($paramIndex, $imagePath);
            $paramIndex++;
        }
        $stmt->bindParam($paramIndex, $id);

        // Execute the statement
        $stmt->execute();

        // Check if the update was successful
        if ($stmt->rowCount() > 0) {
            // Redirect to dashboard-legalnotice.php with a success message
            header("Location: dashboard-legalnotice.php?success=true&message=Legal notice updated successfully!");
            exit();
        } else {
            //check if image was the only thing updated
            if ($imagePath != null && $stmt->rowCount() == 0) {
                header("Location: dashboard-legalnotice.php?success=true&message=Legal notice updated successfully!");
                exit();
            }
            header("Location: dashboard-legalnotice.php?error=true&message=No changes were made!");
            exit();
        }
    } catch (PDOException $e) {
        // Handle database errors
        die("Database error: " . $e->getMessage());
    } finally {
        // Close the database connection
        $stmt = null;
        $con = null;
    }
} else {
    // If the form was not submitted, redirect to the edit page or display an error
    echo "Error: Invalid request."; // handle this.
    exit;
}
