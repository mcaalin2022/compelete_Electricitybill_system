<?php
// admin_header.php
?>
<div class="sidebar d-flex flex-column flex-shrink-0 p-3 shadow"
    style="width: 250px; height: 100vh; background: #1e293b; color: white; position: fixed; left: 0; top: 0; overflow-y: auto;">
    <a href="dashboard.php" class="d-flex align-items-center mb-3 mb-md-0 me-md-auto text-white text-decoration-none">
        <span class="fs-4 fw-bold">⚡ Electric Admin</span>
    </a>
    <hr>
    <ul class="nav nav-pills flex-column mb-auto">
        <li class="nav-item">
            <a href="dashboard.php"
                class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : 'text-white-50'; ?>">
                Dashboard
            </a>
        </li>
        <li>
            <a href="add_reading.php"
                class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'add_reading.php' ? 'active' : 'text-white-50'; ?>">
                Add Meter Reading
            </a>
        </li>
        <li>
            <a href="manage_customers.php"
                class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'manage_customers.php' ? 'active' : 'text-white-50'; ?>">
                Manage Customers
            </a>
        </li>
        <li>
            <a href="view_complaints.php"
                class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'view_complaints.php' ? 'active' : 'text-white-50'; ?>">
                Complaints
            </a>
        </li>
        <li>
            <a href="generate_bills.php"
                class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'generate_bills.php' ? 'active' : 'text-white-50'; ?>">
                Billing
            </a>
        </li>
        <li>
            <a href="reports.php"
                class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'reports.php' ? 'active' : 'text-white-50'; ?>">
                Reports
            </a>
        </li>
        <li>
            <a href="settings.php"
                class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'settings.php' ? 'active' : 'text-white-50'; ?>">
                Settings
            </a>
        </li>
    </ul>
    <hr>
    <div class="dropdown">
        <a href="../admin_logout.php" class="btn btn-danger w-100 shadow-sm">Logout</a>
    </div>
</div>

<style>
    body {
        background-color: #f8fafc;
        display: flex;
    }

    .main-content {
        flex-grow: 1;
        padding: 2.5rem;
        margin-left: 250px;
        width: calc(100% - 250px);
    }

    .card {
        border: none;
        border-radius: 12px;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
    }

    .nav-pills .nav-link.active {
        background-color: #6366f1;
        box-shadow: 0 4px 6px -1px rgba(99, 102, 241, 0.4);
    }

    .nav-link:hover {
        background-color: #334155;
        color: white !important;
    }

    .btn-primary {
        background-color: #6366f1;
        border-color: #6366f1;
    }

    .btn-primary:hover {
        background-color: #4f46e5;
        border-color: #4f46e5;
    }

    /* Print Styles */
    @media print {

        .sidebar,
        .no-print {
            display: none !important;
        }

        body {
            display: block !important;
            background-color: white !important;
        }

        .main-content {
            padding: 0 !important;
            margin: 0 !important;
            max-width: 100% !important;
        }

        .card {
            box-shadow: none !important;
            border: 1px solid #dee2e6 !important;
        }
    }
</style>