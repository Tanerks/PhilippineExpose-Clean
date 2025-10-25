<?php
require_once "../../../assets/includes/database.php";
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);


if (isset($_GET['publish_date'])) {
    $publish_date = $_GET['publish_date'];

    $sql_check = "SELECT COUNT(*) FROM newspaper WHERE publish_date = :publish_date";
    $stmt_check = $con->prepare($sql_check);
    $stmt_check->bindParam(':publish_date', $publish_date);
    $stmt_check->execute();
    $count = $stmt_check->fetchColumn();

    if ($count > 0) {
        echo 'unavailable';
    } else {
        echo 'available';
    }
}
