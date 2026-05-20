<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
include('includes/dbconnection.php');

// Auto-login if user has valid session
if(!empty($_SESSION['userid'])) {
    header('location:index.php');
    exit;
}

// Auto-login using cookies if "Remember Me" was checked
// Auto-login block removed to allow switching users. 
// "Remember Me" cookies will now only pre-fill the login form below.
/*
if(!isset($_GET['logout']) && isset($_COOKIE["user_email"]) && isset($_COOKIE["user_password"])) {
    $email = $_COOKIE["user_email"];
    $password = md5($_COOKIE["user_password"]);
    $sql = "SELECT ID FROM tbluser WHERE Email=:email and Password=:password";
    $query = $dbh->prepare($sql);
    $query->bindParam(':email', $email, PDO::PARAM_STR);
    $query->bindParam(':password', $password, PDO::PARAM_STR);
    $query->execute();
    $results = $query->fetchAll(PDO::FETCH_OBJ);
    if($query->rowCount() > 0) {
        foreach ($results as $result) {
            $_SESSION['userid'] = $result->ID;
        }
        $_SESSION['useremail'] = $email;
        $_SESSION['login_message'] = "✅ You are logged in successfully!";
        header('location:index.php');
        exit;
    }
}
*/

$error = "";

if(isset($_POST['login'])) {
    $email = trim($_POST['email']);
    $password = md5($_POST['password']);
    
    $sql = "SELECT ID, FirstName, LastName FROM tbluser WHERE Email=:email and Password=:password";
    $query = $dbh->prepare($sql);
    $query->bindParam(':email', $email, PDO::PARAM_STR);
    $query->bindParam(':password', $password, PDO::PARAM_STR);
    $query->execute();
    $results = $query->fetchAll(PDO::FETCH_OBJ);
    
    if($query->rowCount() > 0) {
        foreach ($results as $result) {
            $_SESSION['userid'] = $result->ID;
            $_SESSION['username'] = $result->FirstName . " " . $result->LastName;
            $_SESSION['useremail'] = $email;
        }
        
        if(!empty($_POST["remember"])) {
            // Set cookies with explicit ROOT path to ensure they can be deleted from anywhere
            setcookie("user_email", $email, time() + (10 * 365 * 24 * 60 * 60), "/");
            setcookie("user_password", $_POST['password'], time() + (10 * 365 * 24 * 60 * 60), "/");
        }
        
        $_SESSION['login_message'] = "✅ You are logged in successfully!";
        echo "<script>alert('✅ Login Successful!\\n\\nWelcome " . htmlentities($result->FirstName) . "!'); window.location='index.php';</script>";
    } else {
        $error = "Invalid email or password";
    }
}
?>
<!DOCTYPE html>
<html class="no-js" lang="zxx">
<head>
    <title>NexGen Auto || User Login</title>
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
        .fancy-checkbox span {
            font-size: 14px;
            color: #666;
            cursor: pointer;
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
                        <h2>User Login</h2>
                    </div>
                    <div class="page-title-menu">
                        <ul>
                            <li><a href="index.php">Home</a> <span> / </span> </li>
                            <li><a href="#">Login</a></li>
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
                <div class="col-md-4 col-md-offset-4">
                    
                    <div class="track-box">
                        <h3 class="text-center mb-4">Welcome Back</h3>

                        <!-- AI Welcome Hint -->
                        <div class="alert alert-info" style="background: linear-gradient(135deg, #f0f7ff 0%, #e0e7ff 100%); border: 1px solid #c7d2fe; color: #1e1b4b; padding: 15px; border-radius: 8px; margin-bottom: 25px;">
                            <div class="d-flex align-items-center">
                                <div style="font-size: 24px; margin-right: 15px; color: #667eea;">
                                    <i class="fa fa-magic"></i>
                                </div>
                                <div>
                                    <strong style="display: block; font-size: 16px;">Step into AI Assistance</strong>
                                    <span style="font-size: 13px;">Login to access your AI-powered dashboard and manage your automated mechanic assignments.</span>
                                </div>
                            </div>
                        </div>

                        <p class="text-center text-muted">Login to access your dashboard and requests.</p>
                        <hr>
                        
                        <?php if($error): ?>
                            <div class="alert alert-danger text-center"><?php echo htmlentities($error); ?></div>
                        <?php endif; ?>

                        <form method="post">
                            <div class="form-group">
                                <label>Email Address</label>
                                <input type="email" name="email" class="form-control" placeholder="Email Address" required="true" value="<?php if(isset($_COOKIE["user_email"])) { echo $_COOKIE["user_email"]; } ?>">
                            </div>
                            
                            <div class="form-group">
                                <label>Password</label>
                                <input type="password" name="password" class="form-control" placeholder="Password" required="true">
                            </div>
                            
                            <div class="form-group clearfix">
                                <label class="fancy-checkbox pull-left">
                                    <input type="checkbox" name="remember" <?php if(isset($_COOKIE["user_email"])) { echo "checked"; } ?>>
                                    <span> Remember me</span>
                                </label>								
                            </div>
                            
                            <div class="text-center mt-3">
                                <button type="submit" name="login" class="btn btn-primary btn-lg btn-block">LOGIN</button>
                            </div>
                            
                            <div class="text-center mt-4">
                                <p>Don't have an account? <a href="user-register.php" style="color: #667eea; font-weight: 600;">Register here</a></p>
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
