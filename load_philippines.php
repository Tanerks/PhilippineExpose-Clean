    <?php
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
    include 'assets/includes/database.php'; // Ensure this path is correct for your database connection

    if (isset($_GET['type'])) {
        $type = $_GET['type'];

        try {
            switch ($type) {
                case 'region':
                    $stmt = $con->prepare("SELECT Id AS region_id, regDesc AS region_name FROM refregion ORDER BY regDesc");
                    $stmt->execute();
                    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
                    echo json_encode($results);
                    break;

                case 'province':
                    if (isset($_GET['region_id'])) {
                        $regionId = $_GET['region_id'];
                        $stmt = $con->prepare("SELECT Id AS province_id, provDesc AS province_name FROM refprovince WHERE regCode = :region_id ORDER BY provDesc");
                        $stmt->bindParam(':region_id', $regionId);
                        $stmt->execute();
                        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
                        echo json_encode($results);
                    }
                    break;

                case 'city':
                    if (isset($_GET['province_id'])) {
                        $provinceId = $_GET['province_id'];
                        $stmt = $con->prepare("SELECT Id AS city_id, citymunDesc AS city_name FROM refcitymun WHERE provCode = :province_id ORDER BY citymunDesc");
                        $stmt->bindParam(':province_id', $provinceId);
                        $stmt->execute();
                        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
                        echo json_encode($results);
                    }
                    break;

                case 'barangay':
                    if (isset($_GET['city_id'])) {
                        $cityId = $_GET['city_id'];
                        $stmt = $con->prepare("SELECT Id AS barangay_id, brgyDesc AS barangay_name FROM refbrgy WHERE citymunCode = :city_id ORDER BY brgyDesc");
                        $stmt->bindParam(':city_id', $cityId);
                        $stmt->execute();
                        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
                        echo json_encode($results);
                    }
                    break;

                default:
                    // Handle invalid type parameter
                    http_response_code(400); // Bad Request
                    echo json_encode(['error' => 'Invalid type parameter']);
                    break;
            }
        } catch (PDOException $e) {
            http_response_code(500); // Internal Server Error
            echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
        }
    } else {
        // If type parameter is not set
        http_response_code(400); // Bad Request
        echo json_encode(['error' => 'Type parameter is missing']);
    }
