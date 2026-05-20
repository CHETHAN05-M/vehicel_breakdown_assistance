<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');

$bookingnumber = $_GET['bookingnumber'];

if (!empty($bookingnumber)) {
    // Get the assigned mechanic's location and user's location for this booking
    $sql = "SELECT tbldriver.CurrentLat, tbldriver.CurrentLng, tbldriver.LastLocationUpdate, tbldriver.Name as DriverName, 
                   tblbook.UserLat, tblbook.UserLng, tblbook.Status 
            FROM tblbook 
            JOIN tbldriver ON tblbook.AssignTo = tbldriver.DriverID 
            WHERE tblbook.BookingNumber = :bn";
    $query = $dbh->prepare($sql);
    $query->bindParam(':bn', $bookingnumber, PDO::PARAM_STR);
    $query->execute();
    $result = $query->fetch(PDO::FETCH_OBJ);

    if ($result) {
        $distance = null;
        if($result->CurrentLat && $result->CurrentLng && $result->UserLat && $result->UserLng) {
            $lat1 = $result->UserLat;
            $lon1 = $result->UserLng;
            $lat2 = $result->CurrentLat;
            $lon2 = $result->CurrentLng;
            
            $earthRadius = 6371; // km
            $dLat = deg2rad($lat2 - $lat1);
            $dLon = deg2rad($lon2 - $lon1);
            $a = sin($dLat/2) * sin($dLat/2) + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLon/2) * sin($dLon/2);
            $c = 2 * atan2(sqrt($a), sqrt(1-$a));
            $distance = $earthRadius * $c; // in km
        }

        echo json_encode([
            'status' => 'success',
            'booking_status' => $result->Status,
            'lat' => $result->CurrentLat,
            'lng' => $result->CurrentLng,
            'last_update' => $result->LastLocationUpdate,
            'driver_name' => $result->DriverName,
            'distance' => $distance
        ]);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Mechanic not found or not assigned']);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid booking number']);
}
?>
