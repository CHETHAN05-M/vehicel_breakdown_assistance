<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');

// Auto-login if user has valid session or cookies
if(!empty($_SESSION['vamsaid'])) {
    header('location:dashboard.php');
    exit;
}

// Auto-login using cookies if "Remember Me" was checked
if(isset($_COOKIE["user_login"]) && isset($_COOKIE["userpassword"])) {
    $username = $_COOKIE["user_login"];
    $password = $_COOKIE["userpassword"]; // Password in cookie is already hashed or plain, use as stored
    
    // Note: Storing passwords in cookies (even hashed) is not best practice, but maintaining existing logic style
    // If the cookie stores the raw password (bad practice), we need to hash it.
    // If the cookie stores the hashed password (better), we compare directly.
    // Based on line 52: setcookie("userpassword",$_POST["password"]...), it stores the PLAIN password.
    // So we MUST hash it here to compare with DB.
    $hashedPassword = md5($password);
    
    $sql = "SELECT ID FROM tbladmin WHERE UserName=:username and Password=:password";
    $query = $dbh->prepare($sql);
    $query->bindParam(':username', $username, PDO::PARAM_STR);
    $query->bindParam(':password', $hashedPassword, PDO::PARAM_STR);
    $query->execute();
    $results = $query->fetchAll(PDO::FETCH_OBJ);
    if($query->rowCount() > 0) {
        foreach ($results as $result) {
            $_SESSION['vamsaid'] = $result->ID;
        }
        $_SESSION['login'] = $username;
        header('location:dashboard.php');
        exit;
    }
}

if(isset($_POST['login'])) 
  {
    $username=$_POST['username'];
    $password=md5($_POST['password']);
    $sql ="SELECT ID FROM tbladmin WHERE UserName=:username and Password=:password";
    $query=$dbh->prepare($sql);
    $query-> bindParam(':username', $username, PDO::PARAM_STR);
$query-> bindParam(':password', $password, PDO::PARAM_STR);
    $query-> execute();
    $results=$query->fetchAll(PDO::FETCH_OBJ);
    if($query->rowCount() > 0)
{
foreach ($results as $result) {
$_SESSION['vamsaid']=$result->ID;
}

  if(!empty($_POST["remember"])) {
//COOKIES for username
setcookie ("user_login",$_POST["username"],time()+ (10 * 365 * 24 * 60 * 60));
//COOKIES for password
setcookie ("userpassword",$_POST["password"],time()+ (10 * 365 * 24 * 60 * 60));
} else {
if(isset($_COOKIE["user_login"])) {
setcookie ("user_login","");
if(isset($_COOKIE["userpassword"])) {
setcookie ("userpassword","");
        }
      }
}
$_SESSION['login']=$_POST['username'];
echo "<script type='text/javascript'> document.location ='dashboard.php'; </script>";
} else{
echo "<script>alert('Invalid Details');</script>";
}
}

?>
<!doctype html>
<html lang="en">
<head>
    <title>NexGen Auto || Admin Login</title>
    <!-- ============== All CSS ================ -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css1/normalize.css">
    <link rel="stylesheet" href="../css1/animate.css">
    <link rel="stylesheet" href="../css1/bootstrap.min.css">
    <link rel="stylesheet" href="../css1/meanmenu.min.css">
    <link rel="stylesheet" href="../css1/font-awesome.min.css">
    <link rel="stylesheet" href="../css1/icofont.css">
    <link rel="stylesheet" href="../css1/main.css">
    <link rel="stylesheet" href="../style.css">
    <link rel="stylesheet" href="../css1/responsive.css">
    
    <!-- Fix for trailing slash pathing issues -->
    <script>
        if(window.location.pathname.endsWith('/')) {
            window.location.href = window.location.href.replace(/\/$/, "");
        }
    </script>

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
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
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
                <div class="ai-badge">NexGen AI Admin</div>
                <h3 class="mb-4">Internal Access</h3>
                
                <!-- AI Status Indicator -->
                <div style="background: rgba(102, 126, 234, 0.05); border: 1px solid rgba(102, 126, 234, 0.1); padding: 10px; border-radius: 8px; margin-bottom: 25px; font-size: 12px; color: #667eea;">
                    <i class="fa fa-shield"></i> Secure AI Coordinator Portal
                </div>
            </div>

            <form class="form-auth-small" action="" method="post">
                <div class="form-group">
                    <label class="control-label">Administrator ID</label>
                    <input type="text" class="form-control" placeholder="Enter Username" required="true" name="username" value="<?php if(isset($_COOKIE["user_login"])) { echo $_COOKIE["user_login"]; } ?>" >
                </div>
                <div class="form-group">
                    <label class="control-label">Security Key</label>
                    <input type="password" class="form-control" placeholder="Enter Password" name="password" required="true" value="<?php if(isset($_COOKIE["userpassword"])) { echo $_COOKIE["userpassword"]; } ?>">
                </div>
                <div class="form-group clearfix">
                    <label class="fancy-checkbox pull-left">
                        <input type="checkbox" id="remember" name="remember" <?php if(isset($_COOKIE["user_login"])) { ?> checked <?php } ?>>
                        <span style="font-size: 13px; color: #666;"> Keep me logged in</span>
                    </label>								
                </div>
                <button type="submit" class="btn btn-primary btn-lg btn-block" name="login">AUTHENTICATE</button>
                
                <div class="text-center mt-4">
                    <span class="helper-text"><i class="fa fa-lock"></i> <a href="forgot-password.php" style="color: #667eea;">Recovery Options</a></span>
                    <div class="mt-2">
                        <a href="../index.php" class="text-muted"><i class="fa fa-arrow-left"></i> Public Home</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
