<?php
// send_inquiries.php

session_start();
// CRITICAL: Uncommented for debugging PDO issues
error_reporting(E_ALL);
ini_set('display_errors', 1);

// --- DEBUG FLAG: Set to TRUE to ECHO ERRORS instead of redirecting ---
// Set to FALSE when ready to go live!
const DEBUG_MODE = FALSE; // *** FIX: Setting back to FALSE to enable header redirection ***

// Helper function to handle output based on DEBUG_MODE
function handle_response($status, $message, $con, $inquiryId = null)
{
    // Check for active transaction during an error and roll back
    if ($status === 'error' && $con && $con->inTransaction()) {
        try {
            $con->rollBack();
        } catch (PDOException $e) {
            error_log("Failed to rollback transaction: " . $e->getMessage());
        }
    }

    if (DEBUG_MODE) {
        // Output raw message for debugging
        echo "<h1>--- DEBUG RESPONSE ---</h1>";
        echo "<h2>Status: " . htmlspecialchars($status) . "</h2>";
        echo "<p>Message: " . htmlspecialchars($message) . "</p>";

        // Show DB details on successful insert during debug
        if ($status === 'success') {
            echo "<p style='color: green; font-weight: bold;'>DB Action: Transaction Committed Successfully.</p>";
            if ($inquiryId) {
                echo "<p style='color: green; font-weight: bold;'>Inquiry ID Generated: " . htmlspecialchars($inquiryId) . "</p>";
                echo "<p>Please check the 'my_inquiries' table for row ID: <strong>" . htmlspecialchars($inquiryId) . "</strong> and confirm the **attachments column** is populated.</p>";
            }
        }
        exit;
    } else {
        // Production mode: Redirect

        // --- CRITICAL FIX: Use PLAIN, UNENCRYPTED messages for ALL status types ---
        if ($status === 'success') {
            $responseMessage = "Inquiry successfully submitted.";
            // Status is 'success' (the simple keyword) and message is plain text.
            // The receiving page will need to look for status=success and display the plain message.
            header("Location: dashboard-member-inquiries.php?status=success&message=" . urlencode($responseMessage));
            exit(); // Essential to stop execution after header redirect
        } else {
            // For errors, send a generic, unencrypted error message
            $responseMessage = "An unexpected error occurred during submission. Please try again or contact support.";

            if (strpos($message, 'PDO Error') !== false) {
                error_log("PDO Error suppressed and logged: " . $message);
            }

            // Status is 'error' and message is plain text.
            header("Location: dashboard-member-inquiries.php?status=" . $status . "&message=" . urlencode($responseMessage));
            exit(); // Essential to stop execution after header redirect
        }
    }
}
// ----------------------------------------------------------------------


// Check if the user is logged in and is a member
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'member') {
    if (DEBUG_MODE) {
        echo "Authentication Error: User not logged in or role is not 'member'.";
        exit;
    }
    // *** Restored header redirection for production use ***
    header("Location: login.php");
    exit();
}

require 'assets/includes/database.php';
// REMOVED: require_once 'assets/includes/security_code.php'; // No longer needed for simple redirects

// CRITICAL FIX: Ensure $userId is an integer for database binding
$userId = (int) $_SESSION['user_id'];

// Check if form was submitted via POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    handle_response('error', "Form not submitted via POST.", null);
}

// --- Input Validation and Sanitization ---
$subject = filter_input(INPUT_POST, 'subject', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
$messageBody = filter_input(INPUT_POST, 'message', FILTER_SANITIZE_FULL_SPECIAL_CHARS);

// Basic validation
if (empty($subject) || empty($messageBody)) {
    $errorMessage = "Subject and message are required fields.";
    handle_response('error', $errorMessage, null);
}

// --- File Handling Configuration ---
$uploadDir = 'assets/images/inquiries/';
$uploadedFiles = [];
$allowedMimeTypes = ['application/pdf'];
$maxFileSize = 5 * 1024 * 1024; // 5MB

// Create upload directory if it doesn't exist
if (!is_dir($uploadDir)) {
    if (!mkdir($uploadDir, 0777, true)) {
        $errorMessage = "System error: Failed to create upload directory.";
        handle_response('error', $errorMessage, null);
    }
}

// Process file uploads
if (!empty($_FILES['fileUpload']['name'][0])) {
    foreach ($_FILES['fileUpload']['name'] as $key => $name) {
        if ($_FILES['fileUpload']['error'][$key] === UPLOAD_ERR_NO_FILE) {
            continue;
        }

        if ($_FILES['fileUpload']['error'][$key] !== UPLOAD_ERR_OK) {
            $errorMessage = "File upload failed due to a server or system error (Error Code: " . $_FILES['fileUpload']['error'][$key] . ").";
            handle_response('error', $errorMessage, null);
        }

        $tmp_name = $_FILES['fileUpload']['tmp_name'][$key];
        $type = $_FILES['fileUpload']['type'][$key];
        $size = $_FILES['fileUpload']['size'][$key];

        $cleanName = htmlspecialchars($name);

        if (!is_uploaded_file($tmp_name)) {
            $errorMessage = "Error processing file upload. Please re-select your file before submitting.";
            handle_response('error', $errorMessage, null);
        }

        // 1. File Type Check (Server-side)
        if (!in_array($type, $allowedMimeTypes) && !str_ends_with(strtolower($name), '.pdf')) {
            $errorMessage = "Error: File '" . $cleanName . "' is not a PDF. Only PDF files are allowed.";
            handle_response('error', $errorMessage, null);
        }

        // 2. File Size Check
        if ($size > $maxFileSize) {
            $errorMessage = "Error: File '" . $cleanName . "' exceeds the 5MB limit.";
            handle_response('error', $errorMessage, null);
        }

        // Store file details (including temp name and original name) for later
        $uploadedFiles[] = [
            'tmp_name' => $tmp_name,
            'original_name' => $name,
            'extension' => pathinfo($name, PATHINFO_EXTENSION),
            // Sanitize the base name for the new file name (e.g., replace spaces/special chars)
            'base_name' => preg_replace('/[^A-Za-z0-9_]/', '', pathinfo($name, PATHINFO_FILENAME))
        ];
    }
}


// --- Database Transaction ---
// Array to hold final filenames for the 'attachments' column
$finalFileNames = [];
$inquiryId = null;

try {
    // CRITICAL: Ensure PDO is in exception mode for clear error handling
    if (isset($con) && $con instanceof PDO) {
        $con->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }

    $con->beginTransaction();

    // 1. Insert the main inquiry record with attachment column set to NULL initially
    // Table: my_inquiries (Confirmed correct)
    // *** FIX: Included 'attachments' column set to NULL ***
    $inquirySql = "INSERT INTO my_inquiries (user_id, subject, message, date_sent, status, attachments) VALUES (:user_id, :subject, :message_body, NOW(), 'Pending', NULL)";
    $inquiryStmt = $con->prepare($inquirySql);
    $inquiryStmt->bindParam(':user_id', $userId, PDO::PARAM_INT);
    $inquiryStmt->bindParam(':subject', $subject, PDO::PARAM_STR);
    $inquiryStmt->bindParam(':message_body', $messageBody, PDO::PARAM_STR);
    $inquiryStmt->execute();

    // Get the ID of the newly inserted inquiry
    $inquiryId = $con->lastInsertId();


    // 2. Process File Moves (MUST be inside transaction to trigger rollback on failure)
    if (!empty($uploadedFiles)) {
        foreach ($uploadedFiles as $file) {

            // Generate the desired file name: inquiryid_basename.ext
            $finalFileName = $inquiryId . "_" . $file['base_name'] . "." . $file['extension'];
            $finalPath = $uploadDir . $finalFileName;

            // Move the file from its temporary location to the final destination with the new name
            if (move_uploaded_file($file['tmp_name'], $finalPath)) {
                // If move is successful, record the final filename for the database update
                $finalFileNames[] = $finalFileName;
            } else {
                // CRITICAL: If file move fails, trigger the exception handler to roll back the DB insert
                throw new Exception("File system error: Failed to move uploaded file.");
            }
        }

        // Convert array of final filenames into a comma-separated string
        $attachmentString = implode(',', $finalFileNames);

        // 3. Update the my_inquiries record with the final attachment string
        // *** NEW LOGIC: Update the single column 'attachments' in 'my_inquiries' ***
        $updateSql = "UPDATE my_inquiries SET attachments = :attachment_string WHERE inquiry_id = :inquiry_id";
        $updateStmt = $con->prepare($updateSql);
        $updateStmt->bindParam(':attachment_string', $attachmentString, PDO::PARAM_STR);
        $updateStmt->bindParam(':inquiry_id', $inquiryId, PDO::PARAM_INT);
        $updateStmt->execute();
    }


    // 4. Commit the transaction
    $con->commit();

    // SUCCESS REDIRECT: Use the simple message 
    $message = "Inquiry successfully submitted."; // SIMPLIFIED MESSAGE
    handle_response('success', $message, $con, $inquiryId);
} catch (PDOException $e) {
    // Clean up files moved *before* the transaction failed (if any)
    foreach ($finalFileNames as $fileName) {
        $filePath = $uploadDir . $fileName;
        if (file_exists($filePath)) {
            unlink($filePath);
        }
    }

    $errorMessage = "A database error caused the transaction to fail. PDO Error: " . $e->getMessage();
    handle_response('error', $errorMessage, $con);
} catch (Exception $e) {
    // Catch file system errors (e.g., file move failed)
    // Clean up files moved *before* the exception was thrown
    foreach ($finalFileNames as $fileName) {
        $filePath = $uploadDir . $fileName;
        if (file_exists($filePath)) {
            unlink($filePath);
        }
    }

    $errorMessage = "A system error occurred during submission. General Error: " . $e->getMessage();
    handle_response('error', $errorMessage, $con);
}
