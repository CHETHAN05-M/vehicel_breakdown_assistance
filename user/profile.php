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

$success = "";
$error = "";

if(isset($_POST['update'])) {
    $fname = trim($_POST['fname']);
    $lname = trim($_POST['lname']);
    $phone = trim($_POST['phone']);
    
    if(empty($fname)) {
        $error = "First name is required";
    } elseif(empty($lname)) {
        $error = "Last name is required";
    } elseif(empty($phone)) {
        $error = "Phone number is required";
    } else {
        $sql = "UPDATE tbluser SET FirstName=:fname, LastName=:lname, PhoneNumber=:phone WHERE ID=:userid";
        $query = $dbh->prepare($sql);
        $query->bindParam(':fname', $fname, PDO::PARAM_STR);
        $query->bindParam(':lname', $lname, PDO::PARAM_STR);
        $query->bindParam(':phone', $phone, PDO::PARAM_STR);
        $query->bindParam(':userid', $userid, PDO::PARAM_INT);
        if($query->execute()) {
            $success = "Profile updated successfully";
            // Refresh user data
            $sql = "SELECT * FROM tbluser WHERE ID=:userid";
            $query = $dbh->prepare($sql);
            $query->bindParam(':userid', $userid, PDO::PARAM_INT);
            $query->execute();
            $userresult = $query->fetch(PDO::FETCH_OBJ);
        } else {
            $error = "Failed to update profile";
        }
    }
}

if(isset($_POST['changepass'])) {
    $oldpass = md5($_POST['oldpass']);
    $newpass = $_POST['newpass'];
    $cpass = $_POST['cpass'];
    
    if($oldpass != $userresult->Password) {
        $error = "Old password is incorrect";
    } elseif(empty($newpass)) {
        $error = "New password is required";
    } elseif(strlen($newpass) < 6) {
        $error = "Password must be at least 6 characters";
    } elseif($newpass != $cpass) {
        $error = "Passwords do not match";
    } else {
        $hashedpass = md5($newpass);
        $sql = "UPDATE tbluser SET Password=:password WHERE ID=:userid";
        $query = $dbh->prepare($sql);
        $query->bindParam(':password', $hashedpass, PDO::PARAM_STR);
        $query->bindParam(':userid', $userid, PDO::PARAM_INT);
        if($query->execute()) {
            $success = "Password changed successfully";
            $_SESSION = array();
            setcookie("user_email", "", time() - 3600);
            setcookie("user_password", "", time() - 3600);
            session_destroy();
            echo "<script>alert('Password changed. Please login again.'); window.location='../user-login.php';</script>";
        } else {
            $error = "Failed to change password";
        }
    }
}
?>
<!DOCTYPE html>
<html class="no-js" lang="zxx">
<head>
    <title>VBAMS || User Profile</title>
    <link rel="stylesheet" href="../css1/bootstrap.min.css">
    <link rel="stylesheet" href="../css1/font-awesome.min.css">
    <link rel="stylesheet" href="../css1/main.css">
    <style>
        .profile-container {
            max-width: 800px;
            margin: 50px auto;
            padding: 30px;
            background: white;
            border-radius: 5px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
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
        .tab-content {
            display: none;
        }
        .tab-content.active {
            display: block;
        }
        .nav-tabs li a {
            cursor: pointer;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="profile-container">
            <div class="row mb-3">
                <div class="col-md-8">
                    <h2>My Profile</h2>
                </div>
                <div class="col-md-4 text-right">
                    <a href="dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
                </div>
            </div>

            <?php if($error): ?>
                <div class="error-message"><?php echo htmlentities($error); ?></div>
            <?php endif; ?>
            
            <?php if($success): ?>
                <div class="success-message"><?php echo htmlentities($success); ?></div>
            <?php endif; ?>

            <!-- Tabs -->
            <ul class="nav nav-tabs" role="tablist">
                <li role="presentation" class="active">
                    <a href="#profile" aria-controls="profile" role="tab" data-toggle="tab">Edit Profile</a>
                </li>
                <li role="presentation">
                    <a href="#changepass" aria-controls="changepass" role="tab" data-toggle="tab">Change Password</a>
                </li>
            </ul>

            <div class="tab-content">
                <!-- Edit Profile Tab -->
                <div role="tabpanel" class="tab-pane active" id="profile">
                    <form method="post" action="">
                        <div class="form-group mt-3">
                            <label>First Name</label>
                            <input type="text" class="form-control" name="fname" value="<?php echo htmlentities($userresult->FirstName); ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Last Name</label>
                            <input type="text" class="form-control" name="lname" value="<?php echo htmlentities($userresult->LastName); ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" class="form-control" value="<?php echo htmlentities($userresult->Email); ?>" readonly>
                        </div>
                        <div class="form-group">
                            <label>Phone Number</label>
                            <input type="text" class="form-control" name="phone" value="<?php echo htmlentities($userresult->PhoneNumber); ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Member Since</label>
                            <input type="text" class="form-control" value="<?php echo htmlentities($userresult->RegistrationDate); ?>" readonly>
                        </div>
                        <button type="submit" name="update" class="btn btn-primary">Update Profile</button>
                    </form>
                </div>

                <!-- Change Password Tab -->
                <div role="tabpanel" class="tab-pane" id="changepass">
                    <form method="post" action="">
                        <div class="form-group mt-3">
                            <label>Current Password</label>
                            <input type="password" class="form-control" name="oldpass" placeholder="Enter current password" required>
                        </div>
                        <div class="form-group">
                            <label>New Password</label>
                            <input type="password" class="form-control" name="newpass" placeholder="Enter new password (min 6 characters)" required>
                        </div>
                        <div class="form-group">
                            <label>Confirm Password</label>
                            <input type="password" class="form-control" name="cpass" placeholder="Confirm new password" required>
                        </div>
                        <button type="submit" name="changepass" class="btn btn-primary">Change Password</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="../js/vendor/jquery-1.12.0.min.js"></script>
    <script src="../js/bootstrap.min.js"></script>
</body>
</html>
