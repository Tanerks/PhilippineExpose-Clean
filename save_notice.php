<?php
require 'assets/includes/database.php';

// Define the target directory for uploaded images
$targetDir = 'assets/images/legalnotice/';

// Get data from the form and apply proper case
$publishDate = isset($_POST['publishDate']) && $_POST['publishDate'] !== '' ? $_POST['publishDate'] : null;
$firstName = ucwords(strtolower($_POST['firstName']));
$middleName = isset($_POST['middleName']) ? ucwords(strtolower($_POST['middleName'])) : null;
$lastName = ucwords(strtolower($_POST['lastName']));
$title = ucwords(strtolower($_POST['noticeTitle']));
$contactNumber = isset($_POST['contactNumber']) ? $_POST['contactNumber'] : null;
$rtc = ucwords(strtolower($_POST['rtc']));
$content = $_POST['editordata'];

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
    // Prepare and execute the SQL query
    // Assuming you have an 'file_path' column in your 'legal_notices' table
    $sql = "INSERT INTO legal_notices (publish_date, title, first_name, middle_name, last_name, contact_number, rtc, content, file_path)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $con->prepare($sql);
    $stmt->bindParam(1, $publishDate);
    $stmt->bindParam(2, $title);
    $stmt->bindParam(3, $firstName);
    $stmt->bindParam(4, $middleName);
    $stmt->bindParam(5, $lastName);
    $stmt->bindParam(6, $contactNumber);
    $stmt->bindParam(7, $rtc);
    $stmt->bindParam(8, $content);
    $stmt->bindParam(9, $imagePath); // Bind the image path

    if ($stmt->execute()) {
        $noticeId = $con->lastInsertId(); // Get the ID of the newly inserted record

        // Redirect with a specific success message
        header("Location: dashboard-legalnotice.php?success=true&message=Legal notice added successfully!");
        exit();
    } else {
        header("Location: dashboard-legalnotice.php?error=true&message=Error saving legal notice!");
        exit();
    }
} catch (PDOException $e) {
    // Consider logging the database error
    die("Database error: " . $e->getMessage());
} finally {
    // Close the connection
    $stmt = null;
    $con = null;
}
