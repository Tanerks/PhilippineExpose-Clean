<?php
// fetch-legal-notice.php

require 'assets/includes/database.php';

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $noticeId = $_GET['id'];

    try {
        $stmt = $con->prepare("SELECT content FROM legal_notices WHERE id = :id");
        $stmt->bindParam(':id', $noticeId, PDO::PARAM_INT);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($result && isset($result['content'])) {
            // Output the legal notice content from the 'content' column.
            echo $result['content'];
        } else {
            // If no content is found for the given ID
            echo '<p class="alert alert-warning">Legal notice content not found.</p>';
        }
    } catch (PDOException $e) {
        // Handle database errors
        echo '<p class="alert alert-danger">Database error: ' . $e->getMessage() . '</p>';
    }
} else {
    // If the ID is not provided or is not valid
    echo '<p class="alert alert-danger">Invalid legal notice ID.</p>';
}
