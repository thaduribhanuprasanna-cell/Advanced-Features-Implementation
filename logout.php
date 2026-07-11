<?php
session_start();

// Remove all session variables
$_SESSION = array();

// Destroy the session
session_destroy();

// Redirect to Login Page
header("Location: login.php");
exit();
?>