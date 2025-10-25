<?php
require_once "../../../assets/includes/database.php";

if (isset($_GET['publish_date']) && !empty($_GET['publish_date'])) {
    $publishDate = $_GET['publish_date'];

    $sql = "SELECT newspaper_id, publish_date, created_date FROM newspaper WHERE publish_date = :publish_date ORDER BY publish_date DESC";
    $stmt = $con->prepare($sql);
    $stmt->bindParam(':publish_date', $publishDate);
    $stmt->execute();
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $strtable = "";
    if (count($results) > 0) {
        foreach ($results as $row) {
            $timestamp_publish = strtotime($row['publish_date']);
            $formattedPublishDate = date("F j, Y", $timestamp_publish);
            $strtable .= "<tr><td>" . htmlspecialchars($formattedPublishDate) . "</td>";
            $timestamp_created = strtotime($row['created_date']);
            $formattedCreatedDate = date("F j, Y", $timestamp_created);
            $strtable .= "<td>" . htmlspecialchars($formattedCreatedDate) . "</td>";
            $strtable .= "<td><div class='d-flex'><a href='news.php?editnews=1&editnewsid=" . md5($row['newspaper_id']) . "' class='btn btn-sm btn-primary mr-1' style='margin-right: 10px;' >Edit</a><a href='../newspaper_process.php?delete_newspaper=1&actualid=" . $row['newspaper_id'] . "' class='btn btn-sm btn-danger' onclick=\"return confirm('Are you sure you want to delete this newspaper?');\">Delete</a></div></td></tr>";
        }
    } else {
        $strtable .= '<tr><td colspan="3">No newspapers found for this date.</td></tr>';
    }

    echo $strtable;
} else {
    echo '<tr><td colspan="3">Please select a date.</td></tr>';
}
