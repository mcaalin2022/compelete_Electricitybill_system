<?php
session_start();
require_once "../includes/config.php";
require_once "../includes/functions.php";
check_admin_login();

if (isset($_POST['update_settings'])) {
    $price = $_POST['unit_price'];
    $fee = $_POST['late_fee'];

    mysqli_query($conn, "UPDATE settings SET setting_value = '$price' WHERE setting_name = 'unit_price'");
    mysqli_query($conn, "UPDATE settings SET setting_value = '$fee' WHERE setting_name = 'late_fee_percentage'");
    $msg = "Settings updated!";
}

$unit_price = get_current_unit_price();
$late_fee_res = mysqli_query($conn, "SELECT setting_value FROM settings WHERE setting_name = 'late_fee_percentage'");
$late_fee = mysqli_fetch_assoc($late_fee_res)['setting_value'];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Settings</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <?php include "../includes/admin_header.php"; ?>
    <div class="main-content">
        <h2>Settings</h2>
        <?php if (isset($msg))
            echo "<div class='alert alert-success'>$msg</div>"; ?>

        <div class="card p-4 shadow-sm" style="max-width: 500px;">
            <form method="post">
                <div class="mb-3">
                    <label class="form-label">Unit Price ($)</label>
                    <input type="number" step="0.01" name="unit_price" class="form-control"
                        value="<?php echo $unit_price; ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">Late Fee Percentage (%)</label>
                    <input type="number" step="0.01" name="late_fee" class="form-control"
                        value="<?php echo $late_fee; ?>">
                </div>
                <button type="submit" name="update_settings" class="btn btn-primary">Save Changes</button>
            </form>
        </div>
    </div>
</body>

</html>