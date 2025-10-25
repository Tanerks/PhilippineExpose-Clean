<?php
// CRITICAL: Start the session (to ensure you can access session variables if needed)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 1. Include the central database connection file (assumes it sets $con)
require_once 'assets/includes/database.php';

try {
    // Check if the form was submitted via POST
    if ($_SERVER["REQUEST_METHOD"] !== "POST") {
        header("Location: dashboard-admin-inquiries.php");
        exit;
    }

    // 2. Validate and Sanitize Inputs
    $inquiry_id = filter_input(INPUT_POST, 'inquiry_id', FILTER_VALIDATE_INT);
    $action = filter_input(INPUT_POST, 'action', FILTER_SANITIZE_STRING);

    if (!$inquiry_id || !in_array($action, ['complete', 'decline'])) {
        header("Location: dashboard-admin-inquiries.php?error=" . urlencode("Invalid inquiry ID or action specified."));
        exit;
    }

    // Determine the new status based on the action
    $new_status = '';
    $success_message = '';

    if ($action === 'complete') {
        $new_status = 'Completed';
        $success_message = 'Inquiry successfully marked as Completed.';
    } elseif ($action === 'decline') {
        $new_status = 'Declined';
        $success_message = 'Inquiry successfully marked as Declined.';
    }

    // 3. Update the Database Status (Use a transaction for safety)
    $con->beginTransaction();

    // Use your correct table name: 'my_inquiries'
    $sql_update_status = "UPDATE my_inquiries SET status = ? WHERE inquiry_id = ?";
    $stmt = $con->prepare($sql_update_status);
    $stmt->execute([$new_status, $inquiry_id]);

    $con->commit();

    // 4. Success: Redirect back to the inquiries page
    header("Location: dashboard-admin-inquiries.php?success=" . urlencode($success_message));
    exit;
} catch (Exception $e) {
    // Rollback the transaction if any step failed
    if (isset($con) && $con->inTransaction()) {
        $con->rollBack();
    }

    // Log the error and redirect with the specific message for debugging
    error_log("Status Handler Error: " . $e->getMessage());
    header("Location: dashboard-admin-inquiries.php?error=" . urlencode("Status update failed: " . $e->getMessage()));
    exit;
}
