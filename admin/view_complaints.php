<?php
session_start();
require_once "../includes/config.php";
require_once "../includes/functions.php";
check_admin_login();

// Handle Status Update
if (isset($_POST['update_status'])) {
    $cid = $_POST['complaint_id'];
    $status = $_POST['status'];
    $response = $_POST['admin_response'];

    $sql = "UPDATE complaints SET status = ?, admin_response = ?, resolved_date = NOW() WHERE complaint_id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ssi", $status, $response, $cid);
    mysqli_stmt_execute($stmt);
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Complaints</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <?php include "../includes/admin_header.php"; ?>
    <div class="main-content">
        <h2>Complaints Management</h2>

        <table class="table table-bordered bg-white shadow-sm mt-3">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Customer</th>
                    <th>Date</th>
                    <th>Type</th>
                    <th>Description</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = "SELECT c.*, cust.customer_name, cust.meter_number FROM complaints c JOIN customers cust ON c.customer_id = cust.customer_id ORDER BY c.complaint_date ASC";
                $res = mysqli_query($conn, $sql);
                while ($row = mysqli_fetch_assoc($res)) {
                    echo "<tr>";
                    echo "<td>" . $row['complaint_id'] . "</td>";
                    echo "<td>" . $row['customer_name'] . " (" . $row['meter_number'] . ")</td>";
                    echo "<td>" . $row['complaint_date'] . "</td>";
                    echo "<td>" . $row['complaint_type'] . "</td>";
                    echo "<td>" . $row['description'] . "</td>";
                    $color = $row['status'] == 'resolved' ? 'success' : ($row['status'] == 'pending' ? 'danger' : 'warning');
                    echo "<td><span class='badge bg-$color'>" . $row['status'] . "</span></td>";
                    echo "<td>";
                    if ($row['status'] != 'resolved') {
                        echo "<form method='post' class='d-flex gap-2'>";
                        echo "<input type='hidden' name='complaint_id' value='" . $row['complaint_id'] . "'>";
                        echo "<select name='status' class='form-select form-select-sm' style='width:auto;'><option value='in_progress'>In Progress</option><option value='resolved'>Resolved</option></select>";
                        echo "<input type='text' name='admin_response' class='form-control form-control-sm' placeholder='Response...'>";
                        echo "<button type='submit' name='update_status' class='btn btn-sm btn-primary'>Update</button>";
                        echo "</form>";
                    } else {
                        echo $row['admin_response'];
                    }
                    echo "</td>";
                    echo "</tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</body>

</html>