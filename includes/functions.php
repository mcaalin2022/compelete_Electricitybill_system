<?php
require_once 'config.php';

// Function to sanitize user inputs
function sanitize_input($data)
{
    global $conn;
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return mysqli_real_escape_string($conn, $data);
}

// Function to get current unit price
function get_current_unit_price()
{
    global $conn;
    $sql = "SELECT setting_value FROM settings WHERE setting_name = 'unit_price'";
    $result = mysqli_query($conn, $sql);
    if ($row = mysqli_fetch_assoc($result)) {
        return floatval($row['setting_value']);
    }
    return 0.00;
}

// Function to calculate bill amount
function calculate_bill($units, $unit_price, $rate_multiplier)
{
    return $units * $unit_price * $rate_multiplier;
}

// Function to check if user is logged in
function check_login()
{
    if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
        header("location: ../login.php");
        exit;
    }
}

// Function to check if admin is logged in
function check_admin_login()
{
    if (!isset($_SESSION["admin_loggedin"]) || $_SESSION["admin_loggedin"] !== true) {
        header("location: ../admin_login.php");
        exit;
    }
}
?>