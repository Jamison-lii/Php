<?php
session_start();

// Unset all session variables
$_SESSION = [];

// Destroy the session
session_destroy();

// Redirect to login page (you can choose staff login by default)
header("Location: login.php?role=staff");
exit();
