<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');

if (strlen($_SESSION['vamsdid']) == 0) {
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
} else {
    $driverid = $_SESSION['vamsdid'];
    $lat = $_POST['lat'];
    $lng = $_POST['lng'];

    if (!empty($lat) && !empty($lng)) {
        $sql = "UPDATE tbldriver SET CurrentLat=:lat, CurrentLng=:lng, LastLocationUpdate=CURRENT_TIMESTAMP WHERE DriverID=:did";
        $query = $dbh->prepare($sql);
        $query->bindParam(':lat', $lat, PDO::PARAM_STR);
        $query->bindParam(':lng', $lng, PDO::PARAM_STR);
        $query->bindParam(':did', $driverid, PDO::PARAM_STR);
        
        if ($query->execute()) {
            echo json_encode(['status' => 'success']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Update failed']);
        }
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Invalid coordinates']);
    }
}
?>
