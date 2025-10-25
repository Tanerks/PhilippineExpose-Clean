<?php
// Include your database connection file
require_once 'assets/includes/database.php';

// Check if the 'id' parameter exists in the GET request
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $legalNoticeId = $_GET['id'];

    try {
        // Fetch the specific legal notice based on the ID
        $sqlLegal = "SELECT
                            ln.id,
                            ln.title,
                            ln.publish_date,
                            ln.file_path AS file_path,
                            ln.content,
                            ln.first_name,
                            ln.middle_name,
                            ln.last_name
                        FROM legal_notices ln
                        WHERE ln.id = :id";
        $stmtLegal = $con->prepare($sqlLegal);
        $stmtLegal->bindParam(':id', $legalNoticeId, PDO::PARAM_INT);
        $stmtLegal->execute();
        $legalNotice = $stmtLegal->fetch(PDO::FETCH_ASSOC);

        if (!$legalNotice) {
            echo "<p class='text-center'>Legal notice not found.</p>";
            exit();
        }

        $fullName = trim($legalNotice['first_name'] . ' ' . $legalNotice['middle_name'] . ' ' . $legalNotice['last_name']);
    } catch (PDOException $e) {
        echo "Database Error: " . $e->getMessage();
        exit();
    }
} else {
    // If the 'id' parameter is missing or not valid, display an error
    echo "<p class='text-center'>Invalid legal notice ID.</p>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo htmlspecialchars($legalNotice['title'] ?? 'Legal Notice Details'); ?> - Philippine Expose</title>
    <link rel="icon" href="dashboard0/dist/assets/images/icon1.jpg" type="image/x-icon" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .card {
            max-width: 800px;
            margin: 30px auto;
        }

        .card-img-top {
            max-height: auto;
            object-fit: cover;
            cursor: zoom-in;
            transition: opacity 0.3s;
        }

        .card-img-top:hover {
            opacity: 0.9;
        }

        /* Modal Styles */
        .modal-content {
            background-color: transparent;
            border: none;
            /* Ensure the content uses the full height */
            height: 100%;
        }

        .modal-body {
            position: relative;
            padding: 0;
            overflow: hidden;
            display: flex;
            justify-content: center;
            align-items: center;
            /* Make modal-body fully utilize the space */
            height: 100%;
        }

        .modal-dialog {
            max-width: 95vw;
            margin: 1.75rem auto;
            /* Crucial for small screens: makes the modal use most of the viewport height */
            height: 95vh;
        }

        /* Zoomable Image Styles */
        #modalImage {
            max-width: 100%;
            max-height: 100%;
            /* Use 100% of modal-body height */
            height: auto;
            display: block;
            object-fit: contain;
            transition: transform 0.3s ease-out;
            transform-origin: center center;
            cursor: grab;
            /* Stop text selection interference during drag */
            user-select: none;
            touch-action: none;
            /* Prevents default mobile scroll/zoom interference */
        }

        /* Cursor changes when actively dragging */
        .is-dragging {
            cursor: grabbing !important;
        }

        /* ----------------------------------------------------------------- */
        /* ZOOM CONTROLS OVERLAY: CORRECTED POSITIONING AND VISIBILITY */
        /* ----------------------------------------------------------------- */
        /* ----------------------------------------------------------------- */
        /* ZOOM CONTROLS: VERTICAL STACK (+ on Top, - on Bottom) */
        /* ----------------------------------------------------------------- */
        .zoom-controls {
            position: absolute;
            /* Position the control box in the bottom-right corner */
            bottom: 20px;
            right: 20px;
            top: unset;
            left: unset;
            z-index: 20;

            /* FIX: Use Flexbox and stack items vertically */
            display: flex;
            flex-direction: column;
            /* This stacks the buttons vertically */
            gap: 10px;
            /* Vertical space between the buttons */

            /* Padding for the container box to wrap snugly */
            padding: 8px;

            /* Ensure the container only wraps the content */
            width: fit-content;
            height: fit-content;

            border-radius: 12px;
            background-color: rgba(0, 0, 0, 0.8);

            /* Center the items horizontally within the narrow container */
            align-items: center;
            justify-content: center;
        }

        .zoom-controls button {
            /* High-contrast, circular buttons */
            background-color: #000;
            color: white;
            border: 2px solid white;
            width: 45px;
            height: 45px;
            border-radius: 50%;

            /* Optimized font size for symbols */
            font-size: 2rem;
            line-height: 1;

            cursor: pointer;
            transition: background-color 0.2s, border-color 0.2s;

            /* Center the symbol */
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 0;
            /* Remove internal button padding */
            margin: 0;
            /* Remove internal button margin */
        }

        .zoom-controls button:hover {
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
    <?php
    date_default_timezone_set('Asia/Manila');
    $philippine_datetime = date('l, F j, Y h:i:s A');
    ?>

    <?php include "assets/includes/navbar-legalnotice.php" ?>

    <main class="mt-5 pt-4">
        <div class="container">
            <div class="card">
                <div class="card-body">
                    <h2 class="card-title"><?php echo htmlspecialchars($legalNotice['title'] ?? ''); ?></h2>
                    <h6 class="card-subtitle mb-2 text-muted">Published on: <?php echo isset($legalNotice['publish_date']) ? date("F j, Y", strtotime($legalNotice['publish_date'])) : ''; ?></h6>
                    <h6 class="card-subtitle mb-2 text-muted">By: <?php echo htmlspecialchars($fullName ?? ''); ?></h6>

                    <?php if (!empty($legalNotice['file_path'] ?? '')): ?>
                        <a href="#" data-bs-toggle="modal" data-bs-target="#imageModal" data-img-src="<?php echo htmlspecialchars($legalNotice['file_path']); ?>">
                            <img src="<?php echo htmlspecialchars($legalNotice['file_path']); ?>"
                                class="card-img-top mb-3"
                                alt="<?php echo htmlspecialchars($legalNotice['title'] ?? ''); ?> (Click to enlarge)">
                        </a>
                    <?php endif; ?>

                    <div class="card-text">
                        <?php echo $legalNotice['content'] ?? ''; ?>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <div class="modal fade" id="imageModal" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-0 pb-0">
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center pt-0">
                    <div class="zoom-controls">
                        <button id="zoomInBtn">+</button>
                        <button id="zoomOutBtn">-</button>
                    </div>

                    <img id="modalImage" src="" alt="Enlarged Legal Notice Image">
                </div>
            </div>
        </div>
    </div>
    <footer class="bg-dark text-light py-4">
        <div class="container">
            <div class="row justify-content-between align-items-center">
                <div class="col-md-6">
                    <h5 class="mb-3">Follow Us</h5>
                    <ul class="list-inline">
                        <li class="list-inline-item"><a href="#" class="text-light"><i class="fab fa-facebook-square fa-2x"></i></a></li>
                        <li class="list-inline-item"><a href="#" class="text-light"><i class="fab fa-twitter-square fa-2x"></i></a></li>
                        <li class="list-inline-item"><a href="#" class="text-light"><i class="fab fa-youtube-square fa-2x"></i></a></li>
                        <li class="list-inline-item"><a href="#" class="text-light"><i class="fab fa-instagram-square fa-2x"></i></a></li>
                        <li class="list-inline-item"><a href="#" class="text-light"><i class="fab fa-linkedin fa-2x"></i></a></li>
                    </ul>
                </div>
                <div class="col-md-6 text-md-end">
                    <p>&copy; <?php echo date("Y"); ?> Philippine Expose. All Rights Reserved.</p>
                </div>
            </div>
        </div>
    </footer>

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

        function applyTransform(image) {
            // Apply scale and translate (pan)
            image.style.transform = `scale(${currentScale}) translate(${currentX}px, ${currentY}px)`;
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
            if (currentScale > 1) {
                e.preventDefault();
                isDragging = true;
                const modalImage = document.getElementById('modalImage');
                modalImage.classList.add('is-dragging');

                // Get the starting mouse/touch coordinates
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

                // 1. Load Image when modal is shown & Reset state
                imageModal.addEventListener('show.bs.modal', function(event) {
                    const triggerLink = event.relatedTarget;
                    const imgSrc = triggerLink.getAttribute('data-img-src');
                    modalImage.src = imgSrc;

                    // Reset all states when opening the modal
                    currentScale = 1;
                    currentX = 0;
                    currentY = 0;
                    modalImage.style.transform = `scale(1) translate(0px, 0px)`;

                    // CRITICAL FIX: Hide page scrollbars when modal is open
                    document.body.style.overflow = 'hidden';
                });

                // 2. Reset zoom/pan state when modal is closed
                imageModal.addEventListener('hidden.bs.modal', function() {
                    // Restore page scrollbars when modal is closed
                    document.body.style.overflow = '';
                    modalImage.style.transform = `scale(1) translate(0px, 0px)`;
                });

                // 3. Attach zoom button listeners
                zoomInBtn.addEventListener('click', () => zoom('in'));
                zoomOutBtn.addEventListener('click', () => zoom('out'));

                // 4. Attach Panning Listeners

                // Mouse Events (Desktop)
                modalImage.addEventListener('mousedown', handleStart);
                window.addEventListener('mousemove', handleMove);
                window.addEventListener('mouseup', handleEnd);

                // Touch Events (Mobile)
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