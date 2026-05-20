<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
include('includes/dbconnection.php');
include('../includes/ai-prediction.php');

if(empty($_SESSION['userid'])) {
    header('location:../user-login.php');
    exit;
}

$bookingId = $_GET['id'];
if(!$bookingId) {
    header('location:dashboard.php');
    exit;
}

// 1. Fetch current booking details
$sql = "SELECT * FROM tblbook WHERE ID=:id";
$query = $dbh->prepare($sql);
$query->bindParam(':id', $bookingId, PDO::PARAM_INT);
$query->execute();
$row = $query->fetch(PDO::FETCH_OBJ);

if(!$row) {
    header('location:dashboard.php');
    exit;
}

// 2. Re-run AI Prediction
$aiResult = predictBestMechanic($row->VehicleType, $row->ProblemDescription, $row->PickupLoc, $dbh);

$recommendedMechanicName = ($aiResult['mechanic']) ? $aiResult['mechanic']->DriverID : 'Pending';
$confidence = $aiResult['confidence'];
$problemCategory = $aiResult['problemCategory'];
$analysisLog = $aiResult['log'] ?? 'Re-analysis performed.';

// 3. Update Database
$status = $row->Status;
$assignTo = $row->AssignTo;
$remark = $row->Remark;

// Auto-assign if match found and confidence is sufficient
if($recommendedMechanicName !== 'Pending' && $confidence >= 50) {
    $status = "Approved"; 
    $assignTo = $recommendedMechanicName;
    $remark = "Auto-assigned by AI Re-Analysis.";
}

$sqlUpd = "UPDATE tblbook SET 
           RecommendedMechanic=:rm, 
           PredictionConfidence=:pc, 
           ProblemCategory=:pcat,
           Status=:stat,
           AssignTo=:asgn,
           Remark=:rem
           WHERE ID=:id";
$queryUpd = $dbh->prepare($sqlUpd);
$queryUpd->bindParam(':rm', $recommendedMechanicName, PDO::PARAM_STR);
$queryUpd->bindParam(':pc', $confidence, PDO::PARAM_INT);
$queryUpd->bindParam(':pcat', $problemCategory, PDO::PARAM_STR);
$queryUpd->bindParam(':stat', $status, PDO::PARAM_STR);
$queryUpd->bindParam(':asgn', $assignTo, PDO::PARAM_STR);
$queryUpd->bindParam(':rem', $remark, PDO::PARAM_STR);
$queryUpd->bindParam(':id', $bookingId, PDO::PARAM_INT);
$queryUpd->execute();

// 4. Log to AI Analysis Audit Table
$sqlAI = "INSERT INTO tblai_analysis(BookingNumber, ProblemCategory, SuggestedDriverID, ConfidenceScore, AnalysisLog) 
          VALUES(:bno, :pcat, :driver, :score, :log)";
$queryAI = $dbh->prepare($sqlAI);
$queryAI->bindValue(':bno', $row->BookingNumber, PDO::PARAM_STR);
$queryAI->bindValue(':pcat', $problemCategory, PDO::PARAM_STR);
$queryAI->bindValue(':driver', $recommendedMechanicName, PDO::PARAM_STR);
$queryAI->bindValue(':score', $confidence, PDO::PARAM_INT);
$queryAI->bindValue(':log', "RE-RUN: " . $analysisLog, PDO::PARAM_STR);
$queryAI->execute();

// 5. Update Tracking if status changed
if($status == 'Approved' && $row->Status != 'Approved') {
    $sqlTrack = "INSERT INTO tbltracking(BookingNumber, Remark, Status) VALUES(:bno, :rem, :stat)";
    $queryTrack = $dbh->prepare($sqlTrack);
    $queryTrack->bindValue(':bno', $row->BookingNumber, PDO::PARAM_STR);
    $queryTrack->bindValue(':rem', "AI Re-analysis found a suitable match. Request approved.", PDO::PARAM_STR);
    $queryTrack->bindValue(':stat', "Approved", PDO::PARAM_STR);
    $queryTrack->execute();
}

$redirectFlag = ($recommendedMechanicName !== 'Pending') ? 'success' : 'no_match';
header("Location: booking-detail.php?id=$bookingId&rerun=$redirectFlag");
exit;
?>
