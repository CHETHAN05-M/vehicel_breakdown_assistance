<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');
if (strlen($_SESSION['vamsid']==0)) {
  header('location:logout.php');
  } else{



  ?>
<!DOCTYPE html>
<html lang="en">
<head>
<title>Vehicle Break Down Assistance Management System: Dashboard</title>

<link rel="stylesheet" href="../assets/vendor/themify-icons/themify-icons.css">
<link rel="stylesheet" href="../assets/vendor/fontawesome/css/font-awesome.min.css">

<link rel="stylesheet" href="../assets/vendor/charts-c3/plugin.css"/>
<link rel="stylesheet" href="../assets/vendor/jvectormap/jquery-jvectormap-2.0.3.css"/>
<link rel="stylesheet" href="../assets/css/main.css" type="text/css">
</head>
<body class="theme-indigo">

<?php include_once('includes/header.php');?>

<div class="main_content" id="main-content">

    <?php include_once('includes/sidebar.php');?>

    

    <div class="page">
        <nav class="navbar navbar-expand-lg navbar-light bg-light">
            <a class="navbar-brand" href="dashboard.php">Dashboard</a>
        </nav>
        <div class="container-fluid">
            <div class="row clearfix">
                <div class="col-lg-3 col-md-6 col-sm-12">
                    <div class="card widget_2 big_icon traffic">
                        <div class="body">
                            <?php 
                         $did=$_SESSION['vamsdid'];
$sql ="SELECT * from  tblbook where Status='Approved' && AssignTo=:did ";
$query = $dbh -> prepare($sql);
$query-> bindParam(':did', $did, PDO::PARAM_STR);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);
$totnewrequest=$query->rowCount();
?>
                            <h6 style="color: red;">Total New Request</h6>
                            <h2><?php echo htmlentities($totnewrequest);?></h2>
                            <a href="new-request.php"><small> View Detail</small></a>
                          
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-12">
                    <div class="card widget_2 big_icon sales">
                        <div class="body">
                             <?php 
                         $did=$_SESSION['vamsdid'];
$sql ="SELECT * from  tblbook where Status='On The Way' && AssignTo=:did ";
$query = $dbh -> prepare($sql);
$query-> bindParam(':did', $did, PDO::PARAM_STR);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);
$tototwrequest=$query->rowCount();
?>
                            <h6 style="color: orange;">Inprogress Request</h6>
                           <h2><?php echo htmlentities($tototwrequest);?></h2>
                            <a href="ontheway.php"><small> View Detail</small></a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-12">
                    <div class="card widget_2 big_icon email">
                        <div class="body">
                            <?php 
                         $did=$_SESSION['vamsdid'];
$sql ="SELECT * from  tblbook where Status='Completed' && AssignTo=:did ";
$query = $dbh -> prepare($sql);
$query-> bindParam(':did', $did, PDO::PARAM_STR);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);
$totcomprequest=$query->rowCount();
?>
                            <h6 style="color: green;">Completed Request</h6>
                           
                            <h2><?php echo htmlentities($totcomprequest);?></h2>
                            <a href="completed.php"><small> View Detail</small></a>
                        </div>
                    </div>
                </div>
             
            </div>
        </div>
    </div>    
</div>

<!-- Core -->
<script src="../assets/bundles/libscripts.bundle.js"></script>
<script src="../assets/bundles/vendorscripts.bundle.js"></script>

<script src="../assets/bundles/c3.bundle.js"></script>
<script src="../assets/bundles/jvectormap.bundle.js"></script> <!-- JVectorMap Plugin Js -->

<script src="../assets/js/theme.js"></script>
<script src="../assets/js/pages/index.js"></script>
<script src="../assets/js/pages/todo-js.js"></script>

<script>
    // Real-time location tracking for mechanics
    function updateLocation() {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(function(position) {
                const lat = position.coords.latitude;
                const lng = position.coords.longitude;
                
                // Send location to server
                fetch('update-location.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: `lat=${lat}&lng=${lng}`
                })
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'success') {
                        console.log("Location updated successfully");
                    }
                })
                .catch(error => console.error('Error updating location:', error));
            }, function(error) {
                console.error("Geolocation error:", error.message);
            });
        }
    }

    // Start tracking if there are active "Approved" or "On The Way" requests
    <?php if(($totnewrequest > 0) || ($tototwrequest > 0)): ?>
        // Update immediately on load
        updateLocation();
        // Then update every 15 seconds
        setInterval(updateLocation, 15000);
        console.log("Real-time tracking started...");
    <?php endif; ?>
</script>
</body>
</html><?php } ?>
