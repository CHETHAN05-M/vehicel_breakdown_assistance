<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
include('includes/dbconnection.php');

// Clear any existing session/cookies when visiting register page
// This prevents 'auto-login as old user' when redirected to login page after registration
if(isset($_SESSION['userid']) || isset($_COOKIE['user_email'])) {
    session_destroy();
    setcookie("user_email", "", time() - 3600, "/");
    setcookie("user_password", "", time() - 3600, "/");
    session_start();
}

$error = "";
$success = "";

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fname = isset($_POST['fname']) ? trim($_POST['fname']) : '';
    $lname = isset($_POST['lname']) ? trim($_POST['lname']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $phone = isset($_POST['phone']) ? trim($_POST['phone']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';
    $cpassword = isset($_POST['cpassword']) ? $_POST['cpassword'] : '';

    // Validation
    if(empty($fname)) {
        $error = "First Name is required";
    } elseif(empty($lname)) {
        $error = "Last Name is required";
    } elseif(empty($email)) {
        $error = "Email is required";
    } elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format";
    } elseif(empty($phone)) {
        $error = "Phone Number is required";
    } elseif(strlen($phone) < 10) {
        $error = "Phone number must be at least 10 digits";
    } elseif(empty($password)) {
        $error = "Password is required";
    } elseif(strlen($password) < 6) {
        $error = "Password must be at least 6 characters";
    } elseif($password != $cpassword) {
        $error = "Passwords do not match";
    } else {
        // Check if email already exists
        $sql = "SELECT ID FROM tbluser WHERE Email=:email";
        $query = $dbh->prepare($sql);
        $query->bindParam(':email', $email, PDO::PARAM_STR);
        $query->execute();
        
        if($query->rowCount() > 0) {
            $error = "Email already registered";
        } else {
            // Register user
            $hashedPassword = md5($password);
            $sql = "INSERT INTO tbluser(FirstName, LastName, Email, PhoneNumber, Password) VALUES(:fname, :lname, :email, :phone, :password)";
            $query = $dbh->prepare($sql);
            $query->bindParam(':fname', $fname, PDO::PARAM_STR);
            $query->bindParam(':lname', $lname, PDO::PARAM_STR);
            $query->bindParam(':email', $email, PDO::PARAM_STR);
            $query->bindParam(':phone', $phone, PDO::PARAM_STR);
            $query->bindParam(':password', $hashedPassword, PDO::PARAM_STR);
            
            try {
                $query->execute();
                $userid = $dbh->lastInsertId();
                if($userid > 0) {
                    // Success - prevent auto-login of old user by ensuring cookies are gone
                    setcookie("user_email", "", time() - 3600, "/");
                    setcookie("user_password", "", time() - 3600, "/");
                    
                    $success = "✅ Registration Successful! Redirecting to login...";
                    echo "<script>alert('✅ Registration Successful!\\n\\nYour account has been created successfully.\\n\\nRedirecting to login page...'); window.location='user-login.php';</script>";
                    exit;
                } else {
                    $error = "Registration failed. Please try again";
                }
            } catch(Exception $e) {
                $error = "Database error: " . $e->getMessage();
            }
        }
    }
}
?>

<!DOCTYPE html>
<html class="no-js" lang="zxx">
<head>
    <title>NexGen Auto || User Registration</title>
    <!-- ============== All CSS ================ -->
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
        .btn-primary {
            background: #667eea;
            border: none;
            padding: 12px 30px;
            font-weight: 700;
            border-radius: 4px;
            transition: all 0.3s ease;
        }
        .btn-primary:hover {
            background: #5a67d8;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(90, 103, 216, 0.3);
        }
    </style>
</head>
<body>
    
    <?php include('includes/header.php');?>

    <!-- page title area start -->
    <div class="page-title-area overlay">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="page-title">
                        <h2>Create Your Account</h2>
                    </div>
                    <div class="page-title-menu">
                        <ul>
                            <li><a href="index.php">Home</a> <span> / </span> </li>
                            <li><a href="#">Join NexGen Auto</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- page title area end -->

    <div class="section-padding">
        <div class="container">
            <div class="row">
                <div class="col-md-6 col-md-offset-3">
                    
                    <div class="track-box">
                        <h3 class="text-center mb-4">Registration</h3>
                        
                        <!-- AI Accessibility Promo -->
                        <div class="alert alert-info" style="background: linear-gradient(135deg, #f0f7ff 0%, #e0e7ff 100%); border: 1px solid #c7d2fe; color: #1e1b4b; padding: 15px; border-radius: 8px; margin-bottom: 25px;">
                            <div class="d-flex align-items-center">
                                <div style="font-size: 24px; margin-right: 15px; color: #667eea;">
                                    <i class="fa fa-magic"></i>
                                </div>
                                <div>
                                    <strong style="display: block; font-size: 16px;">Enjoy AI Accessibility</strong>
                                    <span style="font-size: 13px;">Register today to unlock **Instant AI Mechanic Prediction** and automatic booking assignment for faster roadside assistance!</span>
                                </div>
                            </div>
                        </div>

                        <p class="text-center text-muted">Join our community for 24/7 AI-powered assistance.</p>
                        <hr>
                        
                        <?php if($error): ?>
                            <div class="alert alert-danger"><?php echo htmlentities($error); ?></div>
                        <?php endif; ?>
                        
                        <?php if($success): ?>
                            <div class="alert alert-success"><?php echo htmlentities($success); ?></div>
                        <?php endif; ?>

                        <form method="post">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>First Name</label>
                                        <input type="text" name="fname" class="form-control" placeholder="John" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Last Name</label>
                                        <input type="text" name="lname" class="form-control" placeholder="Doe" required>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label>Email Address</label>
                                <input type="email" name="email" class="form-control" placeholder="john@example.com" required>
                            </div>

                            <div class="form-group">
                                <label>Phone Number</label>
                                <input type="text" name="phone" class="form-control" placeholder="e.g. 9876543210" required>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Password</label>
                                        <input type="password" name="password" class="form-control" placeholder="Min 6 chars" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Confirm Password</label>
                                        <input type="password" name="cpassword" class="form-control" required>
                                    </div>
                                </div>
                            </div>

                            <div class="text-center mt-3">
                                <button type="submit" name="register" class="btn btn-primary btn-lg btn-block">Create Account</button>
                            </div>
                            
                            <div class="text-center mt-4">
                                <p>Already have an account? <a href="user-login.php" style="color: #667eea; font-weight: 600;">Login here</a></p>
                                <a href="index.php" class="text-muted"><i class="fa fa-arrow-left"></i> Back to Home</a>
                            </div>
                        </form>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <?php include('includes/footer.php');?>

    <!-- ============== All JS ================ -->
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
</body>
</html>
