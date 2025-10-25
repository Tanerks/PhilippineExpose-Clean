<?php
// member-reply-inquiries-process.php (for handling member replies)
session_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
// Check if the user is logged in and is a member
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'member') {
    header("Location: login.php");
    exit();
}

// Include database connection
require 'assets/includes/database.php';

// Configuration for image upload for members
$uploadDir = 'assets/images/member-replies/';
$allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
$maxFileSize = 1 * 1024 * 1024; // 1MB

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize and validate input
    $inquiry_id = filter_input(INPUT_POST, 'inquiry_id', FILTER_SANITIZE_NUMBER_INT);
    $reply_message = filter_input(INPUT_POST, 'reply_message', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $member_user_id = $_SESSION['user_id'];

    if ($inquiry_id && $reply_message) {
        try {
            // Insert the new reply into the 'replies' table, setting sender_type to 'member'
            $stmt_reply = $con->prepare("INSERT INTO replies (inquiry_id, user_id, reply_message, replied_on, sender_type) VALUES (:inquiry_id, :user_id, :reply_message, NOW(), 'member')");
            $stmt_reply->bindParam(':inquiry_id', $inquiry_id, PDO::PARAM_INT);
            $stmt_reply->bindParam(':user_id', $member_user_id, PDO::PARAM_INT);
            $stmt_reply->bindParam(':reply_message', $reply_message, PDO::PARAM_STR);
            $stmt_reply->execute();
            $reply_id = $con->lastInsertId();

            // Handle image uploads from member
            if (isset($_FILES['reply_images']) && is_array($_FILES['reply_images']['tmp_name'])) {
                $totalFiles = count($_FILES['reply_images']['tmp_name']);
                echo "Number of files received: " . $totalFiles . "<br>"; // Debugging line
                for ($i = 0; $i < $totalFiles; $i++) {
                    if ($_FILES['reply_images']['error'][$i] === UPLOAD_ERR_OK) {
                        $file = [
                            'name' => $_FILES['reply_images']['name'][$i],
                            'type' => $_FILES['reply_images']['type'][$i],
                            'tmp_name' => $_FILES['reply_images']['tmp_name'][$i],
                            'error' => $_FILES['reply_images']['error'][$i],
                            'size' => $_FILES['reply_images']['size'][$i],
                        ];

                        if (in_array($file['type'], $allowedTypes) && $file['size'] <= $maxFileSize) {
                            $fileExtension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
                            $dateReply = date('YmdHis');
                            // Generate a unique filename for each file
                            $newFilename = $member_user_id . '_reply_' . $dateReply . '_' . $i . '.' . $fileExtension;
                            $destination = $uploadDir . $newFilename;
                            echo "File name: " . $file['name'] . "<br>";
                            echo "File type: " . $file['type'] . "<br>";
                            echo "File size: " . $file['size'] . "<br>";
                            echo "Temp name: " . $file['tmp_name'] . "<br>";
                            echo "Destination: " . $destination . "<br>";

                            if (move_uploaded_file($file['tmp_name'], $destination)) {
                                $imagePath = 'assets/images/member-replies/' . $newFilename;
                                // Insert image path into the reply_images table
                                $stmt_image = $con->prepare("INSERT INTO reply_images (reply_id, image_path) VALUES (:reply_id, :image_path)");
                                $stmt_image->bindParam(':reply_id', $reply_id, PDO::PARAM_INT);
                                $stmt_image->bindParam(':image_path', $imagePath, PDO::PARAM_STR);
                                $stmt_image->execute();
                            } else {
                                $error = error_get_last();
                                echo "Error moving file: " . $error['message'] . "<br>";
                                // Error moving uploaded file
                                header("Location: dashboard-member-inquiries.php?reply_error=" . urlencode("Error uploading image. Please try again."));
                                exit();
                            }
                        } else {
                            // Invalid file type or size
                            header("Location: dashboard-member-inquiries.php?reply_error=" . urlencode("Allowed image types: JPG, PNG, GIF (max 1MB)."));
                            exit();
                        }
                    }
                }
            }

            // Optionally, update the inquiry status based on the latest reply
            $stmt_latest_reply = $con->prepare("SELECT sender_type, user_id FROM replies WHERE inquiry_id = :inquiry_id ORDER BY replied_on DESC LIMIT 1");
            $stmt_latest_reply->bindParam(':inquiry_id', $inquiry_id, PDO::PARAM_INT);
            $stmt_latest_reply->execute();
            $latest_reply = $stmt_latest_reply->fetch(PDO::FETCH_ASSOC);

            $stmt_member_name = $con->prepare("SELECT first_name, middle_name, last_name FROM users WHERE id = :user_id");
            $stmt_member_name->bindParam(':user_id', $member_user_id, PDO::PARAM_INT);
            $stmt_member_name->execute();
            $member_name_data = $stmt_member_name->fetch(PDO::FETCH_ASSOC);

            if ($latest_reply) {
                if ($latest_reply['sender_type'] === 'member' && $latest_reply['user_id'] == $member_user_id) {
                    $status = 'Replied by ' . trim($member_name_data['first_name'] . ' ' . $member_name_data['middle_name'] . ' ' . $member_name_data['last_name']);
                } elseif ($latest_reply['sender_type'] === 'admin') {
                    $status = 'Replied by Admin'; // Or your preferred admin replied status
                } else {
                    $status = 'Replied'; // Or a more general 'Replied' status
                }

                $stmt_update_inquiry = $con->prepare("UPDATE inquiries SET status = :status WHERE id = :id");
                $stmt_update_inquiry->bindParam(':status', $status, PDO::PARAM_STR);
                $stmt_update_inquiry->bindParam(':id', $inquiry_id, PDO::PARAM_INT);
                $stmt_update_inquiry->execute();
            }

            // Redirect back to the view inquiries page with a success message
            header("Location:dashboard-member-inquiries.php?reply_submitted=success");
            exit();
        } catch (PDOException $e) {
            // Redirect with a database error message
            header("Location: dashboard-member-inquiries.php?errorMessage=" . urlencode("Error Message: " . $e->getMessage()));
            exit(); // It's good practice to call exit() after a header redirect to prevent further script execution.
        }
    } else {
        // Redirect with an error message if required fields are missing
        header("Location: dashboard-member-inquiries.php?errorMessage=required fields are missing");
        exit();
    }
} else {
    // If the request method is not POST, redirect back to the view inquiries page
    header("Location: dashboard-member-inquiries.php?errorMessage=request method is not POST");
    exit();
}
