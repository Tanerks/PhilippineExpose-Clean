<?php
include "assets/includes/database.php";

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// --- Handle Adding Newspaper ---
if (isset($_POST['add_newspaper'])) {
    $publish_date = $_POST['publish_date'];
    $created_date = date('Y-m-d H:i:s');

    // Check if the publish date already exists in the database
    $sql_check = "SELECT COUNT(*) FROM newspaper WHERE publish_date = :publish_date";
    $stmt_check = $con->prepare($sql_check);
    $stmt_check->bindParam(':publish_date', $publish_date);
    $stmt_check->execute();
    $count = $stmt_check->fetchColumn();

    if ($count > 0) {
        // Publish date already exists, redirect with a warning
        header("Location: dashboard-newspaper.php?error=date_exists");
        exit();
    }

    // Sanitize the publish date for folder name
    $safe_publish_date = preg_replace('/[^a-zA-Z0-9_-]/', '_', $publish_date);
    $upload_base_dir = 'assets/images/newspaper/';
    $new_folder_path = $upload_base_dir . $safe_publish_date . '/';

    // Create the new folder if it doesn't exist
    if (!is_dir($new_folder_path)) {
        if (!mkdir($new_folder_path, 0755, true)) {
            die("Failed to create directory..."); // Handle error appropriately
        }
    }

    $uploaded_files = [];

    function handleFileUpload($file_array, $destination_folder, $base_name)
    {
        $uploaded = [];
        if (is_array($file_array['name'])) {
            foreach ($file_array['name'] as $key => $name) {
                $tmp_name = $file_array['tmp_name'][$key];
                $error = $file_array['error'][$key];
                if ($error === UPLOAD_ERR_OK) {
                    $extension = pathinfo($name, PATHINFO_EXTENSION);
                    $newBaseName = $base_name;
                    if ($base_name == 'legal_notice') {
                        $newBaseName = str_replace('_', '', $newBaseName); // Remove the second underscore
                    }
                    $destination = $destination_folder . $newBaseName . ($key > 0 ? ($key + 1) : '1') . '.' . $extension;
                    if (move_uploaded_file($tmp_name, $destination)) {
                        $uploaded[] = $destination;
                    } else {
                        echo "Failed to move file: " . $name . "<br>"; // Handle error
                    }
                } else {
                    echo "Upload error for file: " . $name . " - " . $error . "<br>"; // Handle error
                }
            }
        } else {
            // Handle single file upload
            $name = $file_array['name'];
            $tmp_name = $file_array['tmp_name'];
            $error = $file_array['error'];
            if ($error === UPLOAD_ERR_OK) {
                $extension = pathinfo($name, PATHINFO_EXTENSION);
                $newBaseName = $base_name;
                if ($base_name == 'legal_notice') {
                    $newBaseName = str_replace('_', '', $newBaseName); // Remove the second underscore
                }
                // Construct filename without appending '1' for single uploads
                $destination = $destination_folder . $newBaseName . '.' . $extension;
                if (move_uploaded_file($tmp_name, $destination)) {
                    $uploaded[] = $destination;
                } else {
                    echo "Failed to move file: " . $name . "<br>"; // Handle error
                }
            } else {
                echo "Upload error for file: " . $name . " - " . $error . "<br>"; // Handle error
            }
        }
        return $uploaded;
    }
    // Handle Latest News 1 uploads
    if (isset($_FILES['latest_news1'])) {
        $uploaded_files['latest_news1'] = handleFileUpload($_FILES['latest_news1'], $new_folder_path, 'latestnews1');
    }

    // Handle Other News 1 upload
    if (isset($_FILES['other_news1'])) {
        $uploaded_files['other_news1'] = handleFileUpload($_FILES['other_news1'], $new_folder_path, 'othernews1');
    }

    // Handle Other News 2 upload
    if (isset($_FILES['other_news2'])) {
        $uploaded_files['other_news2'] = handleFileUpload($_FILES['other_news2'], $new_folder_path, 'othernews2');
    }

    // Handle Page uploads
    for ($i = 1; $i <= 8; $i++) {
        $page_field = 'page' . $i;
        if (isset($_FILES[$page_field])) {
            $uploaded_files[$page_field] = handleFileUpload($_FILES[$page_field], $new_folder_path, 'page' . $i);
        }
    }

    // Handle Legal Notice uploads
    if (isset($_FILES['legal_notice'])) {
        $uploaded_files['legal_notice'] = handleFileUpload($_FILES['legal_notice'], $new_folder_path, 'legal_notice');
    }

    // Insert data into the database (without folder_path)
    $sql_insert = "INSERT INTO newspaper (publish_date, created_date) VALUES (:publish_date, :created_date)";
    $stmt_insert = $con->prepare($sql_insert);
    $stmt_insert->bindParam(':publish_date', $publish_date);
    $stmt_insert->bindParam(':created_date', $created_date);

    if ($stmt_insert->execute()) {
        // Success message and redirect
        header("Location: dashboard-newspaper.php?message=news_added_success");
        exit();
    } else {
        // Error message
        header("Location: dashboard-newspaper.php?message=news_added_error");
        exit();
    }
}

// --- Handle Deleting Newspaper ---
if (isset($_GET['delete_newspaper']) && isset($_GET['actualid']) && is_numeric($_GET['actualid']) && isset($_GET['publish_date'])) {
    $newspaper_id = $_GET['actualid'];
    $publish_date_encoded = $_GET['publish_date'];
    $publish_date = urldecode($publish_date_encoded); // Decode the publish date

    // 1. Retrieve the publish_date from the database
    $sql_select_date = "SELECT publish_date FROM newspaper WHERE newspaper_id = :newspaper_id";
    $stmt_select_date = $con->prepare($sql_select_date);
    $stmt_select_date->bindParam(':newspaper_id', $newspaper_id, PDO::PARAM_INT);
    $stmt_select_date->execute();
    $row_date = $stmt_select_date->fetch(PDO::FETCH_ASSOC);

    if (!$row_date) {
        header("Location: dashboard-newspaper.php?error=invalid_newspaper_id");
        exit();
    }

    $db_publish_date = $row_date['publish_date'];

    // 2. Delete the newspaper record from the database
    $sql_delete = "DELETE FROM newspaper WHERE newspaper_id = :newspaper_id";
    $stmt_delete = $con->prepare($sql_delete);
    $stmt_delete->bindParam(':newspaper_id', $newspaper_id, PDO::PARAM_INT);

    if ($stmt_delete->execute()) {
        // 3. Construct the folder path
        $folder_to_delete = 'assets/images/newspaper/' . preg_replace('/[^a-zA-Z0-9_-]/', '_', $db_publish_date) . '/';

        // 4. Function to recursively delete a directory and its contents
        function deleteDirectory($dir)
        {
            if (!is_dir($dir)) {
                return true; // Directory doesn't exist, consider it deleted
            }
            $files = glob($dir . '*');
            foreach ($files as $file) {
                if (is_file($file)) {
                    unlink($file);
                } elseif (is_dir($file)) {
                    deleteDirectory($file);
                }
            }
            return rmdir($dir);
        }

        // 5. Delete the folder
        if (deleteDirectory($folder_to_delete)) {
            header("Location: dashboard-newspaper.php?message=newspaper_deleted_success");
        } else {
            header("Location: dashboard-newspaper.php?error=folder_delete_failed");
        }
        exit();
    } else {
        header("Location: dashboard-newspaper.php?error=database_delete_failed");
        exit();
    }
}

//  No else here.  Only handle add or delete.  Do NOT redirect if neither.
