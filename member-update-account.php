<?php
session_start();
require_once 'assets/includes/database.php';

// Ensure form was submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_account'])) {

    // Sanitize and collect inputs
    $first_name     = trim($_POST['first_name']);
    $middle_name    = trim($_POST['middle_name']);
    $last_name      = trim($_POST['last_name']);
    $contact_number = trim($_POST['contact_number']);
    $street_address = trim($_POST['street_address']);
    $region_id      = $_POST['region_id'];
    $province_id    = $_POST['province_id'];
    $city_id        = $_POST['city_id'];
    $barangay_id    = $_POST['barangay_id'];

    // Assuming the user's ID is stored in session
    $user_id = $_SESSION['user_id'] ?? null;

    if (!$user_id) {
        die("User not logged in.");
    }

    $new_profile_picture_id = null; // Initialize

    // Handle image upload
    echo "<h2>Image Upload Debugging:</h2>";
    echo "Is \$_FILES['profilePic'] set? ";
    if (isset($_FILES['profilePic']) && $_FILES['profilePic']['error'] === UPLOAD_ERR_OK) {
        echo "Yes<br>";
        echo "Error code: " . $_FILES['profilePic']['error'] . "<br>";
        echo "Upload was successful.<br>";
        $fileTmpPath = $_FILES['profilePic']['tmp_name'];
        $fileName    = $_FILES['profilePic']['name'];
        $fileExt     = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        $allowedExts = ['jpg', 'jpeg', 'png', 'gif'];

        echo "Temporary path: " . $fileTmpPath . "<br>";
        echo "File name: " . $fileName . "<br>";
        echo "File extension: " . $fileExt . "<br>";

        if (in_array($fileExt, $allowedExts)) {
            $newFileName = uniqid('profile_', true) . '.' . $fileExt;
            $destination = 'assets/images/user-profile/' . $newFileName;
            echo "Destination path: " . $destination . "<br>";

            if (move_uploaded_file($fileTmpPath, $destination)) {
                echo "File successfully moved to: " . $destination . "<br>";

                try {
                    // Insert image details into profile_pictures table
                    $insertStmt = $con->prepare("INSERT INTO profile_pictures (user_id, filename, filepath) VALUES (:user_id, :filename, :filepath)");
                    $insertStmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
                    $insertStmt->bindParam(':filename', $_FILES['profilePic']['name']);
                    $insertStmt->bindParam(':filepath', $destination);
                    $insertStmt->execute();

                    // Get the ID of the newly inserted profile picture
                    $new_profile_picture_id = $con->lastInsertId();
                } catch (PDOException $e) {
                    echo "Error saving profile picture details: " . $e->getMessage() . "<br>";
                    exit;
                }
            } else {
                echo "<strong style='color: red;'>Error moving uploaded file. Check directory permissions.</strong><br>";
                exit;
            }
        } else {
            echo "<strong style='color: red;'>Invalid file type. Allowed types: jpg, jpeg, png, gif.</strong><br>";
            exit;
        }
    } else {
        echo "No profile picture was uploaded.<br>";
    }
    echo "<hr>";

    try {
        // Build update SQL for users table
        $sql = "UPDATE users SET
                    first_name = :first_name,
                    middle_name = :middle_name,
                    last_name = :last_name,
                    contact_number = :contact_number,
                    street_address = :street_address,
                    region_id = :region_id,
                    province_id = :province_id,
                    city_id = :city_id,
                    barangay_id = :barangay_id";

        if ($new_profile_picture_id) {
            $sql .= ", profile_picture_id = :profile_picture_id";
        }

        $sql .= " WHERE id = :user_id";

        $stmt = $con->prepare($sql);

        // Bind parameters (existing parameters)
        $stmt->bindParam(':first_name', $first_name);
        $stmt->bindParam(':middle_name', $middle_name);
        $stmt->bindParam(':last_name', $last_name);
        $stmt->bindParam(':contact_number', $contact_number);
        $stmt->bindParam(':street_address', $street_address);
        $stmt->bindParam(':region_id', $region_id);
        $stmt->bindParam(':province_id', $province_id);
        $stmt->bindParam(':city_id', $city_id);
        $stmt->bindParam(':barangay_id', $barangay_id);
        $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);

        // Bind the new profile picture ID if it exists
        if ($new_profile_picture_id) {
            $stmt->bindParam(':profile_picture_id', $new_profile_picture_id, PDO::PARAM_INT);
        }

        // Execute and check result
        if ($stmt->execute()) {
            // SUCCESSFUL REDIRECTION CHANGE: 
            // Append the query parameter so the frontend knows to show the modal
            header("Location: dashboard-member.php?updated=true");
            exit;
        } else {
            // Optionally, redirect with an error status
            header("Location: dashboard-member.php?update_status=error");
            exit;
        }
    } catch (PDOException $e) {
        echo "Database error: " . $e->getMessage();
    }
} else {
    echo "Invalid request.";
}
