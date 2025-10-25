<?php
require_once 'assets/includes/database.php';

$news_item = null;
$news_id = null;

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $news_id = $_GET['id'];
    $sql = "SELECT title, published_date, image_path, content FROM news WHERE id = :id";
    try {
        $stmt = $con->prepare($sql);
        $stmt->bindParam(':id', $news_id, PDO::PARAM_INT);
        $stmt->execute();
        $news_item = $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        // Handle error, but don't exit to display the page content
    } // REMOVE the unnecessary closing brace here
} // This brace closes the catch block and the outer 'if' block.
?>

<!DOCTYPE html>
<html lang="en">

<head>
       
    <meta charset="UTF-8" />
       
    <meta name="viewport" content="width=device-width, initial-scale=1" />
        <title><?php echo htmlspecialchars($news_item['title'] ?? 'News Details'); ?> - Philippine Expose</title>
       
    <link rel="icon" href="dashboard0/dist/assets/images/icon1.jpg" type="image/x-icon" />

       
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
       
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet" />
       
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />
       
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.min.css" />
       
    <link rel="stylesheet" href="assets/css/style.css" />
    <style>
        /* --- FIX: Eliminate Space Below Footer --- */
        html,
        body {
            /* Critical: Removes default browser margins/padding */
            margin: 0;
            padding: 0;

            /* Forces the page to occupy the minimum necessary height */
            min-height: 100vh;
            width: 100%;

            /* Ensures padding and borders don't add to the width/height */
            box-sizing: border-box;
        }

        /* Fixes any remaining margin below the last element before the footer */
        main {
            margin-bottom: 0 !important;
        }

        /* If your footer itself has an inner class or ID, ensure it has no top margin */
        /* For example, if your footer is in a <div> with class .site-footer */
        /*
.site-footer {
    margin-top: 0 !important;
}
*/
        /* Custom style for the main news content container */
        .custom-news-card {
            max-width: 800px;
            margin: 0 auto;
        }

        /* Styles for the image that triggers the modal */
        .card-img-top {
            max-height: auto;
            object-fit: cover;
            cursor: zoom-in;
            transition: opacity 0.3s;
        }

        .card-img-top:hover {
            opacity: 0.9;
        }

        /* --- Modal Container Styles --- */
        .modal-content {
            background-color: transparent;
            border: none;
            height: 100%;
        }

        .modal-body {
            position: relative;
            padding: 0;
            overflow: hidden;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100%;
        }

        .modal-dialog {
            max-width: 95vw;
            margin: 1.75rem auto;
            height: 95vh;
        }

        /* Zoomable Image Styles */
        #modalImage {
            max-width: 100%;
            max-height: 100%;
            height: auto;
            display: block;
            object-fit: contain;
            transition: transform 0.3s ease-out;
            transform-origin: center center;
            cursor: grab;
            /* Changed to 'grab' for better UX when not zoomed */
            user-select: none;
            touch-action: none;
        }

        .is-dragging {
            cursor: grabbing !important;
        }

        /* ----------------------------------------------------------------- */
        /* ----------------------------------------------------------------- */
        /* ZOOM CONTROLS OVERLAY: VERTICAL STACK (+ on Top, - on Bottom) */
        /* ----------------------------------------------------------------- */
        .zoom-controls-overlay {
            position: absolute;
            bottom: 20px;
            right: 20px;
            top: unset;
            left: unset;
            z-index: 20;

            /* FIX: Use Flexbox and stack vertically */
            display: flex;
            flex-direction: column;
            /* Stacks the items vertically */
            gap: 10px;
            /* Space between buttons */

            /* FIX: Padding for minimal vertical and horizontal size */
            padding: 8px;
            /* Uniform padding */

            /* Ensure the container only wraps the buttons' content */
            width: fit-content;
            height: fit-content;

            border-radius: 12px;
            background-color: rgba(0, 0, 0, 0.8);

            align-items: center;
            /* Centers the buttons horizontally within the overlay */
            justify-content: center;
        }

        .zoom-controls-overlay button {
            /* Button size remains optimal */
            background-color: #000;
            color: white;
            border: 2px solid white;
            width: 45px;
            height: 45px;
            border-radius: 50%;

            /* Optimized font size and centering for the symbols */
            font-size: 2rem;
            line-height: 1;

            cursor: pointer;
            transition: background-color 0.2s, border-color 0.2s;

            display: flex;
            justify-content: center;
            align-items: center;
            padding: 0;
            margin: 0;
        }

        .zoom-controls-overlay button:hover {
            background-color: #333;
            border-color: #eee;
        }

        /* --- Enhance Modal Close Button Visibility (Red Circle) --- */

        /* 1. Ensure the modal header is positioned correctly and remove its default padding/border */
        .modal-header {
            position: absolute;
            /* Allows child button to be positioned absolutely relative to modal */
            top: 0;
            right: 0;
            width: 100%;
            /* Spans the full width of the modal for positioning */
            border: none !important;
            padding: 0 !important;
            z-index: 30;
            /* Ensure it stays above the image and zoom controls */
            background-color: transparent !important;
        }

        /* 2. Target the actual close button element and apply the red style */
        .modal-header .btn-close {
            /* Position the button in the absolute upper-right corner */
            position: absolute;
            top: 15px;
            right: 15px;

            /* Highly visible Red background */
            background-color: #dc3545;
            /* Bootstrap's danger red */

            /* Make the button a noticeable circle */
            width: 40px;
            height: 40px;
            border-radius: 50%;

            /* Ensure the icon remains visible */
            opacity: 1;

            /* White 'X' icon (Bootstrap's btn-close-white provides the white X) */
            /* Remove any conflicting filters from previous attempts */
            filter: none;

            /* Add a strong shadow for contrast against the image */
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.6);

            /* Override default icon size if necessary (optional) */
            background-size: 50%;

            transition: background-color 0.2s, box-shadow 0.2s;
        }

        /* Hover effect */
        .modal-header .btn-close:hover {
            background-color: #c82333;
            /* Darker red on hover */
            opacity: 1;
            box-shadow: 0 0 8px rgba(255, 0, 0, 0.7);
        }
    </style>
</head>

<body>
    <?php date_default_timezone_set('Asia/Manila');
    $philippine_datetime = date('l, F j, Y h:i:s A');
    // PHP code to fetch $news_item is assumed to be working correctly here.
    // ...
    ?>

    <?php include "assets/includes/navbar-news.php" ?>

    <main>
        <div class="container mt-5">
            <div class="mb-3">
                <?php
                if ($news_item) {
                    echo "<div class='card custom-news-card'>";
                    echo "<div class='card-body'>";
                    echo "<h2 class='card-title'>" . htmlspecialchars($news_item["title"]) . "</h2>";
                    echo "<p class='card-subtitle mb-2 text-muted'>" . date("F j, Y", strtotime($news_item["published_date"])) . "</p>";

                    if ($news_item["image_path"]) {
                        $fullImagePath = "assets/images/news/" . htmlspecialchars($news_item["image_path"]);
                        echo "<a href='#' data-bs-toggle='modal' data-bs-target='#imageModal' data-img-src='$fullImagePath' style='cursor: zoom-in;'>";
                        echo "<img src='$fullImagePath' alt='" . htmlspecialchars($news_item["title"]) . "' class='img-fluid rounded mb-3' />";
                        echo "</a>";
                    } else {
                        echo "<p class='text-center'>No image available.</p>";
                    }

                    echo "<div class='card-text'>" . $news_item["content"] . "</div>";
                    echo "</div>";
                    echo "</div>";
                } else {
                    echo "<p class='text-center'>News item not found or invalid ID.</p>";
                }
                ?>
            </div>
        </div>
        <div id="ctaCarousel" class="carousel slide mt-5" data-bs-ride="carousel">
            <div class="carousel-inner">

                <div class="carousel-item active" style="background-color: #dc3545; color: #fff;">
                    <div class="container-fluid py-5 text-center">
                        <h2>Publish Your Legal Notice Today!</h2>
                        <p class="lead">Reach a wider audience quickly and efficiently.</p>
                        <a href="login.php" class="btn btn-warning btn-lg rounded-pill">Publish Now</a>
                    </div>
                </div>

                <div class="carousel-item" style="background-color: #007bff; color: #fff;">
                    <div class="container-fluid py-5 text-center">
                        <h2>Sign Up & Monitor Your Legal Notices</h2>
                        <p class="lead">Track inquiries, status updates, and payment transactions in one place.</p>
                        <a href="login.php" class="btn btn-warning btn-lg rounded-pill">Sign Up Free</a>
                    </div>
                </div>

                <div class="carousel-item" style="background-color: #ffc107; color: #212529;">
                    <div class="container-fluid py-5 text-center">
                        <h2>Secure and Easy Online Payments</h2>
                        <p class="lead">Manage your transactions with our secure payment gateway.</p>
                        <a href="login.php" class="btn btn-danger btn-lg rounded-pill">View Payment Options</a>
                    </div>
                </div>

            </div>
        </div>
    </main>

    <?php include "assets/includes/footer.php" ?>

    <div class="modal fade" id="imageModal" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content">

                <div class="modal-header border-0 pb-0">
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <img id="modalImage" src="" alt="Enlarged Image">

                    <div class="zoom-controls-overlay">
                        <button id="zoomInBtn">+</button>
                        <button id="zoomOutBtn">-</button>
                    </div>
                </div>

            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init();

        let currentScale = 1;
        let currentX = 0;
        let currentY = 0;
        let isDragging = false;
        let startX, startY;

        const zoomStep = 0.2;
        const maxScale = 4.0;
        const minScale = 1.0;

        /* --- Panning/Zooming Functions --- */

        function applyTransform(image) {
            // Apply scale and translate (pan)
            image.style.transform = `scale(${currentScale}) translate(${currentX}px, ${currentY}px)`;
            image.style.cursor = currentScale > minScale ? 'grab' : 'zoom-in';
        }

        function zoom(direction) {
            const modalImage = document.getElementById('modalImage');

            if (direction === 'in') {
                currentScale = Math.min(maxScale, currentScale + zoomStep);
            } else if (direction === 'out') {
                currentScale = Math.max(minScale, currentScale - zoomStep);
            }

            // If we zoom out to the original size, reset the pan position to center it
            if (currentScale === minScale) {
                currentX = 0;
                currentY = 0;
                modalImage.style.maxHeight = '100%';
                modalImage.style.transform = `scale(1) translate(0px, 0px)`;
                return;
            } else {
                modalImage.style.maxHeight = 'unset'; // Remove height limit when zoomed
            }

            applyTransform(modalImage);
        }

        /* --- Panning (Dragging) Logic --- */

        function getClientCoords(e) {
            // Check for touch event (mobile)
            if (e.touches && e.touches.length > 0) {
                return {
                    clientX: e.touches[0].clientX,
                    clientY: e.touches[0].clientY
                };
            }
            // Fallback to mouse event (desktop)
            return {
                clientX: e.clientX,
                clientY: e.clientY
            };
        }

        function handleStart(e) {
            const coords = getClientCoords(e);

            // Only allow dragging if the image is zoomed in
            if (currentScale > minScale) {
                e.preventDefault();
                isDragging = true;
                const modalImage = document.getElementById('modalImage');
                modalImage.classList.add('is-dragging');

                startX = coords.clientX;
                startY = coords.clientY;

                // Stop the smooth transition while dragging
                modalImage.style.transition = 'none';
            }
        }

        function handleMove(e) {
            if (!isDragging) return;
            e.preventDefault(); // Crucial to prevent mobile scrolling

            const coords = getClientCoords(e);
            const modalImage = document.getElementById('modalImage');

            // Calculate the distance moved
            const dx = coords.clientX - startX;
            const dy = coords.clientY - startY;

            // Update the current position based on the drag distance
            currentX += dx;
            currentY += dy;

            // Apply the new position
            applyTransform(modalImage);

            // Reset the starting position for the next movement chunk
            startX = coords.clientX;
            startY = coords.clientY;
        }

        function handleEnd(e) {
            if (!isDragging) return;
            isDragging = false;
            const modalImage = document.getElementById('modalImage');
            modalImage.classList.remove('is-dragging');

            // Restore the smooth transition after dragging is finished
            modalImage.style.transition = 'transform 0.3s ease-out';
        }

        /* --- Initialization --- */

        document.addEventListener('DOMContentLoaded', function() {
            const imageModal = document.getElementById('imageModal');
            const modalImage = document.getElementById('modalImage');
            const zoomInBtn = document.getElementById('zoomInBtn');
            const zoomOutBtn = document.getElementById('zoomOutBtn');

            if (imageModal && modalImage) {

                // 1. Load Image and Reset state when modal is shown
                imageModal.addEventListener('show.bs.modal', function(event) {
                    const triggerLink = event.relatedTarget;
                    const imgSrc = triggerLink.getAttribute('data-img-src');
                    modalImage.src = imgSrc;

                    // Reset all states when opening the modal
                    currentScale = 1;
                    currentX = 0;
                    currentY = 0;
                    modalImage.style.transform = `scale(1) translate(0px, 0px)`;
                    modalImage.style.maxHeight = '100%';

                    // Hide page scrollbars
                    document.body.style.overflow = 'hidden';
                });

                // 2. Reset zoom/pan state when modal is closed
                imageModal.addEventListener('hidden.bs.modal', function() {
                    // Restore page scrollbars
                    document.body.style.overflow = '';
                    modalImage.style.transform = `scale(1) translate(0px, 0px)`;
                });

                // 3. Attach zoom button listeners
                zoomInBtn.addEventListener('click', () => zoom('in'));
                zoomOutBtn.addEventListener('click', () => zoom('out'));

                // 4. Attach Panning Listeners
                modalImage.addEventListener('mousedown', handleStart);
                window.addEventListener('mousemove', handleMove);
                window.addEventListener('mouseup', handleEnd);
                modalImage.addEventListener('touchstart', handleStart, {
                    passive: false
                });
                modalImage.addEventListener('touchmove', handleMove, {
                    passive: false
                });
                modalImage.addEventListener('touchend', handleEnd);
            }
        });
    </script>
</body>

</html>