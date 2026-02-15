<?php
session_start();
require_once "../includes/config.php";
require_once "../includes/functions.php";
check_admin_login();

// Handle Payment
if (isset($_POST['mark_paid'])) {
    $bid = $_POST['bill_id'];
    mysqli_query($conn, "UPDATE bills SET payment_status = 'paid', paid_date = CURDATE() WHERE bill_id = $bid");
}

// Search and Filter Logic
$search = isset($_GET['search']) ? sanitize_input($_GET['search']) : '';
$status_filter = isset($_GET['status']) ? sanitize_input($_GET['status']) : '';

$search_query = "";
if (!empty($search)) {
    $search_query .= " AND (c.customer_name LIKE '%$search%' OR c.meter_number LIKE '%$search%')";
}
if (!empty($status_filter)) {
    $search_query .= " AND b.payment_status = '$status_filter'";
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Billing</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <?php include "../includes/admin_header.php"; ?>
    <div class="main-content">
        <h2>Billing Management</h2>

        <!-- Search and Filter -->
        <div class="card mb-4 shadow-sm">
            <div class="card-body">
                <form method="get" class="row g-3 align-items-end">
                    <div class="col-md-5">
                        <label class="form-label">Search Customer</label>
                        <input type="text" name="search" class="form-control" placeholder="Name or Meter Number"
                            value="<?php echo htmlspecialchars($search); ?>">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Payment Status</label>
                        <select name="status" class="form-select">
                            <option value="">All Statuses</option>
                            <option value="pending" <?php echo ($status_filter == 'pending') ? 'selected' : ''; ?>>Pending
                            </option>
                            <option value="paid" <?php echo ($status_filter == 'paid') ? 'selected' : ''; ?>>Paid</option>
                            <option value="overdue" <?php echo ($status_filter == 'overdue') ? 'selected' : ''; ?>>Overdue
                            </option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <button type="submit" class="btn btn-primary">Filter</button>
                        <a href="generate_bills.php" class="btn btn-outline-secondary">Clear</a>
                    </div>
                </form>
            </div>
        </div>

        <table class="table table-striped bg-white shadow-sm">
            <thead>
                <tr>
                    <th>Bill ID</th>
                    <th>Customer</th>
                    <th>Month</th>
                    <th>Amount Due</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = "SELECT b.*, c.customer_name FROM bills b JOIN customers c ON b.customer_id = c.customer_id WHERE 1=1 $search_query ORDER BY b.bill_id ASC";
                $res = mysqli_query($conn, $sql);
                while ($row = mysqli_fetch_assoc($res)) {
                    echo "<tr>";
                    echo "<td>" . $row['bill_id'] . "</td>";
                    echo "<td>" . $row['customer_name'] . "</td>";
                    echo "<td>" . $row['month_year'] . "</td>";
                    echo "<td>$" . number_format($row['amount_due'], 2) . "</td>";
                    $badge = $row['payment_status'] == 'paid' ? 'success' : 'danger';
                    echo "<td><span class='badge bg-$badge'>" . $row['payment_status'] . "</span></td>";
                    echo "<td>";
                    if ($row['payment_status'] != 'paid') {
                        echo "<form method='post'><input type='hidden' name='bill_id' value='" . $row['bill_id'] . "'><button type='submit' name='mark_paid' class='btn btn-sm btn-success'>Mark Paid</button></form>";
                    } else {
                        echo "<button class='btn btn-sm btn-secondary' disabled>Paid</button>";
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