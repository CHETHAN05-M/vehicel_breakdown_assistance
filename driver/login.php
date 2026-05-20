<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
include('includes/dbconnection.php');

// Auto-login if user has valid session or cookies
if(!empty($_SESSION['vamsid'])) {
    header('location:dashboard.php');
    exit;
}

// Auto-login using cookies if "Remember Me" was checked
if(isset($_COOKIE["user_login"]) && isset($_COOKIE["userpassword"])) {
    $did = $_COOKIE["user_login"];
    $password = md5($_COOKIE["userpassword"]);
    $sql = "SELECT ID, DriverID FROM tbldriver WHERE DriverID=:did and Password=:password";
    $query = $dbh->prepare($sql);
    $query->bindParam(':did', $did, PDO::PARAM_STR);
    $query->bindParam(':password', $password, PDO::PARAM_STR);
    $query->execute();
    $results = $query->fetchAll(PDO::FETCH_OBJ);
    if($query->rowCount() > 0) {
        foreach ($results as $result) {
            $_SESSION['vamsid'] = $result->ID;
            $_SESSION['vamsdid'] = $result->DriverID;
        }
        $_SESSION['login'] = $did;
        header('location:dashboard.php');
        exit;
    }
}

if(isset($_POST['login'])) 
  {
    $did=trim($_POST['did']);
    $password=md5(trim($_POST['password']));
    $sql ="SELECT ID, DriverID FROM tbldriver WHERE DriverID=:did and Password=:password";
    $query=$dbh->prepare($sql);
    $query->bindParam(':did',$did,PDO::PARAM_STR);
$query-> bindParam(':password', $password, PDO::PARAM_STR);
    $query-> execute();
    $results=$query->fetchAll(PDO::FETCH_OBJ);
    if($query->rowCount() > 0)
{
foreach ($results as $result) {
$_SESSION['vamsid']=$result->ID;
$_SESSION['vamsdid']=$result->DriverID;

}
$_SESSION['login']=$_POST['did'];
echo "<script type='text/javascript'> document.location ='dashboard.php'; </script>";
} else{
echo "<script>alert('Invalid Details');</script>";
}
}

?>
<!doctype html>
<html lang="en">
<head>
    <title>NexGen Auto || Partner Login</title>
    <!-- ============== All CSS ================ -->
    <link rel="stylesheet" href="../css1/normalize.css">
    <link rel="stylesheet" href="../css1/animate.css">
    <link rel="stylesheet" href="../css1/bootstrap.min.css">
    <link rel="stylesheet" href="../css1/meanmenu.min.css">
    <link rel="stylesheet" href="../css1/font-awesome.min.css">
    <link rel="stylesheet" href="../css1/icofont.css">
    <link rel="stylesheet" href="../css1/main.css">
    <link rel="stylesheet" href="../style.css">
    <link rel="stylesheet" href="../css1/responsive.css">

    <style>
        body {
            background: #f4f7f6;
            font-family: 'Inter', sans-serif;
        }
        .auth-main {
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        }
        .track-box {
            background: #fff;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 400px;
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
        .ai-badge {
            background: linear-gradient(135deg, #48bb78 0%, #38a169 100%);
            color: #fff;
            padding: 4px 12px;
            border-radius: 50px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            display: inline-block;
            margin-bottom: 15px;
        }
    </style>
</head>

<body>
    <div class="auth-main">
        <div class="track-box">
            <div class="text-center">
                <div class="ai-badge">NexGen Partner</div>
                <h3 class="mb-4">Specialist Portal</h3>
                
                <!-- Welcome Message -->
                <div style="background: rgba(72, 187, 120, 0.05); border: 1px solid rgba(72, 187, 120, 0.1); padding: 10px; border-radius: 8px; margin-bottom: 25px; font-size: 12px; color: #38a169;">
                    <i class="fa fa-wrench"></i> Ready for AI-assigned missions?
                </div>
            </div>

            <form class="form-auth-small" action="" method="post">
                <div class="form-group">
                    <label class="control-label">Identity Number</label>
                    <input type="text" class="form-control" placeholder="Enter your ID" required="true" name="did" value="" >
                </div>
                <div class="form-group">
                    <label class="control-label">Security Key</label>
                    <input type="password" class="form-control" placeholder="Enter Password" name="password" required="true" value="">
                </div>
                
                <button type="submit" class="btn btn-primary btn-lg btn-block" name="login">LOGIN TO DASHBOARD</button>
                
                <div class="text-center mt-4">
                    <span class="helper-text"><i class="fa fa-lock"></i> <a href="forgot-password.php" style="color: #667eea;">Forgot password?</a></span>
                    <div class="mt-2">
                        <a href="../index.php" class="text-muted"><i class="fa fa-arrow-left"></i> Back to Home</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
