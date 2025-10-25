<?php
// Include your DB connection
include 'assets/includes/database.php'; // or whatever your file is

// Get the search term
$query = $_GET['query'] ?? '';

if ($query !== '') {
    // Use prepared statement to avoid SQL injection
    $sql = "SELECT
                id,
                title,
                first_name,
                middle_name,
                last_name,
                publish_date,
                rtc,
                file_path
            FROM legal_notices
            WHERE
                title LIKE :search OR
                first_name LIKE :search OR
                last_name LIKE :search OR
                rtc LIKE :search OR
                publish_date LIKE :search
            ORDER BY publish_date DESC";

    // Prepare the SQL statement
    $stmt = $con->prepare($sql);

    // Bind the parameter
    $likeSearch = '%' . $query . '%';
    $stmt->bindParam(':search', $likeSearch, PDO::PARAM_STR);

    // Execute the query
    $stmt->execute();

    // Fetch the results
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
} else {
    // If no search term is provided, fetch all or return empty depending on your need
    $results = [];
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Phillipine Expose - Search Results</title>
    <link rel="icon" href="dashboard0/dist/assets/images/icon1.jpg" type="image/x-icon" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"
        integrity="sha512-9usAa10IRO0HhonpyAIVpjrylPvoDwiPUiKdWk5t3PyolY1cOd4DSE0Ga+ri4AuTroPR5aQvXU9xC6qOPnzFeg=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <style>
        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            margin: 0;
        }

        .container {
            margin-top: 100px;
            margin-bottom: 30px;
            flex-grow: 1;
            /* Allow container to take up available vertical space */
        }

        .search-results-container {
            margin-top: 20px;
        }

        .search-result-item {
            border: 1px solid #ddd;
            padding: 15px;
            margin-bottom: 15px;
            border-radius: 5px;
            display: flex;
            align-items: center;
        }

        .search-result-image-container {
            width: 200px;
            /* Set the fixed width for the container */
            height: auto;
            margin-right: 15px;
            overflow: hidden;
            /* Clip any image overflow */
            cursor: pointer;
            /* Indicate it's clickable */
        }

        .search-result-image {
            width: 100%;
            /* Make image fill the container */
            height: auto;
            display: block;
            /* Remove extra bottom spacing */
            object-fit: contain;
            /* Maintain aspect ratio */
        }

        .search-result-details {
            flex-grow: 1;
        }

        .search-result-title {
            font-weight: bold;
            margin-bottom: 5px;
        }

        .search-result-author {
            color: #777;
            margin-bottom: 3px;
            font-size: 0.9em;
        }

        .search-result-date {
            color: #999;
            font-size: 0.8em;
        }

        .no-results {
            text-align: center;
            padding: 20px;
            border: 1px solid #eee;
            border-radius: 5px;
            background-color: #f9f9f9;
        }

        .footer {
            background-color: #343a40;
            color: #fff;
            padding: 20px 0;
            text-align: center;
            margin-top: auto;
            /* Push footer to the bottom */
        }

        .footer .container {
            margin-top: 0;
            margin-bottom: 0;
        }

        .footer .row {
            justify-content: space-between;
            align-items: center;
        }

        .footer h5 {
            margin-bottom: 10px;
        }

        .footer .list-inline {
            margin-bottom: 0;
        }

        .footer .list-inline-item {
            margin-right: 10px;
        }

        .footer .list-inline-item:last-child {
            margin-right: 0;
        }

        .footer a {
            color: #fff;
            text-decoration: none;
        }

        .footer a:hover {
            color: #f8f9fa;
        }

        /* Modal Styles */
        .modal {
            display: none;
            /* Hidden by default */
            position: fixed;
            /* Stay in place */
            z-index: 1;
            /* Sit on top */
            left: 0;
            top: 0;
            width: 100%;
            /* Full width */
            height: 100%;
            /* Full height */
            overflow: auto;
            /* Enable scroll if needed */
            background-color: rgba(0, 0, 0, 0.9);
            /* Black w/ opacity */
        }

        .modal-content {
            margin: auto;
            display: block;
            width: 80%;
            max-width: 700px;
        }

        #caption {
            margin: auto;
            display: block;
            width: 80%;
            max-width: 700px;
            text-align: center;
            color: #ccc;
            padding: 10px 0;
            height: 150px;
        }

        .modal-content,
        #caption {
            animation-name: zoom;
            animation-duration: 0.6s;
        }

        @keyframes zoom {
            from {
                transform: scale(0)
            }

            to {
                transform: scale(1)
            }
        }

        .close-modal {
            position: absolute;
            top: 15px;
            right: 35px;
            color: #f1f1f1;
            font-size: 40px;
            font-weight: bold;
            transition: 0.3s;
            cursor: pointer;
        }

        .close-modal:hover,
        .close-modal:focus {
            color: #bbb;
            text-decoration: none;
            cursor: pointer;
        }

        /* Adjust image size in modal for smaller screens */
        @media (max-width: 768px) {
            .modal-content {
                width: 95%;
            }

            #caption {
                width: 95%;
            }
        }

        .modal-content {
            margin: auto;
            display: block;
            width: 80%;
            max-width: 700px;
            margin-top: 70px;
            /* Add some top margin */
            padding-top: 10px;
            /* Or add some top padding */
        }
    </style>
</head>

<body>

    <?php
    date_default_timezone_set('Asia/Manila');
    $philippine_datetime = date('l, F j, Y h:i:s A');
    ?>
    <?php include "assets/includes/navbar-legalnotice.php" ?>

    <div class="container">
        <h1>Search Results for "<?php echo htmlspecialchars($query); ?>"</h1>

        <div class="search-results-container">
            <?php if ($results): ?>
                <?php foreach ($results as $row): ?>
                    <div class="search-result-item">
                        <div class="search-result-image-container">
                            <?php if (!empty($row['file_path'])): ?>
                                <img src="<?php echo htmlspecialchars($row['file_path']); ?>"
                                    class="search-result-image" alt="<?php echo htmlspecialchars($row['title']); ?>"
                                    onclick="openModal(this);">
                            <?php else: ?>
                                <div class="bg-secondary text-white text-center p-2 search-result-image-container" style="width: 200px;">No Image</div>
                            <?php endif; ?>
                        </div>
                        <div class="search-result-details">
                            <div class="search-result-title"><a href="view-legalnotice.php?id=<?php echo $row['id']; ?>"><?php echo htmlspecialchars($row['title']); ?></a></div>
                            <div class="search-result-author">By: <?php echo htmlspecialchars(trim($row['first_name'] . ' ' . $row['middle_name'] . ' ' . $row['last_name'])); ?></div>
                            <div class="search-result-date">Published on: <?php echo date("F j, Y", strtotime($row['publish_date'])); ?></div>
                        </div>
                        <div id="imageModal" class="modal" onclick="closeModal()">
                            <span class="close-modal">&times;</span>
                            <img class="modal-content" id="zoomedImage">
                            <div id="caption"></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="no-results">No legal notices found matching your search criteria.</p>
            <?php endif; ?>
        </div>
    </div>

    <footer class="bg-dark text-light py-4 footer">
        <div class="container">
            <div class="row justify-content-between align-items-center">
                <div class="col-md-6">
                    <h5 class="mb-3">Follow Us</h5>
                    <ul class="list-inline">
                        <li class="list-inline-item"><a href="#" class="text-light"><i
                                    class="fab fa-facebook-square fa-2x"></i></a></li>
                        <li class="list-inline-item"><a href="#" class="text-light"><i
                                    class="fab fa-twitter-square fa-2x"></i></a></li>
                        <li class="list-inline-item"><a href="#" class="text-light"><i
                                    class="fab fa-youtube-square fa-2x"></i></a></li>
                        <li class="list-inline-item"><a href="#" class="text-light"><i
                                    class="fab fa-instagram-square fa-2x"></i></a></li>
                        <li class="list-inline-item"><a href="#" class="text-light"><i
                                    class="fab fa-linkedin fa-2x"></i></a></li>
                    </ul>
                </div>
                <div class="col-md-6 text-md-end">
                    <p>&copy; <?php echo date("Y"); ?> Philippine Expose. All Rights Reserved.</p>
                </div>
            </div>
        </div>
    </footer>

    <script>
        // Get the modal
        var modal = document.getElementById("imageModal");

        // Get the image and insert it inside the modal - use event delegation
        function openModal(img) {
            modal.style.display = "block";
            var modalImg = document.getElementById("zoomedImage");
            var captionText = document.getElementById("caption");
            modalImg.src = img.src;
            captionText.innerHTML = img.alt;
        }

        // Get the <span> element that closes the modal
        var span = document.getElementsByClassName("close-modal")[0];

        // When the user clicks on <span> (x), close the modal
        function closeModal() {
            modal.style.display = "none";
        }

        // Close the modal if the user clicks outside of it
        window.onclick = function(event) {
            if (event.target == modal) {
                modal.style.display = "none";
            }
        }
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init();
    </script>

</body>

</html>