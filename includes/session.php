<?php
session_start();

// Set session timeout duration (30 minutes)
$timeout_duration = 1800;

if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity']) > $timeout_duration) {
    // Last request was more than 30 minutes ago
    session_unset();     // unset $_SESSION variable for the run-time
    session_destroy();   // destroy session data in storage
    header("Location: /login.php"); // Redirect to login page
    exit;
}

$_SESSION['last_activity'] = time(); // update last activity time stamp
?>