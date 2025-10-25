<?php
require_once "database.php";
$userId = $_SESSION['user_id'];
$profile_picture_path = "assets/images/default_pic.gif"; // Default image

try {
    // Fetch the user's profile_picture_id
    $stmtUserId = $con->prepare("SELECT profile_picture_id, first_name, last_name, -- Add other fields you need
                                  middle_name, contact_number, street_address,
                                  region_id, province_id, city_id, barangay_id
                                  FROM users WHERE id = :user_id");
    $stmtUserId->bindParam(':user_id', $userId, PDO::PARAM_INT);
    $stmtUserId->execute();
    $user = $stmtUserId->fetch(PDO::FETCH_ASSOC);

    if ($user && $user['profile_picture_id']) {
        // Fetch the filepath from the profile_pictures table
        $stmtPicPath = $con->prepare("SELECT filepath FROM profile_pictures WHERE id = :profile_picture_id");
        $stmtPicPath->bindParam(':profile_picture_id', $user['profile_picture_id'], PDO::PARAM_INT);
        $stmtPicPath->execute();
        $profile_picture = $stmtPicPath->fetch(PDO::FETCH_ASSOC);

        if ($profile_picture && $profile_picture['filepath']) {
            $profile_picture_path = $profile_picture['filepath'];
        }
    }
} catch (PDOException $e) {
    echo "Error fetching user profile data: " . $e->getMessage();
    exit;
}
