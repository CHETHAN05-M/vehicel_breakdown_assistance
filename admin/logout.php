<?php
session_start();
// Clear cookies to prevent auto-login loop
if (isset($_COOKIE['user_login'])) {
    setcookie('user_login', '', time() - 3600, '/');
    setcookie('user_login', '', time() - 3600); // Clear for current path too
}
if (isset($_COOKIE['userpassword'])) {
    setcookie('userpassword', '', time() - 3600, '/');
    setcookie('userpassword', '', time() - 3600); // Clear for current path too
}

session_unset();
session_destroy();
header('location:login.php');

?>