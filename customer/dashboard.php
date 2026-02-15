<?php
session_start();
require_once "../includes/config.php";
require_once "../includes/functions.php";

// Check if user is logged in
check_login();

$customer_id = $_SESSION["id"];
$meter_number = $_SESSION["meter_number"];

// Get total pending amount for "Amount Due"
$amount_due = 0.00;
$due_date = "N/A";
$sql_bill = "SELECT SUM(amount_due) as total_pending, MAX(due_date) as latest_due_date FROM bills WHERE customer_id = ? AND payment_status = 'pending'";
if ($stmt = mysqli_prepare($conn, $sql_bill)) {
    mysqli_stmt_bind_param($stmt, "i", $customer_id);
    if (mysqli_stmt_execute($stmt)) {
        $result = mysqli_stmt_get_result($stmt);
        if ($row = mysqli_fetch_assoc($result)) {
            $amount_due = $row['total_pending'] ?? 0.00;
            $due_date = $row['latest_due_date'] ?? "N/A";
        }
    }
}

// Fetch readings for the Main Table
// Spec: Digital Clock | Customer Name | Customer Phone | District | Area | House Number | Date | First Reading | Last Reading | Difference | Rate Applied
// Since customer details are constant for this user, we will fetch them once or join them. A join is better.
$sql_readings = "SELECT r.*, c.customer_name, c.customer_phone, c.district, c.area, c.house_number 
                 FROM meter_readings r 
                 JOIN customers c ON r.meter_number = c.meter_number 
                 WHERE c.customer_id = ? 
                 ORDER BY r.reading_date ASC";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Electric Billing</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #0f172a;
            color: #f8fafc;
        }

        .navbar {
            background-color: #1e293b;
            border-bottom: 1px solid #334155;
        }

        .card {
            background-color: #1e293b;
            border: 1px solid #334155;
            color: white;
        }

        .table {
            color: #f1f5f9;
        }

        .table thead th {
            background-color: #334155;
            color: #94a3b8;
            border-color: #475569;
        }

        .table td {
            border-color: #334155;
        }

        .table-hover tbody tr:hover {
            color: white;
            background-color: rgba(255, 255, 255, 0.05);
        }

        .amount-due-card {
            background: linear-gradient(145deg, rgba(220, 38, 38, 0.1), rgba(185, 28, 28, 0.05));
            border: 1px solid #ef4444;
        }

        .warning-text {
            color: #fca5a5;
            font-weight: bold;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% {
                opacity: 1;
            }

            50% {
                opacity: 0.6;
            }

            100% {
                opacity: 1;
            }
        }
    </style>
</head>

<body>

    <!-- Navbar -->

    <body>
        <?php include "../includes/customer_header.php"; ?>
        <div class="container pb-5">

            <div class="container-fluid px-4">

                <!-- Amount Due Section -->
                <div class="row mb-4">
                    <div class="col-12">
                        <div class="card amount-due-card text-center p-4">
                            <h3 class="text-danger mb-2">Amount Due This Month</h3>
                            <h1 class="display-4 fw-bold text-white">$<?php echo number_format($amount_due, 2); ?></h1>
                            <p class="mb-3 text-muted">Due Date: <?php echo $due_date; ?></p>
                            <button class="btn btn-danger btn-lg px-5">Pay Now</button>
                        </div>
                    </div>
                </div>

                <!-- Meter Warning Section -->
                <?php
                // Check for abnormal readings logic (simple check: if diff > 1000 or negative)
                // In real app, this would come from DB analysis
                $show_warning = false;
                // logic placeholder
                ?>
                <div class="alert alert-danger d-flex align-items-center" role="alert">
                    <span class="fs-4 me-2">⚠️</span>
                    <div>
                        <strong>DO NOT TAMPER WITH THE DIGITAL CLOCK.</strong> Any unauthorized changes will be
                        penalized.
                    </div>
                </div>

                <!-- Main Table -->
                <div class="card mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Meter Readings History</h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover table-striped mb-0 text-nowrap">
                                <thead>
                                    <tr>
                                        <th>Digital Clock</th>
                                        <th>Customer Name</th>
                                        <th>Customer Phone</th>
                                        <th>District</th>
                                        <th>Area</th>
                                        <th>House Number</th>
                                        <th>Date</th>
                                        <th>First Reading</th>
                                        <th>Last Reading</th>
                                        <th>Difference</th>
                                        <th>Rate Applied</th>
                                        <th>Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    if ($stmt = mysqli_prepare($conn, $sql_readings)) {
                                        $sql = "SELECT * FROM bills WHERE customer_id = ? ORDER BY bill_id ASC";
                                        mysqli_stmt_bind_param($stmt, "i", $customer_id);
                                        if (mysqli_stmt_execute($stmt)) {
                                            $result = mysqli_stmt_get_result($stmt);
                                            if (mysqli_num_rows($result) > 0) {
                                                while ($row = mysqli_fetch_assoc($result)) {
                                                    echo "<tr>";
                                                    echo "<td>" . htmlspecialchars($row['meter_number']) . "</td>";
                                                    echo "<td>" . htmlspecialchars($row['customer_name']) . "</td>";
                                                    echo "<td>" . htmlspecialchars($row['customer_phone']) . "</td>";
                                                    echo "<td>" . htmlspecialchars($row['district']) . "</td>";
                                                    echo "<td>" . htmlspecialchars($row['area']) . "</td>";
                                                    echo "<td>" . htmlspecialchars($row['house_number']) . "</td>";
                                                    echo "<td>" . htmlspecialchars($row['reading_date']) . "</td>";
                                                    echo "<td>" . number_format($row['first_reading'], 2) . "</td>";
                                                    echo "<td>" . number_format($row['last_reading'], 2) . "</td>";
                                                    echo "<td>" . number_format($row['difference'], 2) . "</td>";
                                                    echo "<td>" . number_format($row['rate_multiplier'], 2) . "</td>";
                                                    echo "<td>$" . number_format($row['total_amount'], 2) . "</td>";
                                                    echo "</tr>";
                                                }
                                            } else {
                                                echo "<tr><td colspan='12' class='text-center py-4'>No readings found.</td></tr>";
                                            }
                                        }
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>

            <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    </body>

</html>