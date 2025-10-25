<?php

require_once 'assets/includes/database.php';

session_start();
date_default_timezone_set('Asia/Manila');

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action'])) {

    $action = filter_input(INPUT_POST, 'action', FILTER_SANITIZE_SPECIAL_CHARS);
    if ($action == 'subscribe') {
        $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);

        if (empty($email)) {
            header("Location: index.php?subscription=empty");
            exit();
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            header("Location: index.php?subscription=invalid");
            exit();
        }

        try {
            $stmt = $con->prepare("SELECT verified FROM subscribers WHERE email = :email");
            $stmt->bindParam(':email', $email);
            $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($result && $result['verified'] == 1) {
                header("Location: index.php?subscription=exists");
                exit();
            }
            $verification_code = rand(100000, 999999);
            $expiration = date('Y-m-d H:i:s', strtotime('+60 minutes'));
            $_SESSION['verify_email'] = $email;

            if ($result) {
                // Update existing unverified entry
                $stmt = $con->prepare("UPDATE subscribers SET verification_code = :code, expiration = :exp WHERE email = :email");
                $stmt->bindParam(':code', $verification_code);
                $stmt->bindParam(':exp', $expiration);
                $stmt->bindParam(':email', $email);
                $stmt->execute();
            } else {
                // Insert new entry
                $stmt = $con->prepare("INSERT INTO subscribers (email, verification_code, expiration, verified) VALUES (:email, :code, :exp, 0)");
                $stmt->bindParam(':email', $email);
                $stmt->bindParam(':code', $verification_code);
                $stmt->bindParam(':exp', $expiration);
            }
            header("Location: verify_subscribers.php?email=" . urlencode($email));
            exit();
        } catch (PDOException $e) {
            error_log("Database error: " . $e->getMessage());
            header("Location: index.php?subscription=dberror");
            exit();
        }
    }

    // Handle the verification code submission from the modal
    if ($action == 'verify') {
        // Collect the six individual digits and combine them
        $code1 = filter_input(INPUT_POST, 'code1', FILTER_SANITIZE_NUMBER_INT);
        $code2 = filter_input(INPUT_POST, 'code2', FILTER_SANITIZE_NUMBER_INT);
        $code3 = filter_input(INPUT_POST, 'code3', FILTER_SANITIZE_NUMBER_INT);
        $code4 = filter_input(INPUT_POST, 'code4', FILTER_SANITIZE_NUMBER_INT);
        $code5 = filter_input(INPUT_POST, 'code5', FILTER_SANITIZE_NUMBER_INT);
        $code6 = filter_input(INPUT_POST, 'code6', FILTER_SANITIZE_NUMBER_INT);

        $verification_code = $code1 . $code2 . $code3 . $code4 . $code5 . $code6;

        if (strlen($verification_code) != 6 || !is_numeric($verification_code)) {
            header("Location: index.php?subscription=invalid_code");
            exit();
        }

        $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);

        try {
            // Find the matching unverified subscription
            $stmt = $con->prepare("SELECT id FROM subscribers WHERE email = :email AND verification_code = :code AND verified = 0 AND expiration > NOW()");
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':code', $verification_code);
            $stmt->execute();
            $subscription = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($subscription) {
                // Update the record as verified and remove the code
                $stmt = $con->prepare("UPDATE subscribers SET verified = 1, verification_code = NULL, expiration = NULL WHERE id = :id");
                $stmt->bindParam(':id', $subscription['id']);
                $stmt->execute();

                // Clear the session variable after successful verification
                unset($_SESSION['verify_email']);

                header("Location: index.php?subscription=success");
                exit();
            } else {
                header("Location: index.php?subscription=invalid_code");
                exit();
            }
        } catch (PDOException $e) {
            error_log("Database error: " . $e->getMessage());
            header("Location: index.php?subscription=dberror");
            exit();
        }
    }
}

// --- Main Page Logic: Data Fetching ---

// Update visit counter on the first visit of the session
if (!isset($_SESSION['visited'])) {
    try {
        $stmt = $con->prepare("UPDATE visits SET count = count + 1 WHERE id = 1");
        $stmt->execute();
        $_SESSION['visited'] = true;
    } catch (PDOException $e) {
        error_log("Visit counter update failed: " . $e->getMessage());
    }
}

// Fetch the total visits count
$visits = 0;
try {
    $stmt = $con->prepare("SELECT count FROM visits WHERE id = 1");
    $stmt->execute();
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($row) {
        $visits = $row['count'];
    }
} catch (PDOException $e) {
    // Error is logged and visits count defaults to 0
    error_log("Error fetching visits: " . $e->getMessage());
}

// Display subscription feedback messages based on URL parameters
$showModal = false;
$verifyEmail = $_SESSION['verify_email'] ?? '';
if (isset($_GET['subscription'])) {
    $subscriptionStatus = filter_input(INPUT_GET, 'subscription', FILTER_SANITIZE_SPECIAL_CHARS);
    $alertType = 'alert-danger';
    $message = '';

    switch ($subscriptionStatus) {
        case 'success':
            $alertType = 'alert-success';
            $message = 'Thank you for subscribing to our newsletter! You are now verified.';
            break;
        case 'exists':
            $alertType = 'alert-warning';
            $message = 'This email is already subscribed.';
            break;
        case 'invalid':
            $message = 'Please enter a valid email address.';
            break;
        case 'empty':
            $message = 'The email field cannot be empty.';
            break;
        case 'pending':
            // No alert message for 'pending', we will just show the modal.
            $showModal = true;
            break;
        case 'invalid_code':
            $message = 'The verification code is incorrect or has expired. Please try again.';
            $showModal = true; // Show the modal again to allow re-entry
            break;
        case 'error':
        case 'dberror':
            $message = 'Something went wrong. Please try again.';
            break;
    }

    if (!empty($message)) {
        // Output the alert message HTML
        echo "<div class='d-flex justify-content-center mt-5 w-100'><div class='alert {$alertType} alert-dismissible fade show text-center' role='alert' style='max-width: 600px; font-size: 1.5rem; position: fixed; top: 100px; left: 50%; transform: translateX(-50%); z-index: 1050;'>
                    {$message}
                    <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
                </div></div>";
    }
}

/**
 * Creates a safe, truncated preview of a text block.
 * @param string $content The full text content.
 * @param int $min_length The minimum length before truncation.
 * @return string The truncated preview with '...'
 */
function get_sentence_preview_safe($content, $min_length = 800)
{
    $content = strip_tags($content);
    if (strlen($content) <= $min_length) {
        return $content;
    }
    // Find the position of the first punctuation mark after the minimum length
    $pos = strpos($content, '.', $min_length) ?: strpos($content, '?', $min_length) ?: strpos($content, '!', $min_length);
    if ($pos === false) {
        // If no punctuation found, find the last space before the min_length to avoid splitting words
        $pos = strrpos(substr($content, 0, $min_length), ' ');
        if ($pos === false) {
            return substr($content, 0, $min_length) . '...';
        }
    }
    return substr($content, 0, $pos + 1) . '...';
}

// Fetch the main headline news article
$headline = null;
try {
    $sqlHeadline = "SELECT id, title, content, image_path, published_date FROM news WHERE is_headline = 1 ORDER BY published_date DESC, id DESC LIMIT 1";
    $stmtHeadline = $con->prepare($sqlHeadline);
    $stmtHeadline->execute();
    $headline = $stmtHeadline->fetch(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log("Error fetching headline: " . $e->getMessage());
}

// Fetch other news articles from the same date as the headline
$otherNews = [];
if ($headline) {
    try {
        $headline_date = $headline['published_date'];
        $headline_id = $headline['id'];
        $sqlOtherNews = "SELECT id, title, image_path, published_date FROM news WHERE published_date = :date AND id != :id AND is_headline = 0 ORDER BY published_date DESC, id DESC";
        $stmtOtherNews = $con->prepare($sqlOtherNews);
        $stmtOtherNews->bindParam(':date', $headline_date, PDO::PARAM_STR);
        $stmtOtherNews->bindParam(':id', $headline_id, PDO::PARAM_INT);
        $stmtOtherNews->execute();
        $otherNews = $stmtOtherNews->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error fetching other news: " . $e->getMessage());
    }
}

// Fetch the latest legal notices
$legalNotices = [];
try {
    $sqlLegalNotices = "SELECT id, first_name, middle_name, last_name, title, file_path, publish_date FROM legal_notices ORDER BY publish_date DESC LIMIT 10";
    $stmtLegalNotices = $con->prepare($sqlLegalNotices);
    $stmtLegalNotices->execute();
    $legalNotices = $stmtLegalNotices->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log("Error fetching legal notices: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Philippine Expose</title>
    <link rel="icon" href="dashboard0/dist/assets/images/icon1.jpg" type="image/x-icon" />
    <link href="assets/bootstrap-5.3.8-dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        /* General style from your old code */


        body {
            background-color: #f8f9fa;
        }

        .headline-img {
            aspect-ratio: 16/9;
            object-fit: cover;
            width: 100%;
        }

        .other-news-img {
            height: 200px;
            object-fit: cover;
            width: 100%;
        }

        .other-news-title {
            font-size: 1.1rem;
            font-weight: bold;
            color: #333;
            transition: color 0.3s ease;
        }

        .other-news-card:hover .other-news-title {
            color: #0d6efd;
        }

        .read-more-link {
            font-weight: bold;
            color: #333;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .read-more-link:hover {
            color: #0d6efd;
            text-decoration: underline;
        }

        .legal-notice-image {
            width: 100%;
            height: auto;
            max-height: 150px;
            object-fit: contain;
        }

        /* Custom styles for the verification code inputs */
        .verification-code-input-container {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-bottom: 1rem;
        }

        .verification-code-input {
            width: 45px;
            height: 50px;
            text-align: center;
            font-size: 1.5rem;
            border: 2px solid #ced4da;
            border-radius: 0.25rem;
            font-weight: bold;
        }

        /* Hide the up and down arrows for number inputs */
        .verification-code-input::-webkit-outer-spin-button,
        .verification-code-input::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        .verification-code-input {
            -moz-appearance: textfield;
        }

        .verification-code-input:focus {
            border-color: #0d6efd;
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
            outline: none;
        }

        .modal-content {
            border-radius: 1rem;
        }
    </style>
</head>

<body>
    <?php date_default_timezone_set('Asia/Manila');


    include "assets/includes/navbar-index.php"
    ?>
    <?php if ($headline) : ?>

        <div class="card headline-card mb-4 shadow rounded-3" style="margin-top: 170px;">
            <div class="row g-0">
                <div style="background-color: #f1f1f1; /* A light, soft grey */ border-bottom: 1px solid #ddd; padding: 8px 0; text-align: center; border-radius: 5px 5px 0 0;">
                    <h5 style="margin: 0; font-weight: 600; color: #555; text-transform: capitalize; letter-spacing: 1px; font-size: 1em; text-shadow: 1px 1px 1px #fff;">
                        <span style="color: #6c757d; font-size: 1.2em; margin-right: 5px;">&#9679;</span> Top Stories
                    </h5>
                </div>

                <div class="col-md-8">
                    <?php if ($headline['image_path']) : ?>
                        <img src='assets/images/news/<?php echo htmlspecialchars($headline['image_path']); ?>' class="img-fluid rounded-start headline-img" alt='<?php echo htmlspecialchars($headline['title']); ?>'>
                    <?php else : ?>
                        <div class="d-flex justify-content-center align-items-center bg-light headline-img">
                            <p>No image available</p>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="col-md-4">
                    <div class="card-body bg-light rounded-end-3 d-flex flex-column justify-content-center">
                        <h2 class="card-title fw-bold text-dark mb-3"><?php echo htmlspecialchars($headline['title']); ?></h2>
                        <p class="card-text text-muted mb-3"><?php echo htmlspecialchars(get_sentence_preview_safe($headline['content'])); ?></p>
                        <p class="card-text mt-auto"><a href="view-news.php?id=<?php echo $headline['id']; ?>" class="read-more-link">Read More »</a></p>
                        <p class="card-text"><small class="text-muted">Published: <?php echo htmlspecialchars($headline['published_date']); ?></small></p>
                    </div>
                </div>
            </div>
        </div>
    <?php else : ?>
        <p class="alert alert-info text-center">No headline news article found.</p>
    <?php endif; ?>

    <!-- Other News Section -->
    <div class="row row-cols-1 row-cols-md-3 g-4 mt-4">
        <?php if ($otherNews) : ?>
            <?php foreach ($otherNews as $news) : ?>
                <div class="col">
                    <div class="card other-news-card h-100 shadow-sm rounded-3">
                        <a href='view-news.php?id=<?php echo htmlspecialchars($news['id']); ?>' class="text-decoration-none">
                            <?php if ($news['image_path']) : ?>
                                <img src='assets/images/news/<?php echo htmlspecialchars($news['image_path']); ?>' class='card-img-top other-news-img rounded-top-3' alt='<?php echo htmlspecialchars($news['title']); ?>'>
                            <?php else : ?>
                                <div class="d-flex justify-content-center align-items-center bg-light other-news-img rounded-top-3">
                                    <p>No image</p>
                                </div>
                            <?php endif; ?>
                            <div class="card-body">
                                <h5 class="card-title other-news-title"><?php echo htmlspecialchars($news['title']); ?></h5>
                            </div>
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else : ?>
            <p class="alert alert-info text-center">No other news found for this date.</p>
        <?php endif; ?>
    </div>

    <div class="text-center mt-4"><a href="news.php" class="btn btn-danger btn-lg rounded-pill px-4 shadow">Click to See More News</a></div>
    </div>

    <!-- Call to Action Carousel -->
    <div id="ctaCarousel" class="carousel slide mt-5 shadow-lg" data-bs-ride="carousel">
        <div class="carousel-inner rounded-3">
            <div class="carousel-item active py-5 text-center bg-danger text-white">
                <div class="container">
                    <h2 class="fw-bold">Publish Your Legal Notice Today!</h2>
                    <p class="lead">Reach a wider audience quickly and efficiently.</p>
                    <a href="login.php" class="btn btn-warning btn-lg rounded-pill">Publish Now</a>
                </div>
            </div>
            <div class="carousel-item py-5 text-center bg-primary text-white">
                <div class="container">
                    <h2 class="fw-bold">Sign Up & Monitor Your Legal Notices</h2>
                    <p class="lead">Track inquiries, status updates, and payment transactions in one place.</p>
                    <a href="login.php" class="btn btn-warning btn-lg rounded-pill">Sign Up Free</a>
                </div>
            </div>
            <div class="carousel-item py-5 text-center bg-warning text-dark">
                <div class="container">
                    <h2 class="fw-bold">Secure and Easy Online Payments</h2>
                    <p class="lead">Manage your transactions with our secure payment gateway.</p>
                    <a href="login.php" class="btn btn-danger btn-lg rounded-pill">View Payment Options</a>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid mt-4">
        <hr class="border-dark">
    </div>

    <div class="container text-center py-4 bg-light rounded-3 shadow-sm mb-4">
        <h2 class="fw-bold text-dark">Latest Legal Notice Published</h2>
        <p class="text-muted">Your Official Source for Legal Updates</p>
    </div>

    <!-- Legal Notices Section -->
    <section id="legalnotice" class="container">
        <div class="pin_container">
            <h1>Latest Legal Notices</h1>
            <?php if ($legalNotices) : ?>
                <div class="row row-cols-1 row-cols-md-2 g-4">
                    <?php foreach ($legalNotices as $row) : ?>
                        <div class="col">
                            <div class="card h-100 shadow-sm rounded-3">
                                <div class="card-body d-flex flex-column flex-md-row align-items-center">
                                    <div class="flex-shrink-0 me-md-3 mb-3 mb-md-0" style="max-width: 200px;">
                                        <?php if (!empty($row['file_path'])) : ?>

                                            <a href="view-legalnotice.php?id=<?php echo htmlspecialchars($row['id']); ?>" class="text-decoration-none">
                                                <img
                                                    src="<?php echo htmlspecialchars($row['file_path']); ?>"
                                                    class="img-fluid rounded-3 legal-notice-image"
                                                    alt="<?php echo htmlspecialchars($row['title']); ?>">
                                            </a>
                                        <?php else : ?>
                                            <div class="bg-secondary text-white text-center p-4 rounded-3 legal-notice-image">No Image</div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h5 class="card-title fw-bold">
                                            <a href="view-legalnotice.php?id=<?php echo htmlspecialchars($row['id']); ?>" class="text-decoration-none text-dark"><?php echo htmlspecialchars($row['title']); ?></a>
                                        </h5>
                                        <h6 class="card-subtitle mb-2 text-muted"><?php echo htmlspecialchars(trim($row['first_name'] . ' ' . $row['middle_name'] . ' ' . $row['last_name'])); ?></h6>
                                        <p class="card-text"><small class="text-muted">Published on: <?php echo htmlspecialchars($row['publish_date']); ?></small></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else : ?>
                <p class="alert alert-info text-center">No legal notices found.</p>
            <?php endif; ?>
            <div class="text-center mt-4"><a href="legalnotices.php" class="btn btn-danger btn-lg rounded-pill px-4 shadow">Click to See More Legal Notices</a></div>
        </div>
    </section>



    <?php include "assets/includes/footer.php" ?>

    <!-- Subscription Confirmation Modal -->
    <div class="modal fade" id="confirmModal" tabindex="-1" aria-labelledby="confirmModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-3 shadow-lg">
                <div class="modal-header bg-primary text-white border-0 rounded-top-3">
                    <h5 class="modal-title" id="confirmModalLabel">Confirm Subscription</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4 text-center">
                    <i class="bi bi-envelope-check-fill text-primary display-4 mb-3"></i>
                    <p class="lead">Are you sure you want to subscribe with the email: <br><strong><span id="confirmEmail"></span></strong>?</p>
                </div>
                <div class="modal-footer justify-content-center border-0 pb-4">
                    <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" id="confirmSubscribeBtn" class="btn btn-primary rounded-pill px-4">Yes, Subscribe</button>
                </div>
            </div>
        </div>
    </div>



    <!-- Footer -->


    <script src="assets/bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init();

        document.addEventListener('DOMContentLoaded', function() {
            // *** FIX APPLIED HERE: Targeting the correct, visible form ID: 'subscribeForm' ***
            const subscriptionForm = document.getElementById('subscribeForm');

            const confirmModal = new bootstrap.Modal(document.getElementById('confirmModal'));

            // *** FIX APPLIED HERE: Getting the email input relative to the form, or by its unique ID.
            // It's already uniquely named 'subscriptionEmail'
            const subscriptionEmailInput = document.getElementById('subscriptionEmail');

            const confirmEmailSpan = document.getElementById('confirmEmail');
            const confirmSubscribeBtn = document.getElementById('confirmSubscribeBtn');

            // Check that the form exists before trying to add an event listener
            if (subscriptionForm && subscriptionEmailInput) {
                // Intercept the original form submission to show the confirmation modal
                subscriptionForm.addEventListener('submit', function(event) {
                    event.preventDefault(); // Stop the form from submitting normally

                    const email = subscriptionEmailInput.value;

                    if (email) {
                        confirmEmailSpan.textContent = email;
                        confirmModal.show();
                    }
                });

                // Handle the click on the "Yes, Subscribe" button
                confirmSubscribeBtn.addEventListener('click', function() {
                    // Un-prevent the original form submission
                    subscriptionForm.submit();
                });
            }


            // Auto-show the verification modal on page load if the condition is met
            <?php if (isset($_GET['subscription']) && $_GET['subscription'] == 'pending') : ?>
                const verifyModal = new bootstrap.Modal(document.getElementById('verifyModal'));
                verifyModal.show();
            <?php endif; ?>

            // New JavaScript for verification code inputs (unrelated to this specific fix, but left for completeness)
            const verificationInputs = document.querySelectorAll('.verification-code-input');

            verificationInputs.forEach((input, index) => {
                input.addEventListener('input', (event) => {
                    // Enforce single-digit input
                    if (event.target.value.length > 1) {
                        event.target.value = event.target.value.slice(0, 1);
                    }

                    // Move to the next input field automatically
                    if (event.target.value.length === 1 && index < verificationInputs.length - 1) {
                        verificationInputs[index + 1].focus();
                    }
                });

                input.addEventListener('keydown', (event) => {
                    // If the user presses backspace on an empty field, move to the previous one
                    if (event.key === 'Backspace' && event.target.value === '' && index > 0) {
                        verificationInputs[index - 1].focus();
                    }
                });
            });
        });
    </script>
</body>

</html>