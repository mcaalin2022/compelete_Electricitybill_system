<?php
// customer_header.php
?>
<nav class="navbar navbar-expand-lg navbar-dark shadow-sm mb-4 fixed-top"
    style="background: #1e293b; border-bottom: 2px solid #6366f1;">
    <div class="container">
        <a class="navbar-brand fw-bold" href="dashboard.php">⚡ Electric Customer</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#customerNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="customerNavbar">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active shadow-sm bg-primary rounded px-3' : ''; ?>"
                        href="dashboard.php">Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'view_bills.php' ? 'active shadow-sm bg-primary rounded px-3' : ''; ?>"
                        href="view_bills.php">My Bills</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'submit_complaint.php' ? 'active shadow-sm bg-primary rounded px-3' : ''; ?>"
                        href="submit_complaint.php">Complaints</a>
                </li>
            </ul>
            <div class="d-flex align-items-center">
                <a href="profile.php"
                    class="btn btn-outline-light btn-sm me-2 <?php echo basename($_SERVER['PHP_SELF']) == 'profile.php' ? 'active' : ''; ?>">My
                    Profile</a>
                <a href="../logout.php" class="btn btn-danger btn-sm">Logout</a>
            </div>
        </div>
    </div>
</nav>

<style>
    body {
        background-color: #f1f5f9;
        color: #1e293b;
        padding-top: 70px;
    }

    .card {
        border: none;
        border-radius: 12px;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
    }

    .btn-primary {
        background-color: #6366f1;
        border-color: #6366f1;
    }

    .btn-primary:hover {
        background-color: #4f46e5;
        border-color: #4f46e5;
    }

    .navbar-nav .nav-link {
        transition: all 0.3s;
        margin: 0 5px;
    }
</style>