<?php
session_start();

// Check if the user is logged in and is an admin
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Include database connection
require 'assets/includes/database.php';

// Function to compress image
function compressImage($source, $destination, $quality)
{
    $imgInfo = getimagesize($source);
    if ($imgInfo['mime'] == 'image/jpeg') {
        $image = imagecreatefromjpeg($source);
    } elseif ($imgInfo['mime'] == 'image/png') {
        $image = imagecreatefrompng($source);
    } elseif ($imgInfo['mime'] == 'image/gif') {
        $image = imagecreatefromgif($source);
    } else {
        return false; // Invalid image type
    }
    imagejpeg($image, $destination, $quality);
    return true;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validate and sanitize input data
    $inquiry_id = filter_input(INPUT_POST, 'inquiry_id', FILTER_VALIDATE_INT);
    $reply_message = trim($_POST['reply_message']);

    if ($inquiry_id === false || $inquiry_id <= 0) {
        die("Invalid inquiry ID.");
    }

    if (empty($reply_message)) {
        die("Reply message cannot be empty.");
    }

    try {
        // Begin transaction
        $con->beginTransaction();

        // Insert the reply into the replies table, set sender_type = 'admin'
        $stmt = $con->prepare("INSERT INTO replies (inquiry_id, reply_message, replied_on, sender_type) VALUES (:inquiry_id, :reply_message, NOW(), 'admin')");
        $stmt->bindParam(':inquiry_id', $inquiry_id, PDO::PARAM_INT);
        $stmt->bindParam(':reply_message', $reply_message, PDO::PARAM_STR);
        $stmt->execute();
        $reply_id = $con->lastInsertId(); // Get the ID of the inserted reply

        // Handle file uploads
        if (isset($_FILES['reply_images']) && $_FILES['reply_images']['error'][0] == 0) {
            $uploadDir = 'uploads/'; // Define your upload directory
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true); //create directory if it does not exist
            }
            $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif'];
            $files = $_FILES['reply_images'];

            foreach ($files['name'] as $key => $filename) {
                $fileTmpName = $files['tmp_name'][$key];
                $fileSize = $files['size'][$key];
                $fileError = $files['error'][$key];

                // Validate file
                if ($fileError == 0) {
                    $fileExt = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
                    if (in_array($fileExt, $allowedExtensions)) {
                        $newFilename = uniqid() . '.' . $fileExt;
                        $destinationPath = $uploadDir . $newFilename;
                        $compressedPath = $uploadDir . 'compressed_' . $newFilename; // Path for compressed image
                        $maxFileSize = 5 * 1024 * 1024; // 5MB limit

                        if (compressImage($fileTmpName, $compressedPath, 60)) { // Compress to 60% quality
                            $fileSize = filesize($compressedPath); //get the size of compressed image.
                            if ($fileSize <= $maxFileSize) {
                                // Store file path in the database, use reply_id
                                $stmt_insert_image = $con->prepare("INSERT INTO reply_images (reply_id, image_path) VALUES (:reply_id, :image_path)");
                                $stmt_insert_image->bindParam(':reply_id', $reply_id, PDO::PARAM_INT);
                                $stmt_insert_image->bindParam(':image_path', $compressedPath, PDO::PARAM_STR); // Save compressed image path
                                $stmt_insert_image->execute();
                            } else {
                                $con->rollBack();
                                die("Compressed File too large: " . htmlspecialchars($filename));
                            }
                        } else {
                            move_uploaded_file($fileTmpName, $destinationPath);
                            $fileSize = filesize($destinationPath);
                            if ($fileSize <= $maxFileSize) {
                                $stmt_insert_image = $con->prepare("INSERT INTO reply_images (reply_id, image_path) VALUES (:reply_id, :image_path)");
                                $stmt_insert_image->bindParam(':reply_id', $reply_id, PDO::PARAM_INT);
                                $stmt_insert_image->bindParam(':image_path', $destinationPath, PDO::PARAM_STR); // Save  image path
                                $stmt_insert_image->execute();
                            } else {
                                $con->rollBack();
                                die("File too large: " . htmlspecialchars($filename));
                            }
                        }
                    } else {
                        $con->rollBack();
                        die("Invalid file type: " . htmlspecialchars($filename));
                    }
                }
            }
        }

        // Update the inquiry status to 'replied'
        $stmt_update_status = $con->prepare("UPDATE inquiries SET status = 'reply by Admin' WHERE id = :inquiry_id");
        $stmt_update_status->bindParam(':inquiry_id', $inquiry_id, PDO::PARAM_INT);
        $stmt_update_status->execute();

        // Commit transaction
        $con->commit();

        // Redirect back to the view inquiries page
        header("Location: dashboard-admin-inquiries.php");
        exit();
    } catch (PDOException $e) {
        // Rollback transaction on error
        $con->rollBack();
        die("Error: " . $e->getMessage());
    }
} else {
    // If the request method is not POST, redirect to the view inquiries page
    header("Location: dashboard-admin-inquiries.php");
    exit();
}
