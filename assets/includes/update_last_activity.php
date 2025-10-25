<?php
//  pang stored proc to send the last activity in the database
try {

    $updateActivity = $con->prepare("CALL UpdateUserActivity(?)");
    $updateActivity->execute([$userId]);
} catch (PDOException $e) {

    error_log("Error updating user activity via SP: " . $e->getMessage());
}
