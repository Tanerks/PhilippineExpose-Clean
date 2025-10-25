<?php
// CRITICAL: Start the session to access $_SESSION['user_id']
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 1. Include the central database connection file
require_once 'assets/includes/database.php';

// Define the file upload path
// IMPORTANT: Ensure this directory exists and is writable by the web server
// The directory must be writable (e.g., chmod 777 in Linux/Mac)
$upload_dir = __DIR__ . '/assets/images/reply/';

try {
    // Check if the form was submitted
    if ($_SERVER["REQUEST_METHOD"] !== "POST") {
        header("Location: dashboard-admin-inquiries.php");
        exit;
    }

    // CRITICAL FIX: Get the valid sender ID from the session
    if (!isset($_SESSION['user_id'])) {
        throw new Exception("Authentication Error: Session User ID not found.");
    }
    $sender_id = $_SESSION['user_id'];

    // 2. Sanitize and validate inputs
    $inquiry_id = filter_input(INPUT_POST, 'inquiry_id', FILTER_VALIDATE_INT);
    // *** FIX: Use the correct HTML input name 'message_text' ***
    $message_text = trim(filter_input(INPUT_POST, 'message_text', FILTER_SANITIZE_SPECIAL_CHARS));

    // *** FIX: Validate required fields using the correct variable ***
    if (!$inquiry_id || empty($message_text)) {
        throw new Exception("Missing data: Inquiry ID or message content is empty.");
    }

    // Initialize array to store successfully uploaded filenames
    $attachment_filenames_db = [];

    // --- DATABASE TRANSACTION START ---
    $con->beginTransaction();

    // 3. Insert the Reply Message first (with NULL attachments initially)
    $sql_insert_reply = "INSERT INTO inquiry_replies (inquiry_id, sender_id, message_text, date_sent, attachments) 
                         VALUES (?, ?, ?, NOW(), NULL)";
    $stmt = $con->prepare($sql_insert_reply);
    // *** FIX: Use the correct PHP variable $message_text ***
    $stmt->execute([$inquiry_id, $sender_id, $message_text]);

    // Get the ID of the new reply (needed for file naming)
    $reply_id = $con->lastInsertId();

    // --- 4. Handle MULTIPLE File Uploads and Validation ---
    if (isset($_FILES['attachments'])) {

        $allowed_mimes = ['application/pdf'];

        if (!class_exists('finfo')) {
            throw new Exception("File validation error: PHP 'fileinfo' extension is not enabled.");
        }
        $finfo = new finfo(FILEINFO_MIME_TYPE);

        // Loop through the uploaded file array structure
        foreach ($_FILES['attachments']['tmp_name'] as $key => $tmp_name) {

            // Check for a file being present and no critical upload error
            if ($_FILES['attachments']['error'][$key] !== UPLOAD_ERR_OK) {
                if ($_FILES['attachments']['error'][$key] === UPLOAD_ERR_NO_FILE) {
                    continue;
                }
                throw new Exception("File upload failed for '{$_FILES['attachments']['name'][$key]}'. Error code: {$_FILES['attachments']['error'][$key]}");
            }

            $file_name = $_FILES['attachments']['name'][$key];

            // Get the true MIME type from the file content
            $actual_mime = $finfo->file($tmp_name);

            // Validate: Only allow PDF
            if (!in_array($actual_mime, $allowed_mimes)) {
                // Throw an exception to trigger rollback and show error to user
                throw new Exception("Rejected file '{$file_name}'. Only PDF files are allowed (detected type: {$actual_mime}).");
            }

            // Ensure the directory exists
            if (!is_dir($upload_dir) && !mkdir($upload_dir, 0777, true)) {
                throw new Exception("File upload directory does not exist and could not be created.");
            }

            // Create a safe and unique filename
            $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
            $original_file_name_clean = pathinfo(basename($file_name), PATHINFO_FILENAME);
            $new_file_name = "{$reply_id}-" . uniqid() . "-{$original_file_name_clean}.{$file_ext}";
            $file_destination = $upload_dir . $new_file_name;

            if (move_uploaded_file($tmp_name, $file_destination)) {
                $attachment_filenames_db[] = $new_file_name; // Add to the array
            } else {
                throw new Exception("File upload failed for '{$file_name}'. Check server permissions.");
            }
        }
    }

    // 5. Update the reply row with the ATTACHMENT STRING (if files were uploaded)
    if (!empty($attachment_filenames_db)) {
        // Filenames are stored as a comma-separated string in the DB column
        $attachment_string = implode(',', $attachment_filenames_db);

        $sql_update_attachment = "UPDATE inquiry_replies SET attachments = ? WHERE reply_id = ?";
        $stmt = $con->prepare($sql_update_attachment);
        $stmt->execute([$attachment_string, $reply_id]);
    }

    // 6. 🎯 NEW LOGIC: Update the parent inquiry status to 'On Process' IF it is currently 'Pending'
    $sql_update_inquiry_status = "
        UPDATE my_inquiries 
        SET status = 'On Process' 
        WHERE inquiry_id = ? 
        AND status = 'Pending'"; // Only update if it's Pending

    $stmt = $con->prepare($sql_update_inquiry_status);
    $stmt->execute([$inquiry_id]);


    // Commit the transaction
    $con->commit();

    // Success: Redirect back to the inquiries page and show the thread
    header("Location: dashboard-admin-inquiries.php?status=success&message=" . urlencode("Reply sent successfully!"));
    exit;
} catch (Exception $e) {
    // If anything fails, rollback the transaction to keep the database consistent
    if (isset($con) && $con->inTransaction()) {
        $con->rollBack();
    }

    // Log the error 
    error_log("Member Reply Error: " . $e->getMessage());

    // Redirect with the specific error message for debugging
    header("Location: dashboard-admin-inquiries.php?status=error&message=" . urlencode($e->getMessage()));
    exit;
}
