<?php
/**
 * UNIFIED BOOKING REQUEST - NexGen Auto
 * 
 * Supports both Guest and Registered Users.
 * - Registered Users: Access to AI Mechanic Prediction & Auto-Assignment.
 * - Guests: Standard manual booking with "Unlock AI" promotion.
 */

session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

include('includes/dbconnection.php');
include('includes/ai-prediction.php');

$isLoggedIn = !empty($_SESSION['userid']);
$userid = $isLoggedIn ? $_SESSION['userid'] : 0;
$userresult = null;

if($isLoggedIn) {
    $sql = "SELECT * FROM tbluser WHERE ID=:userid";
    $query = $dbh->prepare($sql);
    $query->bindParam(':userid', $userid, PDO::PARAM_INT);
    $query->execute();
    $userresult = $query->fetch(PDO::FETCH_OBJ);
}

$success = "";
$error = "";

if(isset($_POST['submit'])) {
    $name = $isLoggedIn ? ($userresult->FirstName . " " . $userresult->LastName) : trim($_POST['name']);
    $email = $isLoggedIn ? $userresult->Email : trim($_POST['email']);
    $phone = $isLoggedIn ? $userresult->PhoneNumber : trim($_POST['phone']);
    
    $pickuploc = trim($_POST['pickuploc']);
    $destination = trim($_POST['destination']);
    $pickupdate = $_POST['pickupdate'];
    $pickuptime = $_POST['pickuptime'];
    $vehicleType = isset($_POST['vehicletype']) ? trim($_POST['vehicletype']) : '';
    $problemDescription = isset($_POST['problemdescription']) ? trim($_POST['problemdescription']) : '';
    $userLat = isset($_POST['userlat']) ? $_POST['userlat'] : null;
    $userLng = isset($_POST['userlng']) ? $_POST['userlng'] : null;
    $bookingnumber = mt_rand(100000000, 999999999);

    if(empty($name) || empty($email) || empty($phone) || empty($pickuploc) || empty($vehicleType) || empty($problemDescription)) {
        $error = "All mandatory fields are required";
    } else {
        $recommendedMechanicName = 'Pending';
        $confidence = 0;
        $problemCategory = 'General';
        $analysisLog = 'Guest Booking: AI analysis disabled.';
        $status = null;
        $assignTo = "";
        $remark = "";

        // AI Logic only for Registered Users
        if($isLoggedIn) {
            $aiResult = predictBestMechanic($vehicleType, $problemDescription, $pickuploc, $dbh);
            $recommendedMechanicName = ($aiResult['mechanic']) ? $aiResult['mechanic']->DriverID : 'Pending';
            $confidence = (int)$aiResult['confidence'];
            $problemCategory = $aiResult['problemCategory'];
            $analysisLog = $aiResult['log'] ?? 'No analysis log available.';

            if($recommendedMechanicName !== 'Pending' && $confidence >= 50) {
                $status = "Approved";
                $assignTo = $recommendedMechanicName;
                $remark = "Auto-assigned by AI Assistant based on specialization.";
            }
        }

        // Insert booking
        $sql = "INSERT INTO tblbook(BookingNumber, Name, Email, PhoneNumber, VehicleType, ProblemDescription, ProblemCategory, RecommendedMechanic, PredictionConfidence, PickupLoc, Destination, PickupDate, PickupTime, UserID, Status, AssignTo, Remark, UserLat, UserLng) 
                VALUES(:bookingnumber, :name, :email, :phone, :vehicletype, :problem, :problemcategory, :recommendedmechanic, :confidence, :pickuploc, :destination, :pickupdate, :pickuptime, :userid, :status, :assignto, :remark, :ulat, :ulng)";
        
        $query = $dbh->prepare($sql);
        $query->bindValue(':bookingnumber', $bookingnumber, PDO::PARAM_STR);
        $query->bindValue(':name', $name, PDO::PARAM_STR);
        $query->bindValue(':email', $email, PDO::PARAM_STR);
        $query->bindValue(':phone', $phone, PDO::PARAM_STR);
        $query->bindValue(':vehicletype', $vehicleType, PDO::PARAM_STR);
        $query->bindValue(':problem', $problemDescription, PDO::PARAM_STR);
        $query->bindValue(':problemcategory', $problemCategory, PDO::PARAM_STR);
        $query->bindValue(':recommendedmechanic', $recommendedMechanicName, PDO::PARAM_STR);
        $query->bindValue(':confidence', $confidence, PDO::PARAM_INT);
        $query->bindValue(':pickuploc', $pickuploc, PDO::PARAM_STR);
        $query->bindValue(':destination', $destination, PDO::PARAM_STR);
        $query->bindValue(':pickupdate', $pickupdate, PDO::PARAM_STR);
        $query->bindValue(':pickuptime', $pickuptime, PDO::PARAM_STR);
        $query->bindValue(':userid', $userid, PDO::PARAM_INT);
        $query->bindValue(':status', $status, PDO::PARAM_STR);
        $query->bindValue(':assignto', $assignTo, PDO::PARAM_STR);
        $query->bindValue(':remark', $remark, PDO::PARAM_STR);
        $query->bindValue(':ulat', $userLat, PDO::PARAM_STR);
        $query->bindValue(':ulng', $userLng, PDO::PARAM_STR);
        
        if($query->execute()) {
            $lastid = $dbh->lastInsertId();

            // 1. Insert Initial Tracking Record (Crucial for Admin visibility)
            $trackStatus = $status ?? "Pending"; 
            $trackRemark = !empty($remark) ? $remark : "Service request received. Waiting for admin review.";
            
            $sqlTrack = "INSERT INTO tbltracking(BookingNumber, Remark, Status) VALUES(:bno, :rem, :stat)";
            $queryTrack = $dbh->prepare($sqlTrack);
            $queryTrack->bindParam(':bno', $bookingnumber, PDO::PARAM_STR);
            $queryTrack->bindParam(':rem', $trackRemark, PDO::PARAM_STR);
            $queryTrack->bindParam(':stat', $trackStatus, PDO::PARAM_STR);
            $queryTrack->execute();

            if($isLoggedIn && $lastid > 0) {
                // 2. Log AI Analysis for users
                $sqlAI = "INSERT INTO tblai_analysis(BookingNumber, ProblemCategory, SuggestedDriverID, ConfidenceScore, AnalysisLog) 
                          VALUES(:bno, :pcat, :driver, :score, :log)";
                $queryAI = $dbh->prepare($sqlAI);
                $queryAI->bindParam(':bno', $bookingnumber, PDO::PARAM_STR);
                $queryAI->bindParam(':pcat', $problemCategory, PDO::PARAM_STR);
                $queryAI->bindParam(':driver', $recommendedMechanicName, PDO::PARAM_STR);
                $queryAI->bindParam(':score', $confidence, PDO::PARAM_INT);
                $queryAI->bindParam(':log', $analysisLog, PDO::PARAM_STR);
                $queryAI->execute();
            }
            
            $successBookingNumber = $bookingnumber;
            // Removed alert and immediate redirect for better UX
            // echo "<script>alert('Booking Successful! Your Booking Number is: $bookingnumber'); window.location='track-request.php';</script>";
            // exit;
        } else {
            $error = "Something went wrong. Please try again";
        }
    }
}
?>
<!DOCTYPE html>
<html class="no-js" lang="zxx">
<head>
    <title>NexGen Auto || Service Request</title>
    <link rel="stylesheet" href="css1/bootstrap.min.css">
    <link rel="stylesheet" href="css1/font-awesome.min.css">
    <link rel="stylesheet" href="css1/main.css">
    <link rel="stylesheet" href="style.css">
    
    <!-- Leaflet CSS for Map -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    
    <style>
        .booking-form-container {
            max-width: 800px;
            margin: 50px auto;
            padding: 40px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        #map { height: 350px; width: 100%; margin: 15px 0; border-radius: 8px; border: 1px solid #ddd; }
        
        .selection-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(130px, 1fr)); gap: 15px; margin-bottom: 25px; }
        .selection-card {
            border: 2px solid #eee; border-radius: 12px; padding: 20px 10px; text-align: center; cursor: pointer;
            transition: all 0.3s ease; background: #fdfdfd; display: flex; flex-direction: column; align-items: center;
        }
        .selection-card i { font-size: 32px; margin-bottom: 10px; color: #666; }
        .selection-card span { font-size: 14px; font-weight: 600; color: #444; }
        .selection-card:hover { border-color: #667eea; background: #f8faff; transform: translateY(-3px); }
        .selection-card.active { border-color: #667eea; background: #eef2ff; box-shadow: 0 0 0 2px rgba(102,126,234,0.2); }
        .selection-card.active i { color: #667eea; }
        
        .ai-banner {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white; padding: 20px; border-radius: 10px; margin-bottom: 30px; display: flex; align-items: center;
        }
        .ai-banner i { font-size: 40px; margin-right: 20px; }
        .ai-banner h4 { margin: 0; font-weight: 700; color: white; }
        .ai-banner p { margin: 5px 0 0; font-size: 14px; opacity: 0.9; }
        
        .guest-ai-hint {
            background: #f0f4ff; border: 1px dashed #667eea; padding: 15px; border-radius: 8px; margin-bottom: 25px;
            display: flex; align-items: center; color: #333;
        }
    </style>
</head>
<body>
    <?php include('includes/header.php');?>

    <div class="page-title-area overlay">
        <div class="container">
            <div class="row">
                <div class="col-md-12 text-center">
                    <div class="page-title">
                        <h2>Service Request</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="booking-form-container">
            
            <?php if(isset($successBookingNumber)): ?>
                <div class="text-center p-4 mb-4" style="background: #f0fff4; border: 1px solid #c6f6d5; border-radius: 12px; animation: fadeInUp 0.5s ease-out;">
                    <div style="background: #22c55e; color: white; width: 60px; height: 60px; line-height: 60px; border-radius: 50%; font-size: 24px; margin: 0 auto 20px;">
                        <i class="fa fa-check"></i>
                    </div>
                    <h2 style="color: #166534; font-weight: 800; margin-bottom: 5px;">Booking Successful!</h2>
                    <p style="color: #15803d; font-size: 16px; margin-bottom: 25px;">Your request has been received and is waiting for admin review.</p>
                    
                    <div style="background: white; border: 2px dashed #22c55e; padding: 20px; border-radius: 10px; margin-bottom: 25px;">
                        <p class="text-muted" style="font-size: 13px; margin-bottom: 5px; text-transform: uppercase; letter-spacing: 1px;">Your Booking Number</p>
                        <h1 style="color: #1e1b4b; font-size: 42px; font-weight: 900; letter-spacing: 4px; margin: 0;"><?php echo $successBookingNumber; ?></h1>
                    </div>
                    
                    <div class="alert alert-info" style="font-size: 14px; text-align: left; background: #eef2ff; border: none; color: #4338ca;">
                        <i class="fa fa-info-circle"></i> <strong>Important:</strong> Please save this number. You will need it along with your phone number to track your service status.
                    </div>
                    
                    <div class="mt-4">
                        <a href="track-request.php" class="btn btn-primary" style="background: #667eea; border: none; padding: 12px 30px; border-radius: 50px; font-weight: 700;">
                            <i class="fa fa-map-marker"></i> Go to Track Request
                        </a>
                        <p class="mt-3"><a href="index.php" class="text-muted">Return to Home</a></p>
                    </div>
                </div>
            <?php else: ?>
            
            <?php if($isLoggedIn): ?>
                <div class="ai-banner">
                    <i class="fa fa-magic"></i>
                    <div>
                        <h4>AI Smart Dispatch Active</h4>
                        <p>Welcome, <?php echo htmlentities($userresult->FirstName); ?>! Our AI engine will automatically pair you with the best specialist.</p>
                    </div>
                </div>
            <?php else: ?>
                <div class="guest-ai-hint">
                    <i class="fa fa-info-circle" style="font-size: 24px; color: #667eea; margin-right: 15px;"></i>
                    <div>
                        <strong>Unlock AI Smart Analysis?</strong>
                        <span><a href="user-login.php" style="color: #667eea; font-weight: bold;">Login</a> or <a href="user-register.php" style="color: #667eea; font-weight: bold;">Register</a> to get instant robotic mechanic matching!</span>
                    </div>
                </div>
            <?php endif; ?>

            <?php if($error): ?>
                <div class="alert alert-danger"><?php echo htmlentities($error); ?></div>
            <?php endif; ?>

            <form method="post">
                <input type="hidden" name="userlat" id="userlat">
                <input type="hidden" name="userlng" id="userlng">
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Full Name</label>
                            <input type="text" name="name" class="form-control" value="<?php echo $isLoggedIn ? htmlentities($userresult->FirstName . " " . $userresult->LastName) : ''; ?>" <?php echo $isLoggedIn ? 'readonly' : 'required'; ?>>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control" value="<?php echo $isLoggedIn ? htmlentities($userresult->Email) : ''; ?>" <?php echo $isLoggedIn ? 'readonly' : 'required'; ?>>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Phone Number</label>
                            <input type="text" name="phone" class="form-control" value="<?php echo $isLoggedIn ? htmlentities($userresult->PhoneNumber) : ''; ?>" <?php echo $isLoggedIn ? 'readonly' : 'required'; ?>>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label style="font-weight:700;">Vehicle Category</label>
                    <input type="hidden" id="vehicletype" name="vehicletype" required>
                    <div class="selection-grid">
                        <div class="selection-card" data-value="Bike"><i class="fa fa-motorcycle"></i><span>Bike</span></div>
                        <div class="selection-card" data-value="Car"><i class="fa fa-car"></i><span>Car</span></div>
                        <div class="selection-card" data-value="SUV"><i class="fa fa-shuttle-van"></i><span>SUV</span></div>
                        <div class="selection-card" data-value="Truck"><i class="fa fa-truck"></i><span>Truck</span></div>
                        <div class="selection-card" data-value="Other"><i class="fa fa-wrench"></i><span>Other</span></div>
                    </div>
                </div>

                <div class="form-group">
                    <label style="font-weight:700;">Problem Type</label>
                    <input type="hidden" id="problem_cat" name="problem_cat" required>
                    <div class="selection-grid">
                        <div class="selection-card" data-value="Engine Issue"><i class="fa fa-cogs"></i><span>Engine</span></div>
                        <div class="selection-card" data-value="Flat Tire"><i class="fa fa-life-ring"></i><span>Tire</span></div>
                        <div class="selection-card" data-value="Battery Issue"><i class="fa fa-bolt"></i><span>Battery</span></div>
                        <div class="selection-card" data-value="Brakes"><i class="fa fa-stop-circle"></i><span>Brakes</span></div>
                        <div class="selection-card" data-value="Fuel/Leak"><i class="fa fa-tint"></i><span>Fuel/Leak</span></div>
                    </div>
                    <textarea class="form-control mt-3" id="problem_details" rows="2" placeholder="Briefly describe the issue..."></textarea>
                    <input type="hidden" id="problemdescription" name="problemdescription">
                </div>

                <div class="form-group">
                    <label>Pickup Location</label>
                    <input type="text" class="form-control" id="pickuploc" name="pickuploc" placeholder="Locating..." required>
                    <div id="map"></div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group"><label>Destination (Optional)</label><input type="text" name="destination" class="form-control" placeholder="Where to tow?"></div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group"><label>Date</label><input type="date" name="pickupdate" class="form-control" required></div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group"><label>Time</label><input type="time" name="pickuptime" class="form-control" required></div>
                    </div>
                </div>

                <button type="submit" name="submit" class="btn btn-primary btn-block btn-lg" style="background:#667eea; border:none; margin-top:20px;">Submit Request</button>
            </form>
            <?php endif; ?>
        </div>
    </div>

    <?php include('includes/footer.php');?>

    <script src="js/vendor/jquery-1.12.0.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        var map = L.map('map').setView([20.5937, 78.9629], 5);
        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);
        var marker;

        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(function(p) {
                var pos = [p.coords.latitude, p.coords.longitude];
                document.getElementById('userlat').value = p.coords.latitude;
                document.getElementById('userlng').value = p.coords.longitude;
                map.setView(pos, 15);
                marker = L.marker(pos).addTo(map);
                fetch(`https://api.bigdatacloud.net/data/reverse-geocode-client?latitude=${pos[0]}&longitude=${pos[1]}&localityLanguage=en`)
                    .then(r => r.json()).then(d => { document.getElementById('pickuploc').value = (d.locality || d.city || "") + ", " + (d.principalSubdivision || ""); });
            });
        }

        map.on('click', function(e) {
            if(marker) marker.setLatLng(e.latlng); else marker = L.marker(e.latlng).addTo(map);
            document.getElementById('userlat').value = e.latlng.lat;
            document.getElementById('userlng').value = e.latlng.lng;
            fetch(`https://api.bigdatacloud.net/data/reverse-geocode-client?latitude=${e.latlng.lat}&longitude=${e.latlng.lng}&localityLanguage=en`)
                .then(r => r.json()).then(d => { document.getElementById('pickuploc').value = (d.locality || d.city || "") + ", " + (d.principalSubdivision || ""); });
        });

        document.querySelectorAll('.selection-card').forEach(card => {
            card.addEventListener('click', function() {
                this.parentElement.querySelectorAll('.selection-card').forEach(c => c.classList.remove('active'));
                this.classList.add('active');
                if(this.parentElement.previousElementSibling.id === 'vehicletype') 
                    document.getElementById('vehicletype').value = this.dataset.value;
                else 
                    document.getElementById('problem_cat').value = this.dataset.value;
                updateDesc();
            });
        });

        function updateDesc() {
            document.getElementById('problemdescription').value = document.getElementById('problem_cat').value + ": " + (document.getElementById('problem_details').value || "");
        }
        document.getElementById('problem_details').addEventListener('input', updateDesc);
    </script>
</body>
</html>
