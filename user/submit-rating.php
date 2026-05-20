<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');

// Initializing session-based UserID or setting to NULL for guests
$userid = !empty($_SESSION['userid']) ? $_SESSION['userid'] : NULL;

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_rating'])) {
    $bookingNumber = $_POST['bookingNumber'];
    $driverId = $_POST['driverId'];
    $rating = $_POST['rating'];
    $review = $_POST['review'];
    $isGuest = isset($_POST['isGuest']) && $_POST['isGuest'] == '1';

    // Check if already rated (using UserID for logged in, or just BookingNumber for guests)
    if ($userid) {
        $sql = "SELECT ID FROM tblrating WHERE BookingNumber=:bn AND UserID=:uid";
        $query = $dbh->prepare($sql);
        $query->bindParam(':bn', $bookingNumber, PDO::PARAM_INT);
        $query->bindParam(':uid', $userid, PDO::PARAM_INT);
    } else {
        $sql = "SELECT ID FROM tblrating WHERE BookingNumber=:bn AND UserID IS NULL";
        $query = $dbh->prepare($sql);
        $query->bindParam(':bn', $bookingNumber, PDO::PARAM_INT);
    }
    
    $query->execute();
    
    if ($query->rowCount() > 0) {
        $redirectUrl = $isGuest ? '../track-request.php' : 'booking-detail.php?id=' . $_POST['bookingId'];
        echo "<script>alert('You have already rated this service.'); window.location.href='" . $redirectUrl . "';</script>";
        exit;
    }

    // Insert rating
    $sql = "INSERT INTO tblrating (BookingNumber, UserID, DriverID, Rating, Review) VALUES (:bn, :uid, :did, :r, :rev)";
    $query = $dbh->prepare($sql);
    $query->bindParam(':bn', $bookingNumber, PDO::PARAM_INT);
    $query->bindParam(':uid', $userid, $userid ? PDO::PARAM_INT : PDO::PARAM_NULL);
    $query->bindParam(':did', $driverId, PDO::PARAM_STR);
    $query->bindParam(':r', $rating, PDO::PARAM_INT);
    $query->bindParam(':rev', $review, PDO::PARAM_STR);
    
    $redirectUrl = $isGuest ? '../track-request.php' : 'booking-detail.php?id=' . $_POST['bookingId'];

    if ($query->execute()) {
        echo "<script>alert('Thank you for your feedback!'); window.location.href='" . $redirectUrl . "';</script>";
    } else {
        echo "<script>alert('Something went wrong. Please try again.'); window.location.href='" . $redirectUrl . "';</script>";
    }
}
?>
