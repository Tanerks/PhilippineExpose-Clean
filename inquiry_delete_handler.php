<?php
// CRITICAL: Start the session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: login.php");
    exit();
}
// 1. Include the central database connection file (assumes it sets $con)
require_once 'assets/includes/database.php';

try {
    // 3. Initial POST Request Validation (Assuming this is present in the full file)
    if ($_SERVER["REQUEST_METHOD"] !== "POST") {
        header("Location: dashboard-admin-inquiries.php");
        exit;
    }

    // 4. Input Validation and Sanitization (Assuming this is present in the full file)
    $inquiry_id = filter_input(INPUT_POST, 'inquiry_id', FILTER_VALIDATE_INT);
    $action = filter_input(INPUT_POST, 'action', FILTER_SANITIZE_STRING); // Must be 'delete'

    if (!$inquiry_id || $action !== 'delete') {
        throw new Exception("Invalid inquiry ID or action specified for deletion.");
    }

    // --- DATABASE TRANSACTION START ---
    $con->beginTransaction();

    // 🎯 REPLACING DIRECT UPDATE WITH STORED PROCEDURE CALL
    // 1. Prepare the call to the soft_delete stored procedure
    // @rows_affected is a MySQL session variable to capture the output parameter
    $sql_call_sp = "CALL soft_delete(?, @rows_affected)";
    $stmt = $con->prepare($sql_call_sp);

    // Bind the input parameter (inquiry_id)
    $stmt->bindParam(1, $inquiry_id, PDO::PARAM_INT);
    $stmt->execute();

    // 2. Retrieve the value of the output parameter
    // Close the cursor from the previous execution
    $stmt->closeCursor();

    // Execute a query to get the value stored in the session variable
    $rows_affected_query = $con->query("SELECT @rows_affected AS rows_affected");
    $result = $rows_affected_query->fetch(PDO::FETCH_ASSOC);
    $rows_affected = $result['rows_affected'];

    // 3. Check the result
    if ((int)$rows_affected === 0) {
        // If the ID wasn't found, it's safer to rollback and throw an error.
        throw new Exception("Inquiry ID #{$inquiry_id} not found or already archived.");
    }

    $con->commit();

    // Success: Redirect back to the inquiries page
    header("Location: dashboard-admin-inquiries.php?status=success&message=" . urlencode("Inquiry #{$inquiry_id} successfully deleted."));
    exit;
} catch (Exception $e) {
    // 6. Error Handling and Rollback
    if (isset($con) && $con->inTransaction()) {
        $con->rollBack();
    }

    // Log the error and redirect with the specific message
    error_log("Archive Handler Error: User ID {$_SESSION['user_id']} failed to archive inquiry #{$inquiry_id}. Error: " . $e->getMessage());
    header("Location: dashboard-admin-inquiries.php?status=error&message=" . urlencode("Archive failed: " . $e->getMessage()));
    exit;
}
