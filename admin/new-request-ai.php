<?php
/**
 * ADMIN DASHBOARD - AI MECHANIC PREDICTION VIEW
 * 
 * Shows new booking requests with AI-powered mechanic recommendations
 * Admin can view problem category, recommended mechanic, and confidence score
 * 
 * @package VBAMS - Vehicle Breakdown Assistance Management System
 * @feature AI-Powered Mechanic Prediction & Assignment
 */

session_start();
error_reporting(0);
include('includes/dbconnection.php');
include('../includes/ai-prediction.php');

// Check admin session
if(strlen($_SESSION['vamsaid']) == 0) {
    header('location:logout.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>VBAMS: New Requests with AI Predictions</title>
    <link rel="stylesheet" href="../assets/vendor/themify-icons/themify-icons.css">
    <link rel="stylesheet" href="../assets/vendor/fontawesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="../assets/css/main.css" type="text/css">
    <style>
        .ai-prediction-badge {
            display: inline-block;
            background: #4CAF50;
            color: white;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            margin: 5px 0;
            font-weight: bold;
        }
        .ai-prediction-badge.low {
            background: #FF9800;
        }
        .ai-prediction-badge.medium {
            background: #2196F3;
        }
        .ai-prediction-badge.high {
            background: #4CAF50;
        }
        .problem-category {
            display: inline-block;
            background: #E3F2FD;
            color: #1976D2;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 11px;
            margin: 2px;
            font-weight: 500;
        }
        .request-card {
            background: white;
            padding: 15px;
            margin-bottom: 15px;
            border-left: 4px solid #4CAF50;
            border-radius: 4px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .vehicle-info {
            color: #666;
            font-size: 14px;
            margin: 8px 0;
        }
        .recommended-mechanic {
            background: #F1F8E9;
            padding: 10px;
            border-radius: 4px;
            margin: 10px 0;
            border-left: 3px solid #7CB342;
        }
        .no-prediction {
            background: #FFF9C4;
            padding: 10px;
            border-radius: 4px;
            margin: 10px 0;
            border-left: 3px solid #FBC02D;
        }
    </style>
</head>
<body class="theme-indigo">

<?php include_once('includes/header.php'); ?>

<div class="main_content" id="main-content">
    <?php include_once('includes/sidebar.php'); ?>

    <div class="page">
        <nav class="navbar navbar-expand-lg navbar-light bg-light">
            <a class="navbar-brand" href="dashboard.php">Dashboard</a>
            <span class="navbar-text">→ New Requests with AI Predictions</span>
        </nav>
        
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-12">
                    <h3 style="margin: 20px 0;">📊 New Booking Requests (AI-Enhanced)</h3>
                    
                    <?php
                    // Fetch new requests with AI prediction data
                    $sql = "SELECT * FROM tblbook 
                           WHERE Status IS NULL 
                           ORDER BY DateofRequest DESC";
                    $query = $dbh->prepare($sql);
                    $query->execute();
                    $results = $query->fetchAll(PDO::FETCH_OBJ);
                    $total = $query->rowCount();
                    
                    if($total == 0) {
                        echo '<div class="alert alert-info">✅ No new requests at the moment</div>';
                    } else {
                        echo '<div class="alert alert-info">📋 ' . $total . ' new request(s) waiting for approval</div>';
                        
                        foreach($results as $result) {
                            // Determine confidence color
                            $confidenceScore = intval($result->PredictionConfidence);
                            $confidenceClass = 'low';
                            if($confidenceScore >= 70) $confidenceClass = 'high';
                            elseif($confidenceScore >= 50) $confidenceClass = 'medium';
                            
                            echo '<div class="request-card">';
                            
                            // Header with booking number and date
                            echo '<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">';
                            echo '<h5 style="margin: 0;">Booking #' . htmlentities($result->BookingNumber) . '</h5>';
                            echo '<small style="color: #999;">' . date('M d, Y H:i', strtotime($result->DateofRequest)) . '</small>';
                            echo '</div>';
                            
                            // Customer info
                            echo '<div class="vehicle-info">';
                            echo '<strong>👤 Customer:</strong> ' . htmlentities($result->Name) . ' | ' . htmlentities($result->Email);
                            echo '<br><strong>📱 Phone:</strong> ' . htmlentities($result->PhoneNumber);
                            echo '</div>';
                            
                            // Location info
                            echo '<div class="vehicle-info">';
                            echo '<strong>📍 Pickup:</strong> ' . htmlentities($result->PickupLoc) . '<br>';
                            echo '<strong>🎯 Destination:</strong> ' . htmlentities($result->Destination) . '<br>';
                            echo '<strong>📅 Date/Time:</strong> ' . htmlentities($result->PickupDate) . ' @ ' . htmlentities($result->PickupTime);
                            echo '</div>';
                            
                            // AI PREDICTION SECTION
                            if(!empty($result->VehicleType) && !empty($result->ProblemDescription)) {
                                echo '<div style="border-top: 1px solid #eee; padding-top: 10px; margin-top: 10px;">';
                                
                                // Vehicle type
                                echo '<div class="vehicle-info">';
                                echo '<strong>🚗 Vehicle Type:</strong> ' . htmlentities($result->VehicleType) . '<br>';
                                echo '<strong>🔧 Problem:</strong> ' . htmlentities($result->ProblemDescription);
                                echo '</div>';
                                
                                // Problem category badge
                                if(!empty($result->ProblemCategory)) {
                                    echo '<div style="margin: 8px 0;">';
                                    echo '<span class="problem-category">🎯 ' . htmlentities($result->ProblemCategory) . '</span>';
                                    echo '</div>';
                                }
                                
                                // Recommended mechanic
                                if(!empty($result->RecommendedMechanic) && $result->RecommendedMechanic !== 'Pending') {
                                    echo '<div class="recommended-mechanic">';
                                    echo '<strong>✅ AI PREDICTION:</strong><br>';
                                    echo '🤖 <strong>Recommended Mechanic:</strong> ' . htmlentities($result->RecommendedMechanic) . '<br>';
                                    echo '<span class="ai-prediction-badge ' . $confidenceClass . '">Confidence: ' . htmlentities($result->PredictionConfidence) . '</span>';
                                    echo '</div>';
                                } else {
                                    echo '<div class="no-prediction">';
                                    echo '<strong>⚠️ NO MATCH FOUND:</strong><br>';
                                    echo 'No mechanics available in this area yet. Request will be queued for manual assignment.';
                                    echo '</div>';
                                }
                                
                                echo '</div>';
                            } else {
                                echo '<div class="no-prediction">';
                                echo '❌ Vehicle details not provided. Please contact customer for more information.';
                                echo '</div>';
                            }
                            
                            // Action buttons
                            echo '<div style="margin-top: 15px; padding-top: 10px; border-top: 1px solid #eee;">';
                            echo '<a href="view-booking-detail.php?id=' . htmlentities($result->ID) . '" class="btn btn-sm btn-info">👁️ View Details</a> ';
                            echo '<a href="approved-request.php?appid=' . htmlentities($result->ID) . '" class="btn btn-sm btn-success">✅ Approve</a> ';
                            echo '<a href="cancel-request.php?rid=' . htmlentities($result->ID) . '" class="btn btn-sm btn-danger">❌ Reject</a>';
                            echo '</div>';
                            
                            echo '</div>';
                        }
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include_once('includes/footer.php'); ?>

<script src="../assets/bundles/libscripts.bundle.js"></script>
<script src="../assets/bundles/vendorscripts.bundle.js"></script>
</body>
</html>

<?php } ?>
