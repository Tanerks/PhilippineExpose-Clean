<?php
session_start();
// --- PHPMailer includes and namespaces must be at the top ---
require_once 'assets/includes/database.php';
require 'vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Function to send emails to verified subscribers using PHPMailer
function sendSubscriptionEmail($con, $title, $published_date, $content, $news_id)
{

    // --- 1. Fetch Verified Subscriber Emails ---
    try {
        $sql = "SELECT email FROM subscribers WHERE verified = 1";
        $stmt = $con->query($sql);
        $subscribers = $stmt->fetchAll(PDO::FETCH_COLUMN);
    } catch (Exception $e) {
        error_log("Database Error fetching subscribers: " . $e->getMessage());
        return "Database error: Could not fetch subscribers.";
    }

    if (empty($subscribers)) {
        return "No active subscribers found.";
    }

    $mail = new PHPMailer(true);
    try {
        // --- 2. Server Settings (Your Gmail/App Password Config) ---
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'ferogentan@gmail.com'; // Your Gmail
        $mail->Password   = 'YOUR_APP_PASSWORD_HERE';

        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        // --- 3. Base Email Configuration (Set From) ---
        $mail->setFrom('noreply@philippineexpose.com', 'Philippine Expose News');
        $mail->isHTML(true);

        // --- 4. Content Creation ---
        $clean_snippet = substr(strip_tags($content), 0, 250);
        // Assuming your news detail page URL is based on the news ID
        $news_link = "https://45afaa095d7e.ngrok-free.app/philexpose";

        $mail->Subject = "Latest News from Philippine Expose!" . htmlspecialchars($title);
        $mail->Body    = "
            <h2>Latest News from Philippine Expose!</h2>
            <p>A New article has just been published:</p>
            <h3 style='color: #007bff;'>" . htmlspecialchars($title) . "</h3>
            <p><strong>Published Date:</strong> " . htmlspecialchars($published_date) . "</p>
            <p>" . $clean_snippet . "...</p>
            <p>
                <a href='" . $news_link . "' 
                   style='display: inline-block; padding: 10px 20px; background-color: #28a745; color: white; text-decoration: none; border-radius: 5px;'>
                    Read the Full Story
                </a>
            </p>
            <p><small>You received this because you subscribed to our newsletter.</small></p>
        ";
        $mail->AltBody = "New News Alert: " . $title . " (Published: " . $published_date . "). Snippet: " . $clean_snippet . "... Read more at " . $news_link;

        // --- 5. Add Recipients and Send in Bulk ---
        $success_count = 0;
        foreach ($subscribers as $email) {
            try {
                $mail->addAddress($email);
                $mail->send();
                $success_count++;
            } catch (Exception $e) {
                // Log errors for specific recipients but continue with the rest
                error_log("Failed to send email to " . $email . ". Error: " . $mail->ErrorInfo);
            } finally {
                $mail->clearAddresses(); // Clear for the next recipient
            }
        }

        return "Email notification sent to $success_count verified subscribers.";
    } catch (Exception $e) {
        // Log critical PHPMailer setup error
        error_log("Critical PHPMailer Error: " . $mail->ErrorInfo);
        return "Error: Failed to initialize email sending process.";
    }
}
// ------------------------------------------------------------------
$isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) &&
    strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        $title = $_POST["title"];
        $published_date = $_POST["published_date"];
        $content = $_POST["content"];
        $edit_id = $_POST["edit_id"] ?? null;
        $is_headline = $_POST["is_headline"] ?? 0;

        $uploadDir = "assets/images/news/";
        $new_filename = null;
        $news_id = $edit_id; // Set ID for email function later

        // Unset headline for the same date if needed
        if ($is_headline == 1) {
            $sql_unset = "UPDATE news SET is_headline = 0 WHERE published_date = :published_date";
            $stmt_unset = $con->prepare($sql_unset);
            $stmt_unset->bindParam(':published_date', $published_date);
            $stmt_unset->execute();
        }

        if (!empty($edit_id)) {
            // --- UPDATE RECORD ---
            $update_sql = "UPDATE news 
                           SET title = :title, published_date = :published_date, content = :content, is_headline = :is_headline 
                           WHERE id = :news_id";
            $params = [
                ':title' => $title,
                ':published_date' => $published_date,
                ':content' => $content,
                ':is_headline' => $is_headline,
                ':news_id' => $edit_id
            ];
            $con->prepare($update_sql)->execute($params);

            // Handle new image if uploaded (image logic here)
            if (isset($_FILES["file"]) && $_FILES["file"]["error"] == 0) {
                // ... (image update code) ...
                $ext = strtolower(pathinfo($_FILES["file"]["name"], PATHINFO_EXTENSION));

                // Delete old image first
                $stmt = $con->prepare("SELECT image_path FROM news WHERE id = ?");
                $stmt->execute([$edit_id]);
                $oldImage = $stmt->fetchColumn();
                if ($oldImage && file_exists($uploadDir . $oldImage)) {
                    unlink($uploadDir . $oldImage);
                }

                // New image filename
                $new_filename = $edit_id . "_1." . $ext;
                $uploadFile = $uploadDir . $new_filename;

                if (move_uploaded_file($_FILES["file"]["tmp_name"], $uploadFile)) {
                    $con->prepare("UPDATE news SET image_path = ? WHERE id = ?")
                        ->execute([$new_filename, $edit_id]);
                }
            }

            // ✅ Send email after update
            sendSubscriptionEmail($con, $title, $published_date, $content, $news_id);

            if ($isAjax) {
                echo "success_update";
                exit();
            } else {
                $_SESSION['message'] = "News updated successfully!";
                header("Location: dashboard-admin-news.php");
                exit();
            }
        } else {
            // --- INSERT RECORD ---
            $insert_sql = "INSERT INTO news (title, published_date, content, is_headline) 
                           VALUES (:title, :published_date, :content, :is_headline)";
            $stmt = $con->prepare($insert_sql);
            $stmt->bindParam(':title', $title);
            $stmt->bindParam(':published_date', $published_date);
            $stmt->bindParam(':content', $content);
            $stmt->bindParam(':is_headline', $is_headline, PDO::PARAM_INT);
            $stmt->execute();

            $news_id = $con->lastInsertId(); // Retrieve the new ID for the email link

            // Now handle image
            if (isset($_FILES["file"]) && $_FILES["file"]["error"] == 0) {
                // ... (image insert code) ...
                $ext = strtolower(pathinfo($_FILES["file"]["name"], PATHINFO_EXTENSION));

                $new_filename = $news_id . "_1." . $ext;
                $uploadFile = $uploadDir . $new_filename;

                if (move_uploaded_file($_FILES["file"]["tmp_name"], $uploadFile)) {
                    $con->prepare("UPDATE news SET image_path = ? WHERE id = ?")
                        ->execute([$new_filename, $news_id]);
                }
            }

            // ✅ Send email after insert
            sendSubscriptionEmail($con, $title, $published_date, $content, $news_id);

            if ($isAjax) {
                echo "success_create";
                exit();
            } else {
                $_SESSION['message'] = "New record created successfully.";
                header("Location: dashboard-admin-news.php");
                exit();
            }
        }
    } catch (Exception $e) {
        if ($isAjax) {
            echo "error: " . $e->getMessage();
            exit();
        } else {
            $_SESSION['message'] = "Error: " . $e->getMessage();
            header("Location: dashboard-admin-news.php");
            exit();
        }
    }
} else {
    header("Location: dashboard-admin-news.php");
    exit();
}
