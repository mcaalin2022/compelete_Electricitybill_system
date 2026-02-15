<?php
session_start();
require_once "../includes/config.php";
require_once "../includes/functions.php";
check_admin_login();

$msg = "";
$err = "";

// Handle Search
$customer = null;
if (isset($_POST['search'])) {
    $search_term = trim($_POST['search_term']);
    $sql = "SELECT * FROM customers WHERE meter_number = ? OR customer_phone = ?";
    if ($stmt = mysqli_prepare($conn, $sql)) {
        mysqli_stmt_bind_param($stmt, "ss", $search_term, $search_term);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $customer = mysqli_fetch_assoc($result);
        if (!$customer)
            $err = "Customer not found.";
    }
}

// Handle Add Reading
if (isset($_POST['add_reading'])) {
    $meter_no = $_POST['meter_number'];
    $prev_reading = floatval($_POST['first_reading']);
    $curr_reading = floatval($_POST['last_reading']);
    $rate = floatval($_POST['rate_multiplier']);
    $cust_id = $_POST['customer_id'];

    // Auto Fetch Previous Reading Logic (Optional: Override user input if exists)
    // For simplicity, we trust the Admin input or pre-fill it in JS. 
    // Let's validate.
    if ($curr_reading < $prev_reading) {
        $err = "Current reading cannot be less than previous reading.";
    } else {
        $difference = $curr_reading - $prev_reading;
        $unit_price = get_current_unit_price(); // from settings
        $total_amount = $difference * $rate * $unit_price;

        $reader_id = $_SESSION['admin_id'];

        // Use Transaction
        mysqli_begin_transaction($conn);
        try {
            // 1. Insert Reading
            $sql_reading = "INSERT INTO meter_readings (meter_number, reading_date, first_reading, last_reading, difference, rate_multiplier, unit_price, total_amount, reader_id) VALUES (?, NOW(), ?, ?, ?, ?, ?, ?, ?)";
            $stmt = mysqli_prepare($conn, $sql_reading);
            mysqli_stmt_bind_param($stmt, "sidddddi", $meter_no, $prev_reading, $curr_reading, $difference, $rate, $unit_price, $total_amount, $reader_id);
            mysqli_stmt_execute($stmt);
            $reading_id = mysqli_insert_id($conn);

            // 2. Generate Bill
            $month_year = date('F Y');
            $due_date = date('Y-m-d', strtotime('+7 days')); // 7 days due

            $sql_bill = "INSERT INTO bills (customer_id, month_year, reading_id, total_consumption, rate_applied, unit_price_applied, amount_due, due_date) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt2 = mysqli_prepare($conn, $sql_bill);
            mysqli_stmt_bind_param($stmt2, "isidddds", $cust_id, $month_year, $reading_id, $difference, $rate, $unit_price, $total_amount, $due_date);
            mysqli_stmt_execute($stmt2);

            mysqli_commit($conn);
            $msg = "Reading added and Bill generated successfully! Amount Due: $" . number_format($total_amount, 2);
            $customer = null; // Reset form
        } catch (Exception $e) {
            mysqli_rollback($conn);
            $err = "Failed to add reading: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Add Reading</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <?php include "../includes/admin_header.php"; ?>
    <div class="main-content">
        <h2 class="mb-4">Add Meter Reading</h2>

        <?php if ($msg)
            echo "<div class='alert alert-success'>$msg</div>"; ?>
        <?php if ($err)
            echo "<div class='alert alert-danger'>$err</div>"; ?>

        <!-- Search Form -->
        <div class="card mb-4">
            <div class="card-body">
                <form method="post" class="row g-3">
                    <div class="col-auto">
                        <input type="text" name="search_term" class="form-control" placeholder="Meter No or Phone"
                            required>
                    </div>
                    <div class="col-auto">
                        <button type="submit" name="search" class="btn btn-primary">Search Customer</button>
                    </div>
                </form>
            </div>
        </div>

        <?php if ($customer): ?>
            <div class="card border-primary">
                <div class="card-header bg-primary text-white">Record Reading for: <?php echo $customer['customer_name']; ?>
                </div>
                <div class="card-body">
                    <form method="post">
                        <input type="hidden" name="customer_id" value="<?php echo $customer['customer_id']; ?>">
                        <input type="hidden" name="meter_number" value="<?php echo $customer['meter_number']; ?>">

                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label class="form-label">Customer Name</label>
                                <input type="text" class="form-control"
                                    value="<?php echo htmlspecialchars($customer['customer_name']); ?>" disabled>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Phone Number</label>
                                <input type="text" class="form-control"
                                    value="<?php echo htmlspecialchars($customer['customer_phone']); ?>" disabled>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Meter Number</label>
                                <input type="text" class="form-control"
                                    value="<?php echo htmlspecialchars($customer['meter_number']); ?>" disabled>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label class="form-label">District</label>
                                <input type="text" class="form-control"
                                    value="<?php echo htmlspecialchars($customer['district']); ?>" disabled>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Area</label>
                                <input type="text" class="form-control"
                                    value="<?php echo htmlspecialchars($customer['area']); ?>" disabled>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">House Number</label>
                                <input type="text" class="form-control"
                                    value="<?php echo htmlspecialchars($customer['house_number']); ?>" disabled>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label class="form-label">Previous Reading</label>
                                <!-- Try to prefill last reading -->
                                <?php
                                $last_reading_val = 0;
                                $lr_sql = "SELECT last_reading FROM meter_readings WHERE meter_number = ? ORDER BY reading_id DESC LIMIT 1";
                                $stmt = mysqli_prepare($conn, $lr_sql);
                                mysqli_stmt_bind_param($stmt, "s", $customer['meter_number']);
                                mysqli_stmt_execute($stmt);
                                $res = mysqli_stmt_get_result($stmt);
                                if ($r = mysqli_fetch_assoc($res))
                                    $last_reading_val = $r['last_reading'];
                                ?>
                                <input type="number" step="0.01" name="first_reading" class="form-control"
                                    value="<?php echo $last_reading_val; ?>" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Current Reading</label>
                                <input type="number" step="0.01" name="last_reading" class="form-control" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Rate Multiplier</label>
                                <input type="number" step="0.01" name="rate_multiplier" class="form-control" value="1.00"
                                    required>
                            </div>
                        </div>

                        <div class="alert alert-info">
                            Unit Price: $<?php echo get_current_unit_price(); ?> per unit
                        </div>

                        <button type="submit" name="add_reading" class="btn btn-success btn-lg w-100">Save Reading &
                            Generate Bill</button>
                    </form>
                </div>
            </div>
        <?php endif; ?>

    </div>
</body>

</html>