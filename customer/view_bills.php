<?php
session_start();
require_once "../includes/config.php";
require_once "../includes/functions.php";
check_login();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>My Bills</title>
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
    </style>
</head>

<body>
    <?php include "../includes/customer_header.php"; ?>
    <div class="container pb-5">
        <h2 class="mb-4">Billing History</h2>

        <div class="card">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-dark table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Bill ID</th>
                                <th>Month</th>
                                <th>Consumption</th>
                                <th>Rate</th>
                                <th>Amount Due</th>
                                <th>Due Date</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $sql = "SELECT * FROM bills WHERE customer_id = ? ORDER BY bill_id ASC";
                            if ($stmt = mysqli_prepare($conn, $sql)) {
                                mysqli_stmt_bind_param($stmt, "i", $_SESSION['id']);
                                mysqli_stmt_execute($stmt);
                                $result = mysqli_stmt_get_result($stmt);
                                while ($row = mysqli_fetch_assoc($result)) {
                                    echo "<tr>";
                                    echo "<td>#" . $row['bill_id'] . "</td>";
                                    echo "<td>" . $row['month_year'] . "</td>";
                                    echo "<td>" . $row['total_consumption'] . " Units</td>";
                                    echo "<td>" . $row['rate_applied'] . "</td>";
                                    echo "<td>$" . number_format($row['amount_due'], 2) . "</td>";
                                    echo "<td>" . $row['due_date'] . "</td>";
                                    $badge = 'bg-secondary';
                                    if ($row['payment_status'] == 'paid')
                                        $badge = 'bg-success';
                                    if ($row['payment_status'] == 'overdue')
                                        $badge = 'bg-danger';
                                    if ($row['payment_status'] == 'pending')
                                        $badge = 'bg-warning text-dark';
                                    echo "<td><span class='badge $badge'>" . ucfirst($row['payment_status']) . "</span></td>";
                                    echo "</tr>";
                                }
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>

</html>