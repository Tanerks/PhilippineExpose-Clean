<?php
// assets/includes/inquiry_modal_template_admin.php

// Define the project's web root (MUST match the folder name in your htdocs)
$PROJECT_ROOT_PATH = '/philexpose/';

// Define the base URL for initial inquiry attachments
// Result: /philexpose/assets/images/inquiries/
$BASE_FILE_URL = $PROJECT_ROOT_PATH . 'assets/images/inquiries/';

// Define the base URL for reply attachments
// Result: /philexpose/assets/images/reply/  <-- This is the fix for your replies!
$BASE_FILE_URL_reply = $PROJECT_ROOT_PATH . 'assets/images/reply/';

// Define the base URL for the entire project for image loading
$PROJECT_BASE_URL = $PROJECT_ROOT_PATH;

// Default profile picture path (relative to the site root)
$default_profile_pic_path = 'assets/images/default_pic.gif';

// === Variable Safety Checks and Assignment ===
$status = $status ?? 'Error';
$subject = $subject ?? 'Error Subject';
$full_name = $full_name ?? 'Customer';
$member_id = $member_id ?? 0;
$message = $message ?? 'Could not load message content.';
$date_sent = $date_sent ?? 'N/A';
$attachments = $attachments ?? '';
$replies = $replies ?? [];
$sender_profile_pic_filename = $sender_profile_pic_filename ?? $default_profile_pic_path;


/**
 * Renders the attachment links/buttons.
 */
function renderAttachments($attachments_string, $BASE_FILE_URL_TO_USE, $is_admin_sender = false)
{
    if (empty($attachments_string)) {
        return '';
    }

    $attachments_array = [];
    $decoded = json_decode($attachments_string, true);

    if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
        $attachments_array = $decoded;
    } else {
        // This handles your current comma-separated format from admin_reply_handler.php
        $attachments_array = explode(',', $attachments_string);
    }

    $html = '<div class="mt-2 attachments-list">';

    // Determine the text color and icon color based on who sent the message
    $link_text_class = $is_admin_sender ? 'text-white' : 'text-dark';
    $icon_class = $is_admin_sender ? 'text-warning' : 'text-danger';


    foreach ($attachments_array as $file_info) {
        $filename = is_array($file_info) && isset($file_info['filename'])
            ? trim($file_info['filename'])
            : trim($file_info);

        if (empty($filename)) continue;

        // **CRITICAL FIX LOCATION:** The $BASE_FILE_URL_TO_USE now has the correct /philexpose/ prefix
        // The urlencode() function handles spaces/parentheses in filenames (like '... (1).pdf')
        $pdf_url = $BASE_FILE_URL_TO_USE . urlencode($filename);
        $file_extension = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

        if ($file_extension === 'pdf') {
            $html .= '<a href="#" 
                         class="d-block small manual-pdf-viewer mt-1 ' . $link_text_class . ' text-decoration-none" 
                         data-pdf-url="' . htmlspecialchars($pdf_url) . '">
                         <i class="fas fa-file-pdf ' . $icon_class . ' me-1"></i> View Attachment: ' . htmlspecialchars($filename) . '
                     </a>';
        } else {
            $html .= '<a href="' . htmlspecialchars($pdf_url) . '" 
                         class="d-block small mt-1 ' . $link_text_class . ' text-decoration-none" download>
                         <i class="fas fa-download ' . $icon_class . ' me-1"></i> Download: ' . htmlspecialchars($filename) . '
                     </a>';
        }
    }
    $html .= '</div>';
    return $html;
}


function renderProfilePic($filepath, $default_pic_path)
{
    global $PROJECT_BASE_URL;

    $relative_path = $filepath ? htmlspecialchars($filepath) : htmlspecialchars($default_pic_path);
    // Path should look like: /philexpose/assets/images/default_pic.gif
    $src = $PROJECT_BASE_URL . $relative_path;

    return '<img src="' . $src . '" alt="Profile" class="rounded-circle" style="width: 30px; height: 30px; object-fit: cover;">';
}


function get_status_class($status)
{
    if ($status === 'Pending') return 'bg-danger';
    if ($status === 'On Process') return 'bg-warning text-dark';
    if ($status === 'Completed') return 'bg-success';
    if ($status === 'Declined') return 'bg-dark';
    return 'bg-secondary';
}
$status_class = get_status_class($status);
?>

<div id="inquiry-modal-status-display" class="mb-3">
    <h5 class="fw-bold mb-1 main-inquiry-subject">Subject: <?php echo htmlspecialchars($subject); ?></h5>
    Status: <span class="badge <?php echo $status_class; ?> fs-6 main-inquiry-status-badge"><?php echo htmlspecialchars($status); ?></span>
    <hr>
</div>

<div class="conversation-history-content" id="conversation-history-container">

    <div class="d-flex justify-content-start mb-3 align-items-end">
        <div class="message-bubble <?php echo $customer_bubble_class; ?> p-3 rounded" style="max-width: 85%;">

            <small class="<?php echo $customer_text_class; ?> d-flex align-items-center mb-1 fw-bold fs-6">
                <?php echo renderProfilePic($sender_profile_pic_filename, $default_profile_pic_path); ?>
                <span class="ms-1 me-3"><?php echo htmlspecialchars($full_name); ?></span>
                <span class="ms-auto small"><?php echo date('M j, Y h:i A', strtotime($date_sent)); ?></span>
            </small>

            <p class="mt-1 mb-1 fs-5"><?php echo nl2br(htmlspecialchars($message)); ?></p>

            <?php echo renderAttachments($attachments, $BASE_FILE_URL, false); // Uses $BASE_FILE_URL 
            ?>
        </div>
    </div>


    <?php if (!empty($replies)): ?>
        <?php foreach ($replies as $reply): ?>
            <?php
            // ... (variables for reply rendering) ...
            $is_admin_sender = $reply['is_admin_sender'] ?? false;
            $reply_date = $reply['date_replied'] ? date('M j, Y h:i A', strtotime($reply['date_replied'])) : 'N/A';
            $sender_label = $is_admin_sender ? 'You (Admin)' : htmlspecialchars($full_name);
            $justify_class = $is_admin_sender ? 'justify-content-end' : 'justify-content-start';
            $bubble_class = $is_admin_sender ? 'bg-primary text-white align-self-end' : 'bg-light text-dark align-self-start';
            $text_class = $is_admin_sender ? 'text-white-50' : 'text-muted';
            $reply_profile_pic = $reply['profile_pic_filename'] ?? $default_profile_pic_path;
            ?>

            <div class="d-flex <?php echo $justify_class; ?> mb-3 align-items-end">
                <div class="message-bubble <?php echo $bubble_class; ?> p-3 rounded" style="max-width: 85%;">

                    <small class="<?php echo $text_class; ?> d-flex align-items-center mb-1 fw-bold fs-6">
                    </small>

                    <p class="mt-1 mb-1 fs-5"><?php echo nl2br(htmlspecialchars($reply['reply_content'] ?? '')); ?></p>

                    <?php if (!empty($reply['attachments'])): ?>
                        <hr class="my-1 border-top <?php echo $is_admin_sender ? 'border-white opacity-50' : 'border-secondary opacity-50'; ?>">
                        <?php
                        // Uses $BASE_FILE_URL_reply (which now includes the /philexpose/ prefix)
                        echo renderAttachments($reply['attachments'], $BASE_FILE_URL_reply, $is_admin_sender);
                        ?>
                    <?php endif; ?>

                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="text-center text-muted p-3">No replies yet.</div>
    <?php endif; ?>
</div>