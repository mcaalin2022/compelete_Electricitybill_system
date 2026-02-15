<?php
session_start();
require_once "../includes/config.php";
require_once "../includes/functions.php";
check_admin_login();

// Quick Stats
$total_customers = $conn->query("SELECT COUNT(*) FROM customers")->fetch_row()[0];
$pending_bills = $conn->query("SELECT COUNT(*) FROM bills WHERE payment_status = 'pending'")->fetch_row()[0];
$total_revenue = $conn->query("SELECT SUM(amount_due) FROM bills WHERE payment_status = 'paid'")->fetch_row()[0];
$new_complaints = $conn->query("SELECT COUNT(*) FROM complaints WHERE status = 'pending'")->fetch_row()[0];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f1f5f9;
        }

        .sidebar {
            min-height: 100vh;
            background: #1e293b;
            color: white;
        }

        .sidebar a {
            color: #94a3b8;
            text-decoration: none;
            padding: 10px 15px;
            display: block;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #334155;
            color: white;
        }

        .stat-card {
            transition: transform 0.2s;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }
    </style>
</head>

<body>
    <?php include "../includes/admin_header.php"; ?>
    <div class="main-content">
        <h2 class="mb-4">Dashboard Overview</h2>
        
        <div class="row g-4">
            <div class="col-md-3">
                <div class="card stat-card bg-primary text-white">
                    <div class="card-body">
                        <h5 class="card-title">Total Customers</h5>
                        <h2 class="display-6"><?php echo $total_customers; ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stat-card bg-warning text-dark">
                    <div class="card-body">
                        <h5 class="card-title">Pending Bills</h5>
                        <h2 class="display-6"><?php echo $pending_bills; ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stat-card bg-success text-white">
                    <div class="card-body">
                        <h5 class="card-title">Revenue Collected</h5>
                        <h2 class="display-6">$<?php echo number_format((float) $total_revenue, 2); ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stat-card bg-danger text-white">
                    <div class="card-body">
                        <h5 class="card-title">New Complaints</h5>
                        <h2 class="display-6"><?php echo $new_complaints; ?></h2>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-5">
            <div class="col-md-6">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white fw-bold">
                        Quick Actions
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <a href="add_reading.php" class="btn btn-outline-primary">Add New Meter Reading</a>
                            <a href="manage_customers.php" class="btn btn-outline-success">Register New Customer</a>
                            <a href="view_complaints.php" class="btn btn-outline-danger">Resolve Complaints</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>