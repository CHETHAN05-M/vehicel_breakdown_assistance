<?php
/**
 * USER BOOKING REQUEST - WITH AI MECHANIC PREDICTION
 * 
 * This page allows registered users to create a vehicle breakdown assistance request.
 * The AI engine automatically suggests the best mechanic based on:
 * - Vehicle Type
 * - Problem Description  
 * - Service Location
 * 
 * @package VBAMS - Vehicle Breakdown Assistance Management System
 * @feature AI-Powered Mechanic Prediction
 */

session_start();
// DEBUGGING: Enable errors to find the blank page cause
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
include('includes/dbconnection.php');
include('../includes/ai-prediction.php');

// Check if user is logged in
if(empty($_SESSION['userid'])) {
    header('location:../user-login.php');
    exit;
}

$userid = $_SESSION['userid'];

// Fetch user details
$sql = "SELECT * FROM tbluser WHERE ID=:userid";
$query = $dbh->prepare($sql);
$query->bindParam(':userid', $userid, PDO::PARAM_INT);
$query->execute();
$userresult = $query->fetch(PDO::FETCH_OBJ);

$success = "";
$error = "";
$aiPrediction = null;

if(isset($_POST['submit'])) {
    $pickuploc = trim($_POST['pickuploc']);
    $destination = trim($_POST['destination']);
    $pickupdate = $_POST['pickupdate'];
    $pickuptime = $_POST['pickuptime'];
    $vehicleType = isset($_POST['vehicletype']) ? trim($_POST['vehicletype']) : '';
    $problemDescription = isset($_POST['problemdescription']) ? trim($_POST['problemdescription']) : '';
    $bookingnumber = mt_rand(100000000, 999999999);

    // Validation
    if(empty($pickuploc)) {
        $error = "Pickup location is required";
    } elseif(empty($destination)) {
        $error = "Destination is required";
    } elseif(empty($pickupdate)) {
        $error = "Pickup date is required";
    } elseif(empty($pickuptime)) {
        $error = "Pickup time is required";
    } elseif(empty($vehicleType)) {
        $error = "Vehicle type is required";
    } elseif(empty($problemDescription)) {
        $error = "Problem description is required";
    } else {
        // AI: Predict best mechanic
        // Returns structured array: status, message, mechanic object, confidence, problemCategory, log
        $aiResult = predictBestMechanic($vehicleType, $problemDescription, $pickuploc, $dbh);
        
        $recommendedMechanicName = ($aiResult['mechanic']) ? $aiResult['mechanic']->DriverID : 'Pending';
        $recommendedMechanic = $aiResult['mechanic'];
        $confidence = $aiResult['confidence'];
        $problemCategory = $aiResult['problemCategory'];
        $analysisLog = $aiResult['log'] ?? 'No analysis log available.';
        
        // AUTO-ASSIGN LOGIC: If AI finds a mechanic with good confidence, skip manual approval
        $status = null;
        $assignTo = "";
        $remark = "";
        
        if($recommendedMechanicName !== 'Pending' && $confidence >= 50) {
            $status = "Approved"; // Auto-approve
            $assignTo = $recommendedMechanicName;
            $remark = "Auto-assigned by AI Assistant based on location and specialization.";
        }

        // Insert booking with AI prediction data
        $sql = "INSERT INTO tblbook(BookingNumber, Name, Email, PhoneNumber, VehicleType, ProblemDescription, ProblemCategory, RecommendedMechanic, PredictionConfidence, PickupLoc, Destination, PickupDate, PickupTime, UserID, Status, AssignTo, Remark) 
                VALUES(:bookingnumber, :name, :email, :phone, :vehicletype, :problem, :problemcategory, :recommendedmechanic, :confidence, :pickuploc, :destination, :pickupdate, :pickuptime, :userid, :status, :assignto, :remark)";
        
        $query = $dbh->prepare($sql);
        $query->bindValue(':bookingnumber', $bookingnumber, PDO::PARAM_STR);
        $fullName = $userresult->FirstName . " " . $userresult->LastName;
        $query->bindValue(':name', $fullName, PDO::PARAM_STR);
        $query->bindValue(':email', $userresult->Email, PDO::PARAM_STR);
        $query->bindValue(':phone', $userresult->PhoneNumber, PDO::PARAM_STR);
        $query->bindValue(':vehicletype', $vehicleType, PDO::PARAM_STR);
        $query->bindValue(':problem', $problemDescription, PDO::PARAM_STR);
        $query->bindValue(':problemcategory', $problemCategory, PDO::PARAM_STR);
        $query->bindValue(':recommendedmechanic', $recommendedMechanicName, PDO::PARAM_STR);
        $query->bindValue(':confidence', $confidence, PDO::PARAM_STR);
        $query->bindValue(':pickuploc', $pickuploc, PDO::PARAM_STR);
        $query->bindValue(':destination', $destination, PDO::PARAM_STR);
        $query->bindValue(':pickupdate', $pickupdate, PDO::PARAM_STR);
        $query->bindValue(':pickuptime', $pickuptime, PDO::PARAM_STR);
        $query->bindValue(':userid', $userid, PDO::PARAM_INT);
        $query->bindValue(':status', $status, PDO::PARAM_STR);
        $query->bindValue(':assignto', $assignTo, PDO::PARAM_STR);
        $query->bindValue(':remark', $remark, PDO::PARAM_STR);
        $query->execute();
        
        $lastid = $dbh->lastInsertId();
        
        // Insert DETAILED AI analysis + Auto-Tracking
        if($lastid > 0) {
            // 1. Log AI Analysis
            try {
                $sqlAI = "INSERT INTO tblai_analysis(BookingNumber, ProblemCategory, SuggestedDriverID, ConfidenceScore, AnalysisLog) 
                          VALUES(:bno, :pcat, :driver, :score, :log)";
                $queryAI = $dbh->prepare($sqlAI);
                $queryAI->bindParam(':bno', $bookingnumber, PDO::PARAM_STR);
                $queryAI->bindParam(':pcat', $problemCategory, PDO::PARAM_STR);
                $queryAI->bindParam(':driver', $recommendedMechanicName, PDO::PARAM_STR);
                $queryAI->bindParam(':score', $confidence, PDO::PARAM_INT);
                $queryAI->bindParam(':log', $analysisLog, PDO::PARAM_STR);
                $queryAI->execute();

                // 2. Insert Tracking Table Entry (Crucial for Admin/User visibility)
                $trackStatus = $status ?? "Pending"; 
                $trackRemark = !empty($remark) ? $remark : "Service request received. Waiting for admin review.";
                
                $sqlTrack = "INSERT INTO tbltracking(BookingNumber, Remark, Status) VALUES(:bno, :rem, :stat)";
                $queryTrack = $dbh->prepare($sqlTrack);
                $queryTrack->bindParam(':bno', $bookingnumber, PDO::PARAM_STR);
                $queryTrack->bindParam(':rem', $trackRemark, PDO::PARAM_STR);
                $queryTrack->bindParam(':stat', $trackStatus, PDO::PARAM_STR);
                $queryTrack->execute();
            } catch (Exception $e) {
                // Ideally log this error, but don't stop the user
                error_log("AI Analysis logging failed: " . $e->getMessage());
            }
            
            $success = "Booking created successfully! Booking Number: " . $bookingnumber;
            // Redirect to dashboard with success parameter
            header("Location: dashboard.php?new_booking=" . $bookingnumber);
            exit;
        } else {
            $error = "Something went wrong. Please try again";
        }
    }
}
?>
<!DOCTYPE html>
<html class="no-js" lang="zxx">
<head>
    <title>VBAMS || New Booking Request</title>
    <link rel="stylesheet" href="../css1/bootstrap.min.css">
    <link rel="stylesheet" href="../css1/font-awesome.min.css">
    <link rel="stylesheet" href="../css1/main.css">
    
    <!-- Leaflet CSS for Map -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
    
    <style>
        .booking-form-container {
            max-width: 700px;
            margin: 50px auto;
            padding: 30px;
            background: white;
            border-radius: 5px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
        }
        .form-group {
            margin-bottom: 20px;
        }
        .error-message {
            color: #d32f2f;
            padding: 10px;
            background-color: #ffebee;
            border-radius: 4px;
            margin-bottom: 15px;
        }
        .success-message {
            color: #388e3c;
            padding: 10px;
            background-color: #e8f5e9;
            border-radius: 4px;
            margin-bottom: 15px;
        }
        #map {
            height: 300px;
            width: 100%;
            margin-top: 10px;
            margin-bottom: 20px;
            border-radius: 5px;
            border: 1px solid #ddd;
        }
        
        /* New Multi-Selection Card Styles */
        .selection-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(130px, 1fr));
            gap: 15px;
            margin-bottom: 25px;
        }
        
        .selection-card {
            border: 2px solid #eee;
            border-radius: 12px;
            padding: 15px 10px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            background: #fdfdfd;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }
        
        .selection-card i {
            font-size: 28px;
            margin-bottom: 10px;
            color: #666;
            transition: color 0.3s ease;
        }
        
        .selection-card span {
            font-size: 13px;
            font-weight: 600;
            color: #444;
        }
        
        .selection-card:hover {
            border-color: #667eea;
            background: #f8faff;
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.1);
        }
        
        .selection-card.active {
            border-color: #667eea;
            background: #eef2ff;
            box-shadow: 0 0 0 2px rgba(102, 126, 234, 0.2);
        }
        
        .selection-card.active i {
            color: #667eea;
        }
        
        .selection-card.active span {
            color: #333;
        }
        
        .form-section-title {
            font-size: 16px;
            font-weight: 700;
            margin-bottom: 15px;
            color: #333;
            display: block;
            border-bottom: 2px solid #667eea;
            width: fit-content;
            padding-bottom: 3px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="booking-form-container">
            <h2 class="text-center mb-4">New Booking Request</h2>
            
            <?php if($error): ?>
                <div class="error-message"><?php echo htmlentities($error); ?></div>
            <?php endif; ?>
            
            <?php if($success): ?>
                <div class="success-message"><?php echo htmlentities($success); ?></div>
            <?php endif; ?>
            
            <form method="post" action="">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Name</label>
                            <input type="text" class="form-control" value="<?php echo htmlentities($userresult->FirstName . " " . $userresult->LastName); ?>" readonly>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" class="form-control" value="<?php echo htmlentities($userresult->Email); ?>" readonly>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Phone Number</label>
                            <input type="text" class="form-control" value="<?php echo htmlentities($userresult->PhoneNumber); ?>" readonly>
                        </div>
                    </div>
                </div>
                
                <!-- AI PREDICTION: Job Category Selection (Visual Cards) -->
                <div class="form-group">
                    <label class="form-section-title">Select Your Vehicle Category <span style="color:red;">*</span></label>
                    <input type="hidden" id="vehicletype" name="vehicletype" required>
                    
                    <div class="selection-grid" id="vehicle-grid">
                        <div class="selection-card" data-value="Bike">
                            <i class="fa fa-motorcycle"></i>
                            <span>Two-Wheeler</span>
                        </div>
                        <div class="selection-card" data-value="Car">
                            <i class="fa fa-car"></i>
                            <span>Car / Sedan</span>
                        </div>
                        <div class="selection-card" data-value="SUV">
                            <i class="fa fa-shuttle-van"></i>
                            <span>SUV / Crossover</span>
                        </div>
                        <div class="selection-card" data-value="Truck">
                            <i class="fa fa-truck"></i>
                            <span>Heavy Vehicle</span>
                        </div>
                        <div class="selection-card" data-value="Other">
                            <i class="fa fa-wrench"></i>
                            <span>Other Equipment</span>
                        </div>
                    </div>
                </div>
                
                <!-- AI PREDICTION: Problem Category Selection -->
                <div class="form-group">
                    <label class="form-section-title">What's the Problem? <span style="color:red;">*</span></label>
                    <input type="hidden" id="problem_category_input" name="problem_category_select" required>
                    
                    <div class="selection-grid" id="problem-grid">
                        <div class="selection-card" data-value="Engine Issue">
                            <i class="fa fa-cogs"></i>
                            <span>Engine Issue</span>
                        </div>
                        <div class="selection-card" data-value="Flat Tire">
                            <i class="fa fa-life-ring"></i>
                            <span>Flat Tire</span>
                        </div>
                        <div class="selection-card" data-value="Battery Issue">
                            <i class="fa fa-bolt"></i>
                            <span>Battery Issue</span>
                        </div>
                        <div class="selection-card" data-value="Brake/Suspension">
                            <i class="fa fa-stop-circle"></i>
                            <span>Brakes</span>
                        </div>
                        <div class="selection-card" data-value="Fuel/Leakage">
                            <i class="fa fa-tint"></i>
                            <span>Fuel/Leak</span>
                        </div>
                        <div class="selection-card" data-value="General/Other">
                            <i class="fa fa-question-circle"></i>
                            <span>Not Sure</span>
                        </div>
                    </div>
                    
                    <div class="mt-2">
                        <label>Additional Details (Optional)</label>
                        <textarea class="form-control" id="problemdescription_text" name="problem_details" rows="2" placeholder="e.g. White smoke from engine, tire burst at MG road..."></textarea>
                        <!-- This hidden input will combine category + details for the AI -->
                        <input type="hidden" id="problemdescription" name="problemdescription">
                    </div>
                    <small class="form-text text-muted" style="color: #4CAF50; font-weight: bold;">🤖 AI will analyze your selection to suggest the best mechanic</small>
                </div>
                
                <div class="form-group">
                    <label for="pickuploc">Pickup Location <span style="color:red;">*</span></label>
                    <input type="text" class="form-control" id="pickuploc" name="pickuploc" placeholder="Click on map to select location" required>
                    <div id="map"></div>
                    <small class="form-text text-muted">Click on the map to pinpoint your location or type it manually. AI uses this to find nearby help.</small>
                </div>
                
                <div class="form-group">
                    <label for="destination">Destination <span style="color:red;">*</span></label>
                    <input type="text" class="form-control" id="destination" name="destination" placeholder="Enter destination" required>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="pickupdate">Pickup Date <span style="color:red;">*</span></label>
                            <input type="date" class="form-control" id="pickupdate" name="pickupdate" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="pickuptime">Pickup Time <span style="color:red;">*</span></label>
                            <input type="time" class="form-control" id="pickuptime" name="pickuptime" required>
                        </div>
                    </div>
                </div>
                
                <button type="submit" name="submit" class="btn btn-primary btn-block btn-lg">Submit Booking Request</button>
            </form>
            
            <hr>
            <p class="text-center"><a href="dashboard.php">Back to Dashboard</a></p>
        </div>
    </div>
    
    <script src="../js/vendor/jquery-1.12.0.min.js"></script>
    <script src="../js/bootstrap.min.js"></script>
    
    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    <script>
        // 1. Initialize Map
        // Default center: India
        var map = L.map('map').setView([20.5937, 78.9629], 5);

        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; <a href="http://www.openstreetmap.org/copyright">OpenStreetMap</a>'
        }).addTo(map);

        var marker;

        // 2. Handle Map Clicks
        function onMapClick(e) {
            var lat = e.latlng.lat;
            var lng = e.latlng.lng;

            // Move or Create Marker
            if (marker) {
                marker.setLatLng(e.latlng);
            } else {
                marker = L.marker(e.latlng).addTo(map);
            }

            // Fetch Address
            getAddress(lat, lng);
        }

        map.on('click', onMapClick);
        
        // --- NEW SELECTION CARD LOGIC ---
        
        // 1. Vehicle Grid Selection
        document.querySelectorAll('#vehicle-grid .selection-card').forEach(card => {
            card.addEventListener('click', function() {
                // Remove active from others
                document.querySelectorAll('#vehicle-grid .selection-card').forEach(c => c.classList.remove('active'));
                // Add to this
                this.classList.add('active');
                // Update hidden input
                document.getElementById('vehicletype').value = this.dataset.value;
            });
        });
        
        // 2. Problem Grid Selection
        document.querySelectorAll('#problem-grid .selection-card').forEach(card => {
            card.addEventListener('click', function() {
                // Remove active from others
                document.querySelectorAll('#problem-grid .selection-card').forEach(c => c.classList.remove('active'));
                // Add to this
                this.classList.add('active');
                // Update hidden input
                document.getElementById('problem_category_input').value = this.dataset.value;
                updateProblemString();
            });
        });
        
        // 3. Update combined problem string for AI
        function updateProblemString() {
            const category = document.getElementById('problem_category_input').value;
            const details = document.getElementById('problemdescription_text').value;
            
            // Combine them: "Engine Issue: Car smoking from hood"
            let finalStr = category;
            if(details.trim()) {
                finalStr += ": " + details;
            }
            
            document.getElementById('problemdescription').value = finalStr;
        }
        
        // Listen for detail changes
        document.getElementById('problemdescription_text').addEventListener('input', updateProblemString);

        // 3. Try Auto-Geolocation
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(function(position) {
                var userLat = position.coords.latitude;
                var userLng = position.coords.longitude;
                var userLatLng = new L.LatLng(userLat, userLng);

                map.setView(userLatLng, 15); // Zoom to user
                
                if (marker) {
                    marker.setLatLng(userLatLng);
                } else {
                    marker = L.marker(userLatLng).addTo(map);
                }

                // Auto-fill address
                getAddress(userLat, userLng);
            });
        }

        // 4. Reverse Geocoding Function (Address Lookup)
        function getAddress(lat, lng) {
            var locInput = document.getElementById('pickuploc');
            locInput.placeholder = "Fetching address...";

            // SWITCH TO BigDataCloud API (More permissive for localhost)
            fetch(`https://api.bigdatacloud.net/data/reverse-geocode-client?latitude=${lat}&longitude=${lng}&localityLanguage=en`)
                .then(response => response.json())
                .then(data => {
                    // BigDataCloud returns locality, city, etc.
                    var addressParts = [];
                    if (data.locality) addressParts.push(data.locality);
                    if (data.city) addressParts.push(data.city);
                    if (data.principalSubdivision) addressParts.push(data.principalSubdivision);
                    
                    var fullAddress = addressParts.join(", ");

                    if (fullAddress) {
                        locInput.value = fullAddress;
                    } else {
                        // Fallback to coordinates if really nothing found
                         locInput.value = "";
                         locInput.placeholder = "Address not found. Please type manually.";
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    locInput.value = "";
                    locInput.placeholder = "Network error. Please type location.";
                    alert("Could not fetch address. Please type it manually.");
                });
        }
    </script>
</body>
</html>
