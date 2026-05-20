<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');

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

// Fetch user bookings
$sql = "SELECT * FROM tblbook WHERE UserID=:userid ORDER BY ID DESC";
$query = $dbh->prepare($sql);
$query->bindParam(':userid', $userid, PDO::PARAM_INT);
$query->execute();
$bookings = $query->fetchAll(PDO::FETCH_OBJ);
?>
<!DOCTYPE html>
<html class="no-js" lang="zxx">
<head>
    <title>VBAMS || User Dashboard</title>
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
    <style>
        .dashboard-stat-box {
            background: #fff;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 3px solid #667eea;
        }
        .dashboard-stat-number {
            font-size: 36px;
            font-weight: 700;
            color: #333;
            margin-bottom: 5px;
        }
        .dashboard-stat-label {
            color: #777;
            text-transform: uppercase;
            font-size: 14px;
            letter-spacing: 1px;
        }
        .booking-table th {
            background-color: #f8f9fa;
        }
        .status-badge {
            padding: 5px 10px;
            border-radius: 4px;
            color: #fff;
            font-size: 12px;
            font-weight: 600;
        }
        .status-pending { background-color: #ffc107; color: #333; }
        .status-approved { background-color: #17a2b8; }
        .status-on-way { background-color: #007bff; }
        .status-completed { background-color: #28a745; }
        .status-rejected { background-color: #dc3545; }
    </style>
</head>
<body>

    <?php include('../includes/header.php');?>

    <!-- page title area start -->
    <div class="page-title-area overlay">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <!-- page title start -->
                    <div class="page-title">
                        <h2>User Dashboard</h2>
                    </div>
                    <!-- page title end -->
                    <!-- page title menu start -->
                    <div class="page-title-menu">
                        <ul>
                            <li><a href="../index.php">Home</a> <span> / </span> </li>
                            <li><a href="#">Dashboard</a></li>
                        </ul>
                    </div>
                    <!-- page title menu end -->
                </div>
            </div>
        </div>
    </div>
    <!-- page title area end -->

    <!-- dashboard area start -->
    <div class="checkout-area section-padding">
        <div class="container">
            <!-- Welcome Section -->
            <div class="row mb-5">
                <div class="col-md-12">
                    <h3 class="mb-3">Welcome back, <span style="color: #667eea;"><?php echo htmlentities($userresult->FirstName . " " . $userresult->LastName); ?></span>!</h3>
                    
                    <?php if(isset($_GET['new_booking'])): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <strong>✅ Success!</strong> Your booking request (#<?php echo htmlentities($_GET['new_booking']); ?>) has been created successfully.
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <?php endif; ?>
                    
                    <!-- AI Prediction Call to Action -->
                    <div class="alert alert-info text-center" style="background-color: #e3f2fd; border-color: #b3e5fc; padding: 30px;">
                        <h4 style="color: #0c5460; margin-bottom: 15px;">Need Assistance? Try our AI Mechanic Provider!</h4>
                        <p style="margin-bottom: 20px;">Our new AI system can predict user problem and automatically assign the best mechanic for your specific issue.</p>
                        <a href="booking-request.php" class="btn btn-success btn-lg" style="background-color: #28a745; border-color: #28a745; padding: 12px 30px; font-size: 18px;">
                            <i class="fa fa-magic"></i> Launch AI Mechanic Prediction
                        </a>
                    </div>
                </div>
            </div>

            <!-- Stats Section -->
            <div class="row">
                <div class="col-md-3 col-sm-6">
                    <div class="dashboard-stat-box">
                        <div class="dashboard-stat-number"><?php echo count($bookings); ?></div>
                        <div class="dashboard-stat-label">Total Bookings</div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="dashboard-stat-box">
                        <div class="dashboard-stat-number"><?php 
                            $completed = 0;
                            foreach($bookings as $b) { if($b->Status == 'Completed') $completed++; }
                            echo $completed;
                        ?></div>
                        <div class="dashboard-stat-label">Completed</div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="dashboard-stat-box">
                        <div class="dashboard-stat-number"><?php 
                            $pending = 0;
                            foreach($bookings as $b) { if(empty($b->Status)) $pending++; }
                            echo $pending;
                        ?></div>
                        <div class="dashboard-stat-label">Pending</div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="dashboard-stat-box">
                        <div class="dashboard-stat-number"><?php 
                            $rejected = 0;
                            foreach($bookings as $b) { if($b->Status == 'Rejected') $rejected++; }
                            echo $rejected;
                        ?></div>
                        <div class="dashboard-stat-label">Rejected</div>
                    </div>
                </div>
            </div>

            <!-- Recent Bookings Section -->
            <div class="row">
                <div class="col-md-12">
                    <div class="d-flex justify-content-between align-items-center mt-4 mb-3">
                        <div class="section-small-title">
                            <h3>Your Booking History</h3>
                        </div>
                        <a href="booking-request.php" class="btn btn-primary btn-sm"><i class="fa fa-plus"></i> New Request</a>
                    </div>
                    
                    <div class="table-responsive">
                        <?php if(count($bookings) > 0): ?>
                        <table class="table table-hover table-bordered booking-table">
                            <thead class="thead-light">
                                <tr>
                                    <th># Booking ID</th>
                                    <th>Date & Time</th>
                                    <th>Location</th>
                                    <th>Vehicle & Problem</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($bookings as $booking): ?>
                                <tr>
                                    <td><strong><?php echo htmlentities($booking->BookingNumber); ?></strong></td>
                                    <td>
                                        <?php echo htmlentities($booking->PickupDate); ?><br>
                                        <small class="text-muted"><?php echo htmlentities($booking->PickupTime); ?></small>
                                    </td>
                                    <td>
                                        <strong>From:</strong> <?php echo htmlentities($booking->PickupLoc); ?><br>
                                        <small>To: <?php echo htmlentities($booking->Destination); ?></small>
                                    </td>
                                    <td>
                                        <span class="badge badge-info"><?php echo htmlentities($booking->VehicleType); ?></span><br>
                                        <small><?php echo substr(htmlentities($booking->ProblemDescription), 0, 30) . '...'; ?></small>
                                    </td>
                                    <td>
                                        <?php 
                                        $status = $booking->Status;
                                        if(empty($status)) {
                                            echo '<span class="status-badge status-pending">Pending</span>';
                                        } else {
                                            $class = 'status-pending';
                                            if($status == 'Approved') $class = 'status-approved';
                                            if($status == 'On The Way') $class = 'status-on-way';
                                            if($status == 'Completed') $class = 'status-completed';
                                            if($status == 'Rejected') $class = 'status-rejected';
                                            echo '<span class="status-badge ' . $class . '">' . htmlentities($status) . '</span>';
                                        }
                                        ?>
                                    </td>
                                    <td>
                                        <a href="booking-detail.php?id=<?php echo $booking->ID; ?>" class="btn btn-info btn-sm">Details</a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                        <?php else: ?>
                            <div class="alert alert-warning text-center p-5">
                                <h4>No bookings found yet!</h4>
                                <p>You haven't made any booking requests. Click below to start.</p>
                                <a href="booking-request.php" class="btn btn-primary">Make your first booking</a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- dashboard area end -->

    <?php include('../includes/footer.php');?>

    <!-- ============== All JS ================ -->
    <script src="../js/vendor/jquery-1.12.0.min.js"></script>
    <script src="../js/bootstrap.min.js"></script>
    <script src="../js/jquery.meanmenu.js"></script>
    <script src="../js/jquery.scrollUp.min.js"></script>
    <script src="../js/wow.min.js"></script>
    <script src="../js/owl.carousel.min.js"></script>
    <script src="../js/change-text.js"></script>
    <script src="../js/jquery.mb.YTPlayer.min.js"></script>
    <script src="../js/jquery.lettering.js"></script>
    <script src="../js/jquery.textillate.js"></script>
    <script src="../lib/js/jquery.nivo.slider.js"></script>
    <script src="../js/plugins.js"></script>
    <script src="../js/main.js"></script>
</body>
</html>
