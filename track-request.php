<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');
?>
<!DOCTYPE html>
<html class="no-js" lang="zxx">
<head>
    <title>NexGen Auto || Track Request</title>
    <link rel="stylesheet" href="css1/normalize.css">
    <link rel="stylesheet" href="css1/animate.css">
    <link rel="stylesheet" href="css1/bootstrap.min.css">
    <link rel="stylesheet" href="css1/meanmenu.min.css">
    <link rel="stylesheet" href="css1/font-awesome.min.css">
    <link rel="stylesheet" href="css1/icofont.css">
    <link rel="stylesheet" href="css1/change-text.css">
    <link rel="stylesheet" href="css1/jquery.mb.YTPlayer.min.css">
    <link rel="stylesheet" href="css1/main.css">
    <link rel="stylesheet" href="css1/owl.carousel.css">
    <link rel="stylesheet" href="css1/owl.theme.css">
    <link rel="stylesheet" href="css1/owl.transitions.css">
    <link rel="stylesheet" href="lib/css/nivo-slider.css">
    <link rel="stylesheet" href="lib/css/preview.css">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="css1/responsive.css">
    <script src="js/vendor/modernizr-2.8.3.min.js"></script>
    <style>
        .track-box {
            background: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }
        .status-timeline {
            position: relative;
            padding: 20px 0;
        }
        .status-badge {
            padding: 8px 15px;
            border-radius: 50px;
            color: white;
            font-weight: bold;
            display: inline-block;
        }
        .status-pending { background-color: #ffca28; color: #333; }
        .status-approved { background-color: #42a5f5; }
        .status-on-way { background-color: #1e88e5; }
        .status-completed { background-color: #66bb6a; }
        .status-rejected { background-color: #ef5350; }
        
        .ai-badge {
            background: linear-gradient(45deg, #6a11cb 0%, #2575fc 100%);
            color: white;
            padding: 5px 10px;
            border-radius: 4px;
            font-size: 12px;
            margin-left: 10px;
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

        /* Map Styles */
        #tracking-map {
            height: 400px;
            width: 100%;
            margin: 20px 0;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            z-index: 1;
        }
        .tracking-info {
            background: #f8faff;
            padding: 15px;
            border-radius: 8px;
            border: 1px solid #e0e7ff;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
        }
    </style>
    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
</head>
<body>
    
    <?php include('includes/header.php');?>

    <div class="page-title-area overlay">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="page-title">
                        <h2>Track Your Request</h2>
                    </div>
                    <div class="page-title-menu">
                        <ul>
                            <li><a href="index.php">Home</a> <span> / </span> </li>
                            <li><a href="#">Track Request</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="section-padding">
        <div class="container">
            <div class="row">
                <div class="col-md-8 col-md-offset-2">
                    
                    <!-- Search Form -->
                    <div class="track-box">
                        <h3 class="text-center mb-4">Check Request Status</h3>
                        <p class="text-center text-muted">Enter your Booking Number and Phone Number/Email to track your service request.</p>
                        <div class="alert alert-warning" style="font-size: 13px; background: #fffbeb; border: 1px solid #fef3c7; color: #92400e; border-radius: 8px;">
                            <i class="fa fa-lightbulb-o"></i> <strong>Tip:</strong> Don't have your Booking Number? Guests receive a unique 9-digit number immediately after submitting their request.
                        </div>
                        <hr>
                        <form method="post">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Booking Number</label>
                                        <input type="text" name="bookingnumber" class="form-control" placeholder="e.g. 123456789" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Phone Number</label>
                                        <input type="text" name="phone" class="form-control" placeholder="Registered Phone Number" required>
                                    </div>
                                </div>
                            </div>
                            <div class="text-center mt-3">
                                <button type="submit" name="search" class="btn btn-primary btn-lg">Track Now</button>
                            </div>
                        </form>
                    </div>

                    <?php
                    $isSearching = isset($_POST['search']);
                    $result = null;
                    $searchPerformed = false;

                    if($isSearching) {
                        $searchPerformed = true;
                        $bookingnumber = $_POST['bookingnumber'];
                        $phone = $_POST['phone'];
                        
                        $sql = "SELECT * FROM tblbook WHERE BookingNumber=:bookingnumber AND PhoneNumber=:phone";
                        $query = $dbh->prepare($sql);
                        $query->bindParam(':bookingnumber', $bookingnumber, PDO::PARAM_STR);
                        $query->bindParam(':phone', $phone, PDO::PARAM_STR);
                        $query->execute();
                        $result = $query->fetch(PDO::FETCH_OBJ);
                    } else if(isset($_SESSION['userid'])) {
                        // Automatically load latest booking for logged in user
                        $uid = $_SESSION['userid'];
                        $sql = "SELECT * FROM tblbook WHERE UserID=:uid ORDER BY DateofRequest DESC LIMIT 1";
                        $query = $dbh->prepare($sql);
                        $query->bindParam(':uid', $uid, PDO::PARAM_INT);
                        $query->execute();
                        $result = $query->fetch(PDO::FETCH_OBJ);
                        if($result) $searchPerformed = true;
                    }

                    if($searchPerformed) {
                        if($result) {
                    ?>
                        <!-- Result Section -->
                        <div class="track-box animated fadeInUp">
                            <div class="row">
                                <div class="col-md-12">
                                    <h3 style="color: #333;">
                                        Request #<?php echo htmlentities($result->BookingNumber); ?>
                                        
                                        <?php 
                                        $status = $result->Status;
                                        $class = 'status-pending';
                                        $statusText = 'Pending Approval';
                                        
                                        if($status == 'Approved') { $class = 'status-approved'; $statusText = 'Approved'; }
                                        if($status == 'On The Way') { $class = 'status-on-way'; $statusText = 'Mechanic On The Way'; }
                                        if($status == 'Completed') { $class = 'status-completed'; $statusText = 'Completed'; }
                                        if($status == 'Rejected') { $class = 'status-rejected'; $statusText = 'Rejected'; }
                                        ?>
                                        <span class="status-badge <?php echo $class; ?> pull-right" style="font-size: 16px;"><?php echo $statusText; ?></span>
                                    </h3>
                                    <hr>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <p><strong>Customer Name:</strong> <?php echo htmlentities($result->Name); ?></p>
                                    <p><strong>Vehicle:</strong> <?php echo htmlentities($result->VehicleType); ?></p>
                                    <p><strong>Problem:</strong> <?php echo htmlentities($result->ProblemDescription); ?></p>
                                    <p><strong>Location:</strong> <?php echo htmlentities($result->PickupLoc); ?></p>
                                </div>
                                <div class="col-md-6">
                                    <p><strong>Date/Time:</strong> <?php echo htmlentities($result->PickupDate . ' ' . $result->PickupTime); ?></p>
                                    
                                    <!-- AI Info -->
                                    <div style="background: #f8f9fa; padding: 10px; border-radius: 5px; border-left: 3px solid #6a11cb; margin-bottom: 10px;">
                                        <p style="margin-bottom: 5px;"><strong><i class="fa fa-robot"></i> AI Analysis</strong></p>
                                        <p style="font-size: 13px; margin-bottom: 0;">
                                            Category: <?php echo htmlentities($result->ProblemCategory ?? 'N/A'); ?><br>
                                            Confidence: <?php echo htmlentities($result->PredictionConfidence ?? '0'); ?>%
                                        </p>
                                    </div>
                                    
                                    <!-- Payment Info -->
                                    <div style="background: <?php echo ($result->ServiceAmount > 0) ? '#f0fdf4' : '#f8f9fa'; ?>; padding: 10px; border-radius: 5px; border-left: 3px solid <?php echo ($result->ServiceAmount > 0) ? '#22c55e' : '#64748b'; ?>;">
                                        <p style="margin-bottom: 5px;"><strong><i class="fa fa-money"></i> Payment Details</strong></p>
                                        <?php if($result->ServiceAmount > 0): ?>
                                            <p style="font-size: 14px; margin-bottom: 0;">
                                                Amount: <strong>₹<?php echo number_format($result->ServiceAmount, 2); ?></strong><br>
                                                Status: <span class="badge <?php echo ($result->PaymentStatus == 'Paid') ? 'badge-success' : 'badge-warning'; ?>" style="font-size: 11px;">
                                                    <?php echo htmlentities($result->PaymentStatus); ?>
                                                </span>
                                                <?php if($result->PaymentStatus != 'Paid' && $status == 'Completed'): ?>
                                                    <a href="process-payment.php?bookingnumber=<?php echo $result->BookingNumber; ?>" class="btn btn-xs btn-success pull-right" style="padding: 2px 8px; font-size: 11px;">Pay Now</a>
                                                <?php endif; ?>
                                            </p>
                                        <?php else: ?>
                                            <p style="font-size: 13px; margin-bottom: 0; color: #64748b;">
                                                <i class="fa fa-clock-o"></i> Pending completion by mechanic.
                                            </p>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>

                            <?php if(($status == 'On The Way' || $status == 'Approved')): ?>
                            <div class="tracking-map-container mt-4">
                                <?php if(!$result->UserLat || !$result->UserLng): ?>
                                    <div class="alert alert-info py-2" style="font-size: 11px; margin-bottom: 10px;">
                                        <i class="fa fa-info-circle"></i> Showing demo tracking (Customer location was not recorded for this request).
                                    </div>
                                <?php endif; ?>
                                <div class="tracking-info">
                                    <div style="background: #6366f1; color: white; width: 40px; height: 40px; line-height: 40px; text-align: center; border-radius: 50%; margin-right: 15px;">
                                        <i class="fa fa-crosshairs"></i>
                                    </div>
                                    <div>
                                        <h5 style="margin: 0; color: #1e1b4b;">Live Tracking</h5>
                                        <p style="margin: 0; font-size: 13px; color: #64748b;" id="tracking-status">Waiting for mechanic's signal...</p>
                                    </div>
                                </div>
                                <div id="tracking-map"></div>
                            </div>
                            <?php endif; ?>
                            
                            <hr>
                            
                            <?php if($result->Remark): ?>
                            <div class="alert alert-warning">
                                <strong>Admin Remark:</strong> <?php echo htmlentities($result->Remark); ?>
                            </div>
                            <?php endif; ?>

                            <?php 
                            // If mechanic assigned
                            if($status == 'Approved' || $status == 'On The Way') {
                                echo '<div class="alert alert-success"><strong>Good News!</strong> A mechanic has been assigned and is reviewing your request.</div>';
                            }
                            ?>
                            
                            <?php if($status == 'Completed' && $result->PaymentStatus != 'Paid'): ?>
                            <div class="alert alert-info">
                                <strong>Task Completed!</strong> Please proceed to payment to finalize your service.
                                <a href="process-payment.php?bookingnumber=<?php echo $result->BookingNumber; ?>" class="btn btn-primary btn-sm pull-right" style="margin-top: -5px;">Pay ₹<?php echo number_format($result->ServiceAmount, 2); ?></a>
                            </div>
                            <?php endif; ?>

                             <?php if($status == 'Completed'): ?>
                            <div class="rating-box">
                                <?php
                                    // Check for existing rating
                                    $sql_rate = "SELECT * FROM tblrating WHERE BookingNumber=:bn";
                                    if(isset($_SESSION['userid'])) {
                                        $sql_rate .= " AND UserID=:uid";
                                    } else {
                                        $sql_rate .= " AND UserID IS NULL";
                                    }
                                    
                                    $query_rate = $dbh->prepare($sql_rate);
                                    $query_rate->bindParam(':bn', $result->BookingNumber, PDO::PARAM_INT);
                                    if(isset($_SESSION['userid'])) {
                                        $query_rate->bindParam(':uid', $_SESSION['userid'], PDO::PARAM_INT);
                                    }
                                    $query_rate->execute();
                                    $rating_data = $query_rate->fetch(PDO::FETCH_OBJ);

                                    if($query_rate->rowCount() > 0):
                                ?>
                                    <h4 style="color: #333; font-weight: 800; margin-bottom: 15px;">Your Feedback</h4>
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
                                    <h4 style="color: #333; font-weight: 800; margin-bottom: 10px;">Rate Your Service</h4>
                                    <p class="text-muted mb-4">How was your experience with mechanic <strong><?php echo htmlentities($result->AssignTo); ?></strong>?</p>
                                    
                                    <form action="<?php echo isset($_SESSION['userid']) ? 'user/submit-rating.php' : 'user/submit-rating.php'; ?>" method="post">
                                        <input type="hidden" name="bookingNumber" value="<?php echo $result->BookingNumber; ?>">
                                        <input type="hidden" name="bookingId" value="<?php echo $result->ID; ?>">
                                        <input type="hidden" name="driverId" value="<?php echo $result->AssignTo; ?>">
                                        <input type="hidden" name="isGuest" value="<?php echo isset($_SESSION['userid']) ? '0' : '1'; ?>">
                                        
                                        <div class="stars">
                                            <input type="radio" id="gstar5" name="rating" value="5" required/><label for="gstar5" title="Awesome"></label>
                                            <input type="radio" id="gstar4" name="rating" value="4"/><label for="gstar4" title="Great"></label>
                                            <input type="radio" id="gstar3" name="rating" value="3"/><label for="gstar3" title="Good"></label>
                                            <input type="radio" id="gstar2" name="rating" value="2"/><label for="gstar2" title="OK"></label>
                                            <input type="radio" id="gstar1" name="rating" value="1"/><label for="gstar1" title="Bad"></label>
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
                        </div>
                    <?php 
                        } else if($isSearching) {
                            echo '<div class="alert alert-danger text-center animated shake">No booking found with the provided details. Please check your Booking Number and Phone Number.</div>';
                        }
                    } 
                    ?>

                </div>
            </div>
        </div>
    </div>

    <?php include('includes/footer.php');?>

    <script src="js/vendor/jquery-1.12.0.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/jquery.meanmenu.js"></script>
    <script src="js/jquery.scrollUp.min.js"></script>
    <script src="js/wow.min.js"></script>
    <script src="js/owl.carousel.min.js"></script>
    <script src="js/change-text.js"></script>
    <script src="js/jquery.mb.YTPlayer.min.js"></script>
    <script src="js/jquery.lettering.js"></script>
    <script src="js/jquery.textillate.js"></script>
    <script src="lib/js/jquery.nivo.slider.js"></script>
    <script src="js/plugins.js"></script>
    <script src="js/main.js"></script>
    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    
    <script>
        <?php if($result): ?>
        var userLat = <?php echo ($result->UserLat && $result->UserLat != 0) ? $result->UserLat : '12.9716'; ?>;
        var userLng = <?php echo ($result->UserLng && $result->UserLng != 0) ? $result->UserLng : '77.5946'; ?>;
        var userPos = [userLat, userLng];
        var map = L.map('tracking-map').setView(userPos, 13);
        
        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '© OpenStreetMap'
        }).addTo(map);

        var userMarker = L.marker(userPos).addTo(map)
            .bindPopup('<b>Customer Location</b><br><?php echo htmlentities($result->PickupLoc); ?>').openPopup();

        var mechanicMarker;
        var routeLine;
        var bookingNumber = '<?php echo $result->BookingNumber; ?>';

        const mechanicIcon = L.icon({
            iconUrl: 'https://cdn-icons-png.flaticon.com/512/1048/1048313.png', // Service Vehicle Icon
            iconSize: [45, 45],
            iconAnchor: [22, 22],
            popupAnchor: [0, -20]
        });

        function updateMechanicLocation() {
            fetch(`get-mechanic-location.php?bookingnumber=${bookingNumber}`)
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'success') {
                        let proximityStatus = "";
                        let mechPos = null;

                        // REAL GPS DATA OR FALLBACK SIMULATION
                        let hasRealUserLoc = <?php echo ($result->UserLat && $result->UserLat != 0) ? 'true' : 'false'; ?>;
                        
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
                            // SMOOTH MOVEMENT ANIMATION
                            if (!mechanicMarker) {
                                mechanicMarker = L.marker(mechPos, { icon: mechanicIcon }).addTo(map)
                                .bindPopup(`<b>Mechanic ${data.driver_name || 'Assigned'}</b><br>Journey started...`);
                                
                                var group = new L.featureGroup([userMarker, mechanicMarker]);
                                map.fitBounds(group.getBounds().pad(0.3));
                            } else {
                                mechanicMarker.setLatLng(mechPos);
                            }

                            // DRAW/UPDATE ROUTE LINE
                            if (routeLine) {
                                routeLine.setLatLngs([mechPos, userPos]);
                            } else {
                                routeLine = L.polyline([mechPos, userPos], {
                                    color: '#6366f1', weight: 4, opacity: 0.6, dashArray: '10, 10'
                                }).addTo(map);
                            }

                            // Calculate Distance Logic
                            let distVal = map.distance(mechPos, userPos); // Distance in Meters
                            let distKm = distVal / 1000;

                            if (distVal < 10) {
                                proximityStatus = "<span style='color: #22c55e; font-size: 18px; font-weight: 900;' class='animated pulse infinite'><i class='fa fa-check-circle'></i> MECHANIC HAS REACHED!</span>";
                            } else if (distVal < 110) {
                                proximityStatus = "<span style='color: #22c55e; font-size: 18px; font-weight: 800;' class='animated pulse infinite'><i class='fa fa-map-marker'></i> MECHANIC IS NEAR YOU (100m away)</span>";
                            } else if (distVal < 210) {
                                proximityStatus = "<span style='color: #22c55e; font-weight: 800;'><i class='fa fa-map-marker'></i> MECHANIC IS NEAR YOU (200m away)</span>";
                            } else if (distVal < 510) {
                                proximityStatus = "<span style='color: #f59e0b; font-weight: bold;'><i class='fa fa-hourglass-start'></i> ARRIVING SOON (500m away)</span>";
                            } else if (distVal < 1010) {
                                proximityStatus = "<span style='color: #f59e0b; font-weight: bold;'><i class='fa fa-truck'></i> ON THE WAY (1km away)</span>";
                            } else {
                                proximityStatus = `<i class='fa fa-truck'></i> Mechanic is on the way (${distKm.toFixed(2)} km)`;
                            }
                            
                            document.getElementById('tracking-status').innerHTML = `${proximityStatus}<br><small class='text-muted'>Live updates every 5s</small>`;
                        }
 else {
                            document.getElementById('tracking-status').innerHTML = `<i class='fa fa-spinner fa-spin'></i> Searching for mechanic's signal...`;
                        }
                    }
                })
                .catch(error => console.error('Error fetching mechanic location:', error));
        }

        <?php if($status == 'On The Way' || $status == 'Approved'): ?>
        updateMechanicLocation();
        setInterval(updateMechanicLocation, 5000); // Update every 5 seconds for smoother demo
        <?php endif; ?>
        <?php endif; ?>
    </script>
</body>
</html>
