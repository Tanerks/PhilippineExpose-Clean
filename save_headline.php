<?php
// save_headline.php

include "assets/includes/database.php";

// Check for a valid POST request and required data
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['id']) || !isset($_POST['date'])) {
    echo "error_invalid_request";
    exit;
}

$id = $_POST['id'];
$date = $_POST['date'];

try {
    // Start a transaction to ensure both updates happen together.
    $con->beginTransaction();

    // Step 1: Unset any existing headline for the same date.
    $sql_unset_all = "UPDATE news SET is_headline = 0 WHERE published_date = :date";
    $stmt_unset_all = $con->prepare($sql_unset_all);
    $stmt_unset_all->bindParam(':date', $date, PDO::PARAM_STR);
    $stmt_unset_all->execute();

    // Step 2: Set the specific news record as the new headline.
    $sql_set_new = "UPDATE news SET is_headline = 1 WHERE id = :id";
    $stmt_set_new = $con->prepare($sql_set_new);
    $stmt_set_new->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt_set_new->execute();

    // Commit the transaction to save the changes.
    $con->commit();
    echo "success";
} catch (PDOException $e) {
    // Rollback the transaction on error.
    $con->rollBack();
    error_log("Database Error in save_headline.php: " . $e->getMessage());
    echo "error_database_connection";
}
