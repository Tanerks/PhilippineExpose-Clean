<?php
// fetch_inquiry_data.php
// Fetches the full details of a single inquiry and its replies.

session_start();

// CRITICAL SECURITY CHECK: Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    http_response_code(403);
    echo "Access denied. Please log in.";
    exit();
}

// Get the authenticated user's ID
$member_id = $_SESSION['user_id'];

// Include database connection
require_once 'assets/includes/database.php';

// Get the Inquiry ID from the request
$inquiry_id = $_GET['id'] ?? null;

if (empty($inquiry_id) || !is_numeric($inquiry_id)) {
    http_response_code(400);
    echo "Invalid inquiry ID provided.";
    exit();
}

$inquiry_id = (int)$inquiry_id;

try {
    // --------------------------------------------------
    // A. Fetch the main inquiry details
    // --------------------------------------------------
    $inquiry_sql = "
        SELECT 
            i.inquiry_id, 
            i.subject, 
            i.message AS message,           
            i.date_sent AS date_sent, 
            i.status, 
            i.user_id AS user_id,
            i.full_name,
            i.attachments,
            pp.filepath AS sender_profile_pic_filename  /* <-- CHANGED to filepath */
        FROM all_inquiries_view i
        LEFT JOIN users u ON i.user_id = u.id 
        LEFT JOIN profile_pictures pp ON u.id = pp.user_id AND pp.id = (SELECT MAX(id) FROM profile_pictures WHERE user_id = u.id) 
        WHERE i.inquiry_id = :inquiry_id 
        AND i.user_id = :user_id 
    ";

    $stmt = $con->prepare($inquiry_sql);
    $stmt->bindParam(':inquiry_id', $inquiry_id, PDO::PARAM_INT);
    $stmt->bindParam(':user_id', $member_id, PDO::PARAM_INT);
    $stmt->execute();
    $inquiry = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$inquiry) {
        http_response_code(404);
        echo "Inquiry not found or access denied.";
        exit();
    }

    // Assign variables for use in the template
    $subject = $inquiry['subject'];
    $message = $inquiry['message'];
    $date_sent = $inquiry['date_sent'];
    $status = $inquiry['status'];
    $user_id = $inquiry['user_id'];
    $full_name = $inquiry['full_name'] ?? 'Self';
    $attachments = $inquiry['attachments'];
    $sender_profile_pic_filename = $inquiry['sender_profile_pic_filename']; // Now holds the full filepath

    // --------------------------------------------------
    // B. Fetch all replies/conversation history
    // --------------------------------------------------
    $replies_sql = "
        SELECT 
            ir.message_text AS reply_content, 
            ir.date_sent AS date_replied, 
            ir.attachments, 
            ir.sender_id, 
            CASE WHEN ir.sender_id = :member_id THEN FALSE ELSE TRUE END AS is_admin_reply,
            pp.filepath AS profile_pic_filename /* <-- CHANGED to filepath */
        FROM inquiry_replies ir 
        LEFT JOIN users u ON ir.sender_id = u.id
        LEFT JOIN profile_pictures pp ON u.id = pp.user_id AND pp.id = (SELECT MAX(id) FROM profile_pictures WHERE user_id = u.id) 
        WHERE ir.inquiry_id = :inquiry_id 
        ORDER BY ir.date_sent ASC
    ";

    $stmt_replies = $con->prepare($replies_sql);
    $stmt_replies->bindParam(':inquiry_id', $inquiry_id, PDO::PARAM_INT);
    $stmt_replies->bindParam(':member_id', $member_id, PDO::PARAM_INT);
    $stmt_replies->execute();
    $replies = $stmt_replies->fetchAll(PDO::FETCH_ASSOC);

    // --------------------------------------------------
    // C. Render the HTML template
    // --------------------------------------------------
    include 'assets/includes/inquiry_modal_template.php';
} catch (PDOException $e) {
    // ⚠️ DEBUGGING CATCH BLOCK ⚠️
    header('Content-Type: text/html; charset=utf-8');
    http_response_code(500);

    echo "<h3 style='color: red;'>***FATAL DATABASE ERROR***</h3>";
    echo "<p>Error loading inquiry: A database error occurred while loading the inquiry.</p>";
    echo "<p><strong>PDO Error Details:</strong> " . htmlspecialchars($e->getMessage()) . "</p>";

    exit();
}
