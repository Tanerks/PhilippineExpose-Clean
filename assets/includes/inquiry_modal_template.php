<?php
// assets/includes/inquiry_modal_template.php

// Define the absolute base URL for initial Inquiry attachments
// *** NEW VARIABLE FOR INQUIRIES ***
$INQUIRY_FILE_URL = 'https://45afaa095d7e.ngrok-free.app//philexpose/assets/images/inquiries/';

// Define the base URL for reply attachments
// NOTE: Renamed for clarity, but keeping the name if you prefer the old one: $REPLY_FILE_URL = 'http://localhost/philexpose/assets/images/reply/';
$REPLY_FILE_URL = 'https://45afaa095d7e.ngrok-free.app//philexpose/assets/images/reply/';

// Define the absolute base URL for the entire project for image loading
$PROJECT_BASE_URL = 'https://45afaa095d7e.ngrok-free.app//philexpose/';

// === Variable Safety Checks ===
$status = $status ?? 'Error';
$message = $message ?? 'Could not load message content.';
$date_sent = $date_sent ?? 'N/A';
$attachments = $attachments ?? '';
$replies = $replies ?? [];

// Default profile picture path (relative to the site root, as stored in the database)
$default_profile_pic_path = 'assets/images/default_pic.gif';
$sender_profile_pic_filename = $sender_profile_pic_filename ?? $default_profile_pic_path;

/**
 * Renders the attachment links/buttons. (Uses the JavaScript modal trigger)
 *
 * NOTE: Changed $BASE_FILE_URL parameter name to $absolute_base_url for clarity.
 */
function renderAttachments($attachments_string, $absolute_base_url)
{
    if (empty($attachments_string)) {
        return '';
    }
    $attachments_array = explode(',', $attachments_string);
    $html = '<div class="mt-2 attachments-list">';

    foreach ($attachments_array as $filename) {
        $filename = trim($filename);
        if (empty($filename)) continue;

        // **FIXED:** Now uses the correct absolute base URL passed to the function
        $pdf_url = $absolute_base_url . urlencode($filename);
        $file_extension = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

        if ($file_extension === 'pdf') {
            $html .= '<a href="#" 
                        class="btn btn-sm btn-info manual-pdf-viewer me-2 mb-1" 
                        data-pdf-url="' . htmlspecialchars($pdf_url) . '">
                        <i class="fas fa-file-pdf"></i> View Attachment: ' . htmlspecialchars($filename) . '
                    </a>';
        } else {
            $html .= '<a href="' . htmlspecialchars($pdf_url) . '" 
                        class="btn btn-sm btn-outline-secondary me-2 mb-1" download>
                        <i class="fas fa-download"></i> Download: ' . htmlspecialchars($filename) . '
                    </a>';
        }
    }
    $html .= '</div>';
    return $html;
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

/**
 * Renders the profile picture HTML using the absolute URL.
 * @param string $filepath The path from the database (e.g., assets/images/user-profile/pic.jpg).
 * @param string $default_pic_path The default path fallback.
 */
function renderProfilePic($filepath, $default_pic_path)
{
    global $PROJECT_BASE_URL;

    // Use the full path from the database or the default path
    $relative_path = $filepath ? htmlspecialchars($filepath) : htmlspecialchars($default_pic_path);

    // Concatenate the absolute URL prefix with the relative path from the database
    $src = $PROJECT_BASE_URL . $relative_path;

    // ADJUSTED SIZE to 30x30 for fitting inside the <small> tag.
    // ADDED margin-right (me-1) for a small space next to the text.
    return '<img src="' . $src . '" alt="Profile" class="rounded-circle me-1" style="width: 30px; height: 30px; object-fit: cover;">';
}
?>

<div id="inquiry-modal-status" class="mb-3">
    <h5 class="fw-bold mb-1 main-inquiry-subject">Subject: <?php echo htmlspecialchars($subject); ?></h5>
    Status: <span class="badge <?php echo $status_class; ?>"><?php echo htmlspecialchars($status); ?></span>
</div>

<div class="conversation-history" id="conversation-history-container">

    <div class="d-flex justify-content-end mb-3 align-items-end">
        <div class="message-bubble bg-primary text-white p-3 rounded shadow-sm" style="max-width: 80%;">

            <small class="text-white-50 d-flex align-items-center mb-1 fs-6">
                You - <?php echo htmlspecialchars($date_sent); ?>
                <span class="ms-auto">
                    <?php echo renderProfilePic($sender_profile_pic_filename, $default_profile_pic_path); ?>
                </span>
            </small>

            <p class="mb-1 fs-5"><?php echo nl2br(htmlspecialchars($message)); ?></p>

            <?php echo renderAttachments($attachments, $INQUIRY_FILE_URL); ?>
        </div>
    </div>

    <?php if (!empty($replies)): ?>
        <?php foreach ($replies as $reply): ?>
            <?php
            $sender_name = $reply['is_admin_reply'] ? 'Admin Support' : 'You';
            $is_admin = $reply['is_admin_reply'];
            $bubble_class = $is_admin ? 'bg-info text-dark align-self-start' : 'bg-primary text-white align-self-end';
            $text_class = $is_admin ? 'text-dark-50' : 'text-white-50';

            $reply_profile_pic = $reply['profile_pic_filename'] ?? $default_profile_pic_path;
            ?>

            <div class="d-flex <?php echo $is_admin ? 'justify-content-start' : 'justify-content-end'; ?> mb-3 align-items-end">

                <div class="message-bubble <?php echo $bubble_class; ?> p-3 rounded" style="max-width: 80%;">

                    <small class="<?php echo $text_class; ?> d-flex align-items-center mb-1 fs-5">

                        <?php if ($is_admin): ?>
                            <?php echo renderProfilePic($reply_profile_pic, $default_profile_pic_path); ?>
                            <?php echo htmlspecialchars($sender_name); ?> - <?php echo htmlspecialchars($reply['date_replied']); ?>
                        <?php else: ?>
                            <?php echo htmlspecialchars($sender_name); ?> - <?php echo htmlspecialchars($reply['date_replied']); ?>
                            <span class="ms-auto">
                                <?php echo renderProfilePic($reply_profile_pic, $default_profile_pic_path); ?>
                            </span>
                        <?php endif; ?>
                    </small>

                    <p class="mt-1 mb-1 fs-4"><?php echo nl2br(htmlspecialchars($reply['reply_content'])); ?></p>

                    <?php if (!empty($reply['attachments'])): ?>
                        <hr class="my-1 border-top <?php echo $is_admin ? 'border-secondary' : 'border-white'; ?>">
                        <?php echo renderAttachments($reply['attachments'], $REPLY_FILE_URL); ?>
                    <?php endif; ?>

                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="text-center text-muted p-3">No replies yet.</div>
    <?php endif; ?>
</div>