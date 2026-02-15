<?php
session_start();
require_once "../includes/config.php";
require_once "../includes/functions.php";
check_login();

$customer_id = $_SESSION["id"];
$msg = "";

// Handle password update
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_profile'])) {
    $new_pass = trim($_POST['new_password']);
    if (!empty($new_pass)) {
        $sql = "UPDATE customers SET password = ? WHERE customer_id = ?";
        if ($stmt = mysqli_prepare($conn, $sql)) {
            mysqli_stmt_bind_param($stmt, "si", $new_pass, $customer_id);
            if (mysqli_stmt_execute($stmt)) {
                $msg = "Password updated successfully.";
            }
        }
    }
}

// Fetch details
$sql = "SELECT * FROM customers WHERE customer_id = ?";
$user = null;
if ($stmt = mysqli_prepare($conn, $sql)) {
    mysqli_stmt_bind_param($stmt, "i", $customer_id);
    mysqli_stmt_execute($stmt);
    $user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #0f172a;
            color: #f8fafc;
        }

        .card {
            background-color: #1e293b;
            border: 1px solid #334155;
            color: white;
        }

        .list-group-item {
            background-color: #1e293b;
            color: white;
            border-color: #334155;
        }
    </style>
</head>

<body>
    <?php include "../includes/customer_header.php"; ?>
    <div class="container pb-5">
        <div class="row">
            <div class="col-md-6">
                <div class="card mb-4">
                    <div class="card-header">
                        <h4>My Profile</h4>
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item"><strong>Customer Name:</strong>
                            <?php echo htmlspecialchars($user['customer_name']); ?></li>
                        <li class="list-group-item"><strong>Meter Number:</strong>
                            <?php echo htmlspecialchars($user['meter_number']); ?></li>
                        <li class="list-group-item"><strong>Phone:</strong>
                            <?php echo htmlspecialchars($user['customer_phone']); ?></li>
                        <li class="list-group-item"><strong>District:</strong>
                            <?php echo htmlspecialchars($user['district']); ?></li>
                        <li class="list-group-item"><strong>Area:</strong>
                            <?php echo htmlspecialchars($user['area']); ?></li>
                        <li class="list-group-item"><strong>House Number:</strong>
                            <?php echo htmlspecialchars($user['house_number']); ?></li>
                        <li class="list-group-item"><strong>Email:</strong>
                            <?php echo htmlspecialchars($user['email']); ?></li>
                        <li class="list-group-item"><strong>Registered On:</strong>
                            <?php echo htmlspecialchars($user['registration_date']); ?></li>
                        <li class="list-group-item"><strong>Status:</strong> <span
                                class="badge bg-success"><?php echo $user['account_status']; ?></span></li>
                    </ul>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h4>Security</h4>
                    </div>
                    <div class="card-body">
                        <?php if ($msg)
                            echo "<div class='alert alert-success'>$msg</div>"; ?>
                        <form method="post">
                            <div class="mb-3">
                                <label class="form-label">Change Password</label>
                                <input type="text" name="new_password" class="form-control"
                                    style="background:#0f172a; border-color:#334155; color:white;"
                                    placeholder="Enter new password">
                            </div>
                            <button type="submit" name="update_profile" class="btn btn-primary">Update Password</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>