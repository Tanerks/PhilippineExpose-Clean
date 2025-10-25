<?php
// admin-delete-inquiries-process.php

// Include database connection
require_once 'assets/includes/database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['delete_inquiry_id'])) {
        $delete_id = $_POST['delete_inquiry_id'];

        try {
            $stmt = $con->prepare("DELETE FROM inquiries WHERE id = :id");
            $stmt->bindParam(':id', $delete_id, PDO::PARAM_INT);
            $stmt->execute();

            if ($stmt->rowCount() > 0) {
                header("Location: dashboard-admin-inquiries.php?delete_success=true");
            } else {
                header("Location: dashboard-admin-inquiries.php?delete_error=true");
            }
            exit;
        } catch (PDOException $e) {
            header("Location: dashboard-admin-inquiries.php?delete_error=" . urlencode($e->getMessage()));
            exit;
        }
    } else {
        header("Location: dashboard-admin-inquiries.php?delete_error=Invalid request.");
        exit;
    }
} else {
    header("Location: dashboard-admin-inquiries.php?delete_error=Invalid request method.");
    exit;
}
