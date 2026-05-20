<?php
session_start();
error_reporting(0);

// Clear session
$_SESSION = array();

// Clear cookies
// Clear cookies for root path
if(isset($_COOKIE["user_email"])) {
    setcookie("user_email", "", time() - 3600, "/");
}
if(isset($_COOKIE["user_password"])) {
    setcookie("user_password", "", time() - 3600, "/");
}
// Clear cookies for current path (just in case)
setcookie("user_email", "", time() - 3600);
setcookie("user_password", "", time() - 3600);

// Destroy session
session_destroy();

// Redirect to login with logout flag
header('location:../user-login.php?logout=1');
exit;
?>
