<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');
if (strlen($_SESSION['userid']==0)) {
  header('location:logout.php');
  } else{
    
?>
<!DOCTYPE html>
<html class="no-js" lang="zxx">
<head>
    <title>VBAMS || Booking Detail</title>
    <!-- ============== All CSS ================ -->
    <link rel="stylesheet" href="../css1/normalize.css">
    <link rel="stylesheet" href="../css1/animate.css">
    <link rel="stylesheet" href="../css1/bootstrap.min.css">
    <link rel="stylesheet" href="../css1/meanmenu.min.css">
    <link rel="stylesheet" href="../css1/font-awesome.min.css">
    <link rel="stylesheet" href="../css1/icofont.css">
    <link rel="stylesheet" href="../css1/change-text.css">
    <link rel="stylesheet" href="../css1/jquery.mb.YTPlayer.min.css">
    <link rel="stylesheet" href="../css1/main.css">
    <link rel="stylesheet" href="../css1/owl.carousel.css">
    <link rel="stylesheet" href="../css1/owl.theme.css">
    <link rel="stylesheet" href="../css1/owl.transitions.css">
    <link rel="stylesheet" href="../lib/css/nivo-slider.css">
    <link rel="stylesheet" href="../lib/css/preview.css">
    <link rel="stylesheet" href="../style.css">
    <link rel="stylesheet" href="../css1/responsive.css">
    <script src="../js/vendor/modernizr-2.8.3.min.js"></script>
    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <style>
        #tracking-map { height: 400px; width: 100%; border-radius: 12px; margin: 20px 0; border: 1px solid #e2e8f0; z-index: 1; }
        .tracking-header { 
            background: #f8faff; padding: 15px; border-radius: 8px; border: 1px solid #e0e7ff; 
            margin-bottom: 20px; display: flex; align-items: center; 
        }
    </style>
</head>
<body>

    <?php include_once('includes/header.php');?>
   
    <!-- Page Title Area Start -->
    <div class="page-title-area overlay">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="page-title">
                        <h2>Service Request Details</h2>
                    </div>
                    <div class="page-title-menu">
                        <ul>
                            <li><a href="dashboard.php">Home</a> <span> / </span> </li>
                            <li><a href="#">AI Analysis</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Page Title Area End -->

    <style>
        .booking-card {
            background: #fff;
            padding: 35px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            margin-bottom: 30px;
        }
        .ai-predict-section {
            background: linear-gradient(135deg, #f5f3ff 0%, #ede9fe 100%);
            border: 2px solid #ddd6fe;
            border-radius: 12px;
            padding: 25px;
            margin: 25px 0;
            position: relative;
        }
        .ai-badge {
            position: absolute;
            top: -12px;
            right: 20px;
            background: #7c3aed;
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 1px;
            box-shadow: 0 4px 10px rgba(124, 58, 237, 0.3);
        }
        .info-group {
            margin-bottom: 15px;
            display: flex;
            border-bottom: 1px solid #f1f5f9;
            padding-bottom: 10px;
        }
        .info-group:last-child { border: none; }
        .label-text {
            flex: 0 0 160px;
            font-weight: 700;
            color: #64748b;
            font-size: 14px;
        }
        .value-text {
            flex: 1;
            color: #1e293b;
            font-weight: 500;
        }
        .status-pill {
            padding: 6px 16px;
            border-radius: 50px;
            font-size: 12px;
            font-weight: 700;
        }

        /* Star Rating Styles */
        .rating-box {
            background: #fff;
            padding: 25px;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            margin-top: 30px;
        }
        .stars {
            display: inline-block;
            direction: rtl;
        }
        .stars input {
            display: none;
        }
        .stars label {
            font-size: 30px;
            color: #cbd5e1;
            cursor: pointer;
            transition: color 0.3s ease;
            margin: 0 2px;
        }
        .stars label:hover,
        .stars label:hover ~ label,
        .stars input:checked ~ label {
            color: #fbbf24;
        }
        .stars label:before {
            content: '\f005';
            font-family: FontAwesome;
        }
        .review-box {
            margin-top: 15px;
        }
        .review-box textarea {
            width: 100%;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 12px;
            font-size: 14px;
            resize: none;
        }
        .rating-display {
            color: #fbbf24;
            font-size: 20px;
        }
    </style>

    <div class="section-padding">
        <div class="container">
            <div class="row">
                <div class="col-md-10 col-md-offset-1">
                    
                    <div class="booking-card">
                        <?php if(isset($_GET['rerun'])): ?>
                            <div class="alert alert-success" style="border-radius: 10px; border: none; background: #dcfce7; color: #166534; margin-bottom: 20px;">
                                <?php 
                                    if($_GET['rerun'] == 'success') echo "<strong>Smart Match Found!</strong> The AI has successfully assigned a specialized mechanic to your request.";
                                    else if($_GET['rerun'] == 'no_match') echo "<strong>AI Re-Analysis Complete:</strong> No matching specialists were found in the current region yet. We'll keep searching.";
                                ?>
                            </div>
                        <?php endif; ?>
                        <?php
                            $eid=$_GET['id'];
                            $sql="SELECT * from tblbook where ID=:eid";
                            $query = $dbh -> prepare($sql);
                            $query-> bindParam(':eid', $eid, PDO::PARAM_STR);
                            $query->execute();
                            $results=$query->fetchAll(PDO::FETCH_OBJ);

                            if($query->rowCount() > 0) {
                                foreach($results as $row) {               
                        ?>
                        
                        <div class="row align-items-center mb-4">
                            <div class="col-sm-8">
                                <h3 style="font-weight: 800; color: #1e1b4b; margin: 0;">Booking #<?php echo htmlentities($row->BookingNumber);?></h3>
                                <p class="text-muted">Requested on <?php echo htmlentities($row->DateofRequest);?></p>
                            </div>
                            <div class="col-sm-4 text-right">
                                <?php 
                                    $status = $row->Status;
                                    $badgeStyle = "background: #f1f5f9; color: #475569;";
                                    $statusTxt = "PENDING";
                                    if($status == 'Approved') { $badgeStyle = "background: #dcfce7; color: #166534;"; $statusTxt = "APPROVED"; }
                                    if($status == 'On The Way') { $badgeStyle = "background: #dbeafe; color: #1e40af;"; $statusTxt = "MECHANIC EN ROUTE"; }
                                    if($status == 'Completed') { $badgeStyle = "background: #f0fdf4; color: #15803d; border: 1px solid #bcf0da;"; $statusTxt = "COMPLETED"; }
                                    if($status == 'Rejected') { $badgeStyle = "background: #fef2f2; color: #991b1b;"; $statusTxt = "REJECTED"; }
                                ?>
                                <span class="status-pill" style="<?php echo $badgeStyle; ?>"><?php echo $statusTxt; ?></span>
                            </div>
                        </div>

                        <hr>

                        <div class="row">
                            <!-- Basic Details -->
                            <div class="col-md-6">
                                <h4 style="font-size: 16px; font-weight: 800; color: #475569; margin-bottom: 20px; text-transform: uppercase; letter-spacing: 1px;">Customer Information</h4>
                                <div class="info-group">
                                    <div class="label-text">Name</div>
                                    <div class="value-text"><?php echo htmlentities($row->Name);?></div>
                                </div>
                                <div class="info-group">
                                    <div class="label-text">Phone</div>
                                    <div class="value-text"><?php echo htmlentities($row->PhoneNumber);?></div>
                                </div>
                                <div class="info-group">
                                    <div class="label-text">Pickup Location</div>
                                    <div class="value-text" style="color: #ef4444;"><i class="fa fa-map-marker"></i> <?php echo htmlentities($row->PickupLoc);?></div>
                                </div>
                                <div class="info-group">
                                    <div class="label-text">Destination</div>
                                    <div class="value-text" style="color: #10b981;"><i class="fa fa-flag-checkered"></i> <?php echo htmlentities($row->Destination ?: 'Not Specified');?></div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <h4 style="font-size: 16px; font-weight: 800; color: #475569; margin-bottom: 20px; text-transform: uppercase; letter-spacing: 1px;">Service Timing</h4>
                                <div class="info-group">
                                    <div class="label-text">Request Date</div>
                                    <div class="value-text"><?php echo htmlentities($row->PickupDate);?></div>
                                </div>
                                <div class="info-group">
                                    <div class="label-text">Request Time</div>
                                    <div class="value-text"><?php echo htmlentities($row->PickupTime);?></div>
                                </div>
                            </div>
                        </div>

                        <!-- AI PREDICTION SECTION -->
                        <div class="ai-predict-section">
                            <div class="ai-badge"><i class="fa fa-bolt"></i> AI PREDICTION INSIGHTS</div>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div style="margin-bottom: 20px;">
                                        <label style="color: #6d28d9; font-weight: 800; font-size: 12px; text-transform: uppercase; display: block; margin-bottom: 5px;">AI Diagnosed Problem</label>
                                        <span style="font-size: 20px; font-weight: 800; color: #1e1b4b;"><?php echo htmlentities($row->ProblemCategory ?: 'AI Analyzing...');?></span>
                                    </div>
                                    
                                    <div style="margin-bottom: 10px;">
                                        <label style="color: #6d28d9; font-weight: 800; font-size: 12px; text-transform: uppercase; display: block; margin-bottom: 5px;">AI Prediction Confidence</label>
                                        <?php $confValue = intval($row->PredictionConfidence); ?>
                                        <div class="progress" style="height: 12px; margin-bottom: 5px; background: rgba(255,255,255,0.5);">
                                            <div class="progress-bar" role="progressbar" style="width: <?php echo $confValue;?>%; background: #7c3aed;" aria-valuenow="<?php echo $confValue;?>" aria-valuemin="0" aria-valuemax="100"></div>
                                        </div>
                                        <small style="color: #7c3aed; font-weight: 700;">Prediction Accuracy: <?php echo $confValue;?>%</small>
                                    </div>
                                </div>
                                
                                <div class="col-md-6" style="border-left: 1px solid rgba(124, 58, 237, 0.1);">
                                    <div style="padding-left: 20px;">
                                        <label style="color: #6d28d9; font-weight: 800; font-size: 12px; text-transform: uppercase; display: block; margin-bottom: 5px;">Smart Assigned Mechanic</label>
                                        <div style="display: flex; align-items: center;">
                                            <div style="width: 40px; height: 40px; background: #fff; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-right: 15px; border: 2px solid #ddd6fe;">
                                                <i class="fa fa-user-md" style="color: #7c3aed;"></i>
                                            </div>
                                            <div>
                                                <?php if(!empty($row->AssignTo) && $row->AssignTo != 'Pending'): ?>
                                                    <strong style="color: #1e1b4b; display: block;"><?php echo htmlentities($row->AssignTo);?></strong>
                                                    <small class="text-muted">Automated matching based on proximity & problem type</small>
                                                <?php else: ?>
                                                    <strong style="color: #ef4444; display: block;">Pending AI-Recheck</strong>
                                                    <a href="rerun-ai.php?id=<?php echo $row->ID; ?>" class="btn btn-xs btn-primary" style="margin-top: 5px; font-size: 10px; padding: 2px 8px; background: #6366f1; border: none; border-radius: 4px;">
                                                        <i class="fa fa-refresh"></i> Re-run AI Analysis
                                                    </a>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- LIVE TRACKING & PAYMENT -->
                        <?php if(($status == 'On The Way' || $status == 'Approved')): ?>
                        <div class="tracking-section mt-4">
                            <?php if(!$row->UserLat || $row->UserLat == 0): ?>
                                <div class="alert alert-info py-2" style="font-size: 11px; margin-bottom: 10px;">
                                    <i class="fa fa-info-circle"></i> Showing demo tracking (Customer location was not recorded).
                                </div>
                            <?php endif; ?>
                            <div class="tracking-header">
                                <div style="background: #6366f1; color: white; width: 40px; height: 40px; line-height: 40px; text-align: center; border-radius: 50%; margin-right: 15px;">
                                    <i class="fa fa-crosshairs"></i>
                                </div>
                                <div>
                                    <h5 style="margin: 0; color: #1e1b4b;">Live Mechanic Tracking</h5>
                                    <p style="margin: 0; font-size: 13px; color: #64748b;" id="tracking-status">Waiting for mechanic's signal...</p>
                                </div>
                            </div>
                            <div id="tracking-map"></div>
                        </div>
                        <?php endif; ?>

                        <div style="background: <?php echo ($row->ServiceAmount > 0) ? '#f0fdf4' : '#f8f9fa'; ?>; padding: 20px; border-radius: 12px; border: 1px solid <?php echo ($row->ServiceAmount > 0) ? '#bcf0da' : '#e2e8f0'; ?>; margin-top: 25px;">
                            <div class="row align-items-center">
                                <div class="col-sm-8">
                                    <h4 style="color: <?php echo ($row->ServiceAmount > 0) ? '#166534' : '#475569'; ?>; font-weight: 800; margin-bottom: 5px;"><i class="fa fa-money"></i> Service Payment</h4>
                                    <?php if($row->ServiceAmount > 0): ?>
                                        <p style="margin: 0; color: #15803d;">
                                            Service Charge: <strong>₹<?php echo number_format($row->ServiceAmount, 2); ?></strong> | 
                                            Status: <span class="badge <?php echo ($row->PaymentStatus == 'Paid') ? 'badge-success' : 'badge-warning'; ?>">
                                                <?php echo htmlentities($row->PaymentStatus ?: 'Pending'); ?>
                                            </span>
                                        </p>
                                    <?php else: ?>
                                        <p style="margin: 0; color: #64748b;"><i class="fa fa-clock-o"></i> Amount will be calculated once mechanic completes the task.</p>
                                    <?php endif; ?>
                                </div>
                                <div class="col-sm-4 text-right">
                                    <?php if($row->PaymentStatus != 'Paid' && $status == 'Completed' && $row->ServiceAmount > 0): ?>
                                        <a href="../process-payment.php?bookingnumber=<?php echo $row->BookingNumber; ?>" class="btn btn-success" style="font-weight: 700; border-radius: 8px; background: #22c55e;">Pay Now</a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <?php if($row->Remark): ?>
                        <div style="background: #fffbeb; padding: 20px; border-radius: 8px; border-left: 5px solid #f59e0b; margin-top: 25px;">
                            <strong style="color: #92400e; display: block; margin-bottom: 5px;"><i class="fa fa-comment"></i> Mechanic/Admin Remarks</strong>
                            <p style="margin: 0; color: #b45309;"><?php echo htmlentities($row->Remark);?></p>
                        </div>
                        <?php endif; ?>

                        <!-- RATING SECTION -->
                        <?php if($status == 'Completed'): ?>
                            <div class="rating-box">
                                <?php
                                    $sql_rate = "SELECT * FROM tblrating WHERE BookingNumber=:bn AND UserID=:uid";
                                    $query_rate = $dbh->prepare($sql_rate);
                                    $query_rate->bindParam(':bn', $row->BookingNumber, PDO::PARAM_INT);
                                    $query_rate->bindParam(':uid', $_SESSION['userid'], PDO::PARAM_INT);
                                    $query_rate->execute();
                                    $rating_data = $query_rate->fetch(PDO::FETCH_OBJ);

                                    if($query_rate->rowCount() > 0):
                                ?>
                                    <h4 style="color: #1e1b4b; font-weight: 800; margin-bottom: 15px;">Your Feedback</h4>
                                    <div class="rating-display">
                                        <?php 
                                            for($i=1; $i<=5; $i++) {
                                                if($i <= $rating_data->Rating) echo '<i class="fa fa-star"></i>';
                                                else echo '<i class="fa fa-star-o"></i>';
                                            }
                                        ?>
                                        <span class="text-muted ml-2" style="font-size: 14px; font-weight: 500;">(<?php echo $rating_data->Rating; ?>/5)</span>
                                    </div>
                                    <p class="mt-3" style="color: #475569; font-style: italic;">"<?php echo htmlentities($rating_data->Review); ?>"</p>
                                    <small class="text-muted">Posted on <?php echo date('M d, Y', strtotime($rating_data->PostingDate)); ?></small>
                                <?php else: ?>
                                    <h4 style="color: #1e1b4b; font-weight: 800; margin-bottom: 10px;">Rate Your Service</h4>
                                    <p class="text-muted mb-4">How was your experience with mechanic <strong><?php echo htmlentities($row->AssignTo); ?></strong>?</p>
                                    
                                    <form action="submit-rating.php" method="post">
                                        <input type="hidden" name="bookingNumber" value="<?php echo $row->BookingNumber; ?>">
                                        <input type="hidden" name="bookingId" value="<?php echo $row->ID; ?>">
                                        <input type="hidden" name="driverId" value="<?php echo $row->AssignTo; ?>">
                                        <input type="hidden" name="isGuest" value="0">
                                        
                                        <div class="stars">
                                            <input type="radio" id="star5" name="rating" value="5" required/><label for="star5" title="Awesome"></label>
                                            <input type="radio" id="star4" name="rating" value="4"/><label for="star4" title="Great"></label>
                                            <input type="radio" id="star3" name="rating" value="3"/><label for="star3" title="Good"></label>
                                            <input type="radio" id="star2" name="rating" value="2"/><label for="star2" title="OK"></label>
                                            <input type="radio" id="star1" name="rating" value="1"/><label for="star1" title="Bad"></label>
                                        </div>
                                        
                                        <div class="review-box">
                                            <textarea name="review" rows="3" placeholder="Share your experience (optional)..." maxlength="500"></textarea>
                                        </div>
                                        
                                        <button type="submit" name="submit_rating" class="btn btn-warning mt-3" style="background: #fbbf24; border: none; color: #1e1b4b; font-weight: 700; padding: 10px 25px; border-radius: 8px;">
                                            Submit Rating
                                        </button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>

                        <div class="text-center mt-5">
                            <a href="dashboard.php" class="btn btn-primary btn-lg" style="background: #6366f1; border: none; padding: 12px 35px; font-weight: 700; border-radius: 50px;">
                                <i class="fa fa-arrow-left"></i> Back to Dashboard
                            </a>
                        </div>

                        <?php }} ?>
                    </div>

                </div>
            </div>
        </div>
    </div>
    <?php include_once('includes/footer.php');?>
    
    <!-- Scripts -->
    <script src="../js/vendor/jquery-1.12.0.min.js"></script>
    <script src="../js/bootstrap.min.js"></script>
    <script src="../js/owl.carousel.min.js"></script>
    <script src="../js/jquery.meanmenu.js"></script>
    <script src="../js/jquery-ui.min.js"></script>
    <script src="../js/wow.min.js"></script>
    <script src="../js/plugins.js"></script>
    <script src="../js/main.js"></script>
    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        <?php if(($status == 'On The Way' || $status == 'Approved')): ?>
        var userLat = <?php echo ($row->UserLat && $row->UserLat != 0) ? $row->UserLat : '12.9716'; ?>;
        var userLng = <?php echo ($row->UserLng && $row->UserLng != 0) ? $row->UserLng : '77.5946'; ?>;
        var userPos = [userLat, userLng];
        var map = L.map('tracking-map').setView(userPos, 13);
        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: '© OpenStreetMap' }).addTo(map);
        
        var userMarker = L.marker(userPos).addTo(map).bindPopup('<b>Customer Location</b>').openPopup();
        var mechanicMarker;
        var routeLine;
        var bookingNumber = '<?php echo $row->BookingNumber; ?>';

        const mechanicIcon = L.icon({
            iconUrl: 'https://cdn-icons-png.flaticon.com/512/1048/1048313.png', // Service Vehicle Icon
            iconSize: [45, 45],
            iconAnchor: [22, 22],
            popupAnchor: [0, -20]
        });

        function updateMechanicLocation() {
            fetch(`../get-mechanic-location.php?bookingnumber=${bookingNumber}`)
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'success') {
                        let mechPos = null;

                        // REAL GPS DATA OR FALLBACK SIMULATION
                        let hasRealUserLoc = <?php echo ($row->UserLat && $row->UserLat != 0) ? 'true' : 'false'; ?>;
                        
                        if (data.lat && data.lng && data.lat != 0 && hasRealUserLoc) {
                            mechPos = [parseFloat(data.lat), parseFloat(data.lng)];
                        } else if (data.booking_status) {
                            let liveStatus = data.booking_status.toLowerCase();
                            
                            if (liveStatus === 'approved' || liveStatus === 'on the way') {
                                // IMPROVED GRADUAL SIMULATION (Demo purposes)
                                if (!window.simulatedPos) {
                                    // Start ~1.5km away
                                    let offsetLat = (Math.random() > 0.5 ? 0.012 : -0.012);
                                    let offsetLng = (Math.random() > 0.5 ? 0.012 : -0.012);
                                    window.simulatedPos = [userPos[0] + offsetLat, userPos[1] + offsetLng];
                                    window.simStep = 0;
                                }
                                
                                // ONLY START ANIMATION IF "ON THE WAY"
                                if (liveStatus === 'on the way') {
                                    window.simStep++;
                                    // Reach user in about 12 steps
                                    if (window.simStep < 13) {
                                        window.simulatedPos[0] += (userPos[0] - window.simulatedPos[0]) * 0.15;
                                        window.simulatedPos[1] += (userPos[1] - window.simulatedPos[1]) * 0.15;
                                    } else {
                                        window.simulatedPos = [userPos[0], userPos[1]]; // Reached
                                    }
                                }
                                mechPos = window.simulatedPos;
                            }
                        }

                        if (mechPos) {
                            if (!mechanicMarker) {
                                mechanicMarker = L.marker(mechPos, { icon: mechanicIcon }).addTo(map)
                                .bindPopup(`<b>Mechanic ${data.driver_name || 'Assigned'}</b>`);
                                var group = new L.featureGroup([userMarker, mechanicMarker]);
                                map.fitBounds(group.getBounds().pad(0.3));
                            } else {
                                mechanicMarker.setLatLng(mechPos);
                            }

                            // UPDATE ROUTE LINE
                            if (routeLine) {
                                routeLine.setLatLngs([mechPos, userPos]);
                            } else {
                                routeLine = L.polyline([mechPos, userPos], {
                                    color: '#6366f1', weight: 4, opacity: 0.6, dashArray: '10, 10'
                                }).addTo(map);
                            }
                            
                            let proximityStatus = "";
                            let distVal = map.distance(mechPos, userPos); // dist in Meters
                            let distKm = distVal / 1000;

                            if (distVal < 10) {
                                proximityStatus = "<span style='color: #22c55e; font-size: 16px; font-weight: 900;' class='animated pulse infinite'><i class='fa fa-check-circle'></i> MECHANIC HAS REACHED!</span>";
                            } else if (distVal < 110) {
                                proximityStatus = "<span style='color: #22c55e; font-size: 16px; font-weight: 800;' class='animated pulse infinite'><i class='fa fa-map-marker'></i> MECHANIC IS NEAR YOU (100m away)</span>";
                            } else if (distVal < 210) {
                                proximityStatus = "<span style='color: #22c55e; font-weight: 800;'><i class='fa fa-map-marker'></i> MECHANIC IS NEAR YOU (200m away)</span>";
                            } else if (distVal < 510) {
                                proximityStatus = "<span style='color: #f59e0b; font-weight: bold;'>ARRIVING SOON (500m away)</span>";
                            } else if (distVal < 1010) {
                                proximityStatus = "<span style='color: #f59e0b; font-weight: bold;'><i class='fa fa-truck'></i> ON THE WAY (1km away)</span>";
                            } else {
                                proximityStatus = `Mechanic is on the way (${distKm.toFixed(2)} km away)`;
                            }
                            
                            document.getElementById('tracking-status').innerHTML = proximityStatus + `<br><small class='text-muted'>Live updates every 5s</small>`;
                        }
                    }
                });
        }
        updateMechanicLocation();
        setInterval(updateMechanicLocation, 5000);
        <?php endif; ?>
    </script>
</body>
</html>
<?php } ?>
