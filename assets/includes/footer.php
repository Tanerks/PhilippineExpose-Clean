<?php
require_once 'assets/includes/database.php';
$visits = 0;
try {
    $stmt = $con->prepare("SELECT count FROM visits WHERE id = 1");
    $stmt->execute();
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($row) {
        $visits = $row['count'];
    }
} catch (PDOException $e) {
    error_log("Error fetching visits: " . $e->getMessage());
}
?>



<footer class="bg-dark text-light py-3 mt-3">
    <div class="container-fluid">
        <div class="row text-center justify-content-center align-items-center">
            <div class="col-md-3 mb-3 mb-md-0">
                <h5 class="mb-2 fw-bold">Follow Us</h5>
                <ul class="list-inline">
                    <li class="list-inline-item me-2"><a href="#" class="text-light" aria-label="Facebook"><i class="fab fa-facebook-square fa-2x"></i></a></li>
                    <li class="list-inline-item me-2"><a href="#" class="text-light" aria-label="Twitter"><i class="fab fa-twitter-square fa-2x"></i></a></li>
                    <li class="list-inline-item me-2"><a href="#" class="text-light" aria-label="YouTube"><i class="fab fa-youtube-square fa-2x"></i></a></li>
                    <li class="list-inline-item me-2"><a href="#" class="text-light" aria-label="Instagram"><i class="fab fa-instagram-square fa-2x"></i></a></li>
                    <li class="list-inline-item"><a href="#" class="text-light" aria-label="LinkedIn"><i class="fab fa-linkedin fa-2x"></i></a></li>
                </ul>
            </div>

            <div class="col-md-2 mb-3 mb-md-0 d-flex justify-content-center">
                <div class="card bg-white text-dark shadow border rounded-3" style="width: 150px; height: 150px;">
                    <div class="card-body p-2 d-flex flex-column justify-content-between">
                        <div>
                            <div class="bg-light border-bottom p-1 fw-bold">
                                <?php echo date("F Y"); ?>
                            </div>
                            <div class="p-2">
                                <div class="fs-1 fw-bold text-danger">
                                    <?php echo date("j"); ?>
                                </div>
                            </div>
                        </div>
                        <div class="border-top p-1 fw-bold">
                            <div class="text-uppercase small fw-bold">
                                <?php echo date("l"); ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-2 mb-3 mb-md-0 d-flex justify-content-center">
                <div class="card bg-white text-dark shadow border rounded-3" style="width: 150px; height: 150px;">
                    <div class="card-body p-2 d-flex flex-column justify-content-center align-items-center">
                        <div class="bg-light border-bottom p-1 fw-bold" style="width: 100%;">
                            Visits
                        </div>
                        <div class="p-2">
                            <div class="fs-1 fw-bold text-danger">
                                <?php echo number_format($visits); ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>

<!-- Subscription Confirmation Modal -->
<!-- <div class="modal fade" id="confirmModal" tabindex="-1" aria-labelledby="confirmModalLabel" aria-hidden="true">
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
</div> -->