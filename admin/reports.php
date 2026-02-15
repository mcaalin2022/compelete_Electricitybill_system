<?php
session_start();
require_once "../includes/config.php";
require_once "../includes/functions.php";
check_admin_login();

// Handle CSV Export
if (isset($_GET['export']) && $_GET['export'] == 'csv') {
    $type = isset($_GET['type']) ? $_GET['type'] : 'bills';
    $start_date = isset($_GET['start_date']) ? $_GET['start_date'] : '';
    $end_date = isset($_GET['end_date']) ? $_GET['end_date'] : '';

    $filename = "report_" . $type . "_" . date('Ymd') . ".csv";
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    $output = fopen('php://output', 'w');

    if ($type == 'customers') {
        fputcsv($output, array('ID', 'Name', 'Phone', 'Meter Number', 'District', 'Area', 'Status', 'Reg Date'));
        $sql = "SELECT customer_id, customer_name, customer_phone, meter_number, district, area, account_status, registration_date FROM customers WHERE 1=1";
        if ($start_date)
            $sql .= " AND registration_date >= '$start_date 00:00:00'";
        if ($end_date)
            $sql .= " AND registration_date <= '$end_date 23:59:59'";
        $res = mysqli_query($conn, $sql);
        while ($row = mysqli_fetch_assoc($res))
            fputcsv($output, $row);
    } else {
        fputcsv($output, array('Bill ID', 'Customer Name', 'Month', 'Consumption', 'Amount', 'Status', 'Date'));
        $sql = "SELECT b.bill_id, c.customer_name, b.month_year, b.total_consumption, b.amount_due, b.payment_status, b.due_date 
                FROM bills b JOIN customers c ON b.customer_id = c.customer_id WHERE 1=1";
        if ($start_date)
            $sql .= " AND b.due_date >= '$start_date'";
        if ($end_date)
            $sql .= " AND b.due_date <= '$end_date'";
        $res = mysqli_query($conn, $sql);
        while ($row = mysqli_fetch_assoc($res))
            fputcsv($output, $row);
    }
    fclose($output);
    exit;
}

$type = isset($_GET['type']) ? $_GET['type'] : 'bills';
$start_date = isset($_GET['start_date']) ? $_GET['start_date'] : '';
$end_date = isset($_GET['end_date']) ? $_GET['end_date'] : '';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Reports - Electric Billing</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @media print {
            @page {
                size: A4;
                margin: 1cm;
            }

            .no-print {
                display: none !important;
            }

            .card {
                border: none !important;
            }

            .table {
                width: 100% !important;
                font-size: 12px;
            }

            .table th,
            .table td {
                padding: 8px !important;
            }
        }
    </style>
</head>

<body>
    <?php include "../includes/admin_header.php"; ?>
    <div class="main-content">
        <div class="d-flex justify-content-between align-items-center mb-4 no-print">
            <h2>System Reports</h2>
        </div>

        <div class="card shadow-sm mb-4 no-print">
            <div class="card-body">
                <form method="get" class="row g-3 align-items-end">
                    <div class="col-md-3">
                        <label class="form-label">Report Type</label>
                        <select name="type" class="form-select">
                            <option value="bills" <?php echo ($type == 'bills') ? 'selected' : ''; ?>>Billing Report
                            </option>
                            <option value="customers" <?php echo ($type == 'customers') ? 'selected' : ''; ?>>Customer
                                Report</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">From Date</label>
                        <input type="date" name="start_date" class="form-control" value="<?php echo $start_date; ?>">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">To Date</label>
                        <input type="date" name="end_date" class="form-control" value="<?php echo $end_date; ?>">
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-primary w-100">Generate Report</button>
                    </div>
                </form>
            </div>
        </div>

        <?php if ($type): ?>
            <div class="card shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <?php echo ucfirst($type); ?> Report
                    </h5>
                    <div class="no-print">
                        <button onclick="window.print()" class="btn btn-sm btn-outline-dark">Print / PDF</button>
                        <a href="?export=csv&type=<?php echo $type; ?>&start_date=<?php echo $start_date; ?>&end_date=<?php echo $end_date; ?>"
                            class="btn btn-sm btn-success">Export CSV</a>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-striped mb-0">
                            <?php if ($type == 'customers'): ?>
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Name</th>
                                        <th>Phone</th>
                                        <th>Meter</th>
                                        <th>District</th>
                                        <th>Status</th>
                                        <th>Reg Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $sql = "SELECT * FROM customers WHERE 1=1";
                                    if ($start_date)
                                        $sql .= " AND registration_date >= '$start_date 00:00:00'";
                                    if ($end_date)
                                        $sql .= " AND registration_date <= '$end_date 23:59:59'";
                                    $sql .= " ORDER BY customer_id ASC";
                                    $res = mysqli_query($conn, $sql);
                                    while ($row = mysqli_fetch_assoc($res)) {
                                        echo "<tr>";
                                        echo "<td>" . $row['customer_id'] . "</td>";
                                        echo "<td>" . $row['customer_name'] . "</td>";
                                        echo "<td>" . $row['customer_phone'] . "</td>";
                                        echo "<td>" . $row['meter_number'] . "</td>";
                                        echo "<td>" . $row['district'] . "</td>";
                                        echo "<td>" . $row['account_status'] . "</td>";
                                        echo "<td>" . $row['registration_date'] . "</td>";
                                        echo "</tr>";
                                    }
                                    ?>
                                </tbody>
                            <?php else: ?>
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Customer</th>
                                        <th>Month</th>
                                        <th>Consumption</th>
                                        <th>Amount</th>
                                        <th>Status</th>
                                        <th>Due Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $sql = "SELECT b.*, c.customer_name FROM bills b JOIN customers c ON b.customer_id = c.customer_id WHERE 1=1";
                                    if ($start_date)
                                        $sql .= " AND b.due_date >= '$start_date'";
                                    if ($end_date)
                                        $sql .= " AND b.due_date <= '$end_date'";
                                    $sql .= " ORDER BY b.bill_id ASC";
                                    $res = mysqli_query($conn, $sql);
                                    while ($row = mysqli_fetch_assoc($res)) {
                                        echo "<tr>";
                                        echo "<td>" . $row['bill_id'] . "</td>";
                                        echo "<td>" . $row['customer_name'] . "</td>";
                                        echo "<td>" . $row['month_year'] . "</td>";
                                        echo "<td>" . $row['total_consumption'] . "</td>";
                                        echo "<td>$" . number_format($row['amount_due'], 2) . "</td>";
                                        echo "<td>" . $row['payment_status'] . "</td>";
                                        echo "<td>" . $row['due_date'] . "</td>";
                                        echo "</tr>";
                                    }
                                    ?>
                                </tbody>
                            <?php endif; ?>
                        </table>
                    </div>
                </div>
            </div>
        <?php endif; ?>

    </div>
</body>

</html>