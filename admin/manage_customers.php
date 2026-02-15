<?php
session_start();
require_once "../includes/config.php";
require_once "../includes/functions.php";
check_admin_login();

$msg = "";
$edit_mode = false;
$customer_data = [
    'customer_name' => '',
    'customer_phone' => '',
    'meter_number' => '',
    'district' => '',
    'area' => '',
    'house_number' => '',
    'email' => '',
    'password' => '',
    'customer_id' => ''
];

// Handle Delete
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $sql = "DELETE FROM customers WHERE customer_id = ?";
    if ($stmt = mysqli_prepare($conn, $sql)) {
        mysqli_stmt_bind_param($stmt, "i", $id);
        if (mysqli_stmt_execute($stmt)) {
            $msg = "Customer deleted successfully.";
        } else {
            $msg = "Error deleting customer: " . mysqli_error($conn);
        }
    }
}

// Handle Edit Fetch
if (isset($_GET['action']) && $_GET['action'] == 'edit' && isset($_GET['id'])) {
    $edit_mode = true;
    $id = intval($_GET['id']);
    $sql = "SELECT * FROM customers WHERE customer_id = ?";
    if ($stmt = mysqli_prepare($conn, $sql)) {
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        if ($row = mysqli_fetch_assoc($result)) {
            $customer_data = $row;
        }
    }
}

// Handle Form Submission (Add or Update)
if (isset($_POST['save_customer'])) {
    $name = sanitize_input($_POST['name']);
    $phone = sanitize_input($_POST['phone']);
    $meter = sanitize_input($_POST['meter']);
    $district = sanitize_input($_POST['district']);
    $area = sanitize_input($_POST['area']);
    $house = sanitize_input($_POST['house']);
    $email = sanitize_input($_POST['email']);
    $password = sanitize_input($_POST['password']);
    $customer_id = isset($_POST['customer_id']) ? intval($_POST['customer_id']) : 0;

    $error = "";

    // 1. Numeric Check for Phone
    if (!is_numeric($phone)) {
        $error = "Phone number should only contain numbers.";
    }
    // 2. Uniqueness Check for Phone
    else {
        $check_phone_sql = "SELECT customer_id FROM customers WHERE customer_phone = ? AND customer_id != ?";
        if ($check_stmt = mysqli_prepare($conn, $check_phone_sql)) {
            mysqli_stmt_bind_param($check_stmt, "si", $phone, $customer_id);
            mysqli_stmt_execute($check_stmt);
            $check_res = mysqli_stmt_get_result($check_stmt);
            if (mysqli_num_rows($check_res) > 0) {
                $error = "phone is already exist, use another phone.";
            }
        }
    }

    // 3. Uniqueness Check for Meter Number
    if (empty($error)) {
        $check_meter_sql = "SELECT customer_id FROM customers WHERE meter_number = ? AND customer_id != ?";
        if ($check_stmt = mysqli_prepare($conn, $check_meter_sql)) {
            mysqli_stmt_bind_param($check_stmt, "si", $meter, $customer_id);
            mysqli_stmt_execute($check_stmt);
            $check_res = mysqli_stmt_get_result($check_stmt);
            if (mysqli_num_rows($check_res) > 0) {
                $error = "Meter number '$meter' already exists. Please use a unique meter number.";
            }
        }
    }

    if (!empty($error)) {
        $msg = $error;
        $msg_type = "danger";
        // Keep data in form
        $customer_data = [
            'customer_name' => $name,
            'customer_phone' => $phone,
            'meter_number' => $meter,
            'district' => $district,
            'area' => $area,
            'house_number' => $house,
            'email' => $email,
            'password' => $password,
            'customer_id' => $customer_id
        ];
        if ($customer_id > 0)
            $edit_mode = true;
    } else {
        if ($customer_id > 0) {
            // Update
            $sql = "UPDATE customers SET customer_name=?, customer_phone=?, meter_number=?, district=?, area=?, house_number=?, email=?, password=? WHERE customer_id=?";
            if ($stmt = mysqli_prepare($conn, $sql)) {
                mysqli_stmt_bind_param($stmt, "ssssssssi", $name, $phone, $meter, $district, $area, $house, $email, $password, $customer_id);
                if (mysqli_stmt_execute($stmt)) {
                    $msg = "Customer updated successfully.";
                    $msg_type = "success";
                    $edit_mode = false;
                    $customer_data = array_fill_keys(array_keys($customer_data), '');
                } else {
                    $msg = "Error updating customer: " . mysqli_error($conn);
                    $msg_type = "danger";
                }
            }
        } else {
            // Insert
            $sql = "INSERT INTO customers (meter_number, customer_name, customer_phone, district, area, house_number, email, password, registration_date) VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())";
            if ($stmt = mysqli_prepare($conn, $sql)) {
                mysqli_stmt_bind_param($stmt, "ssssssss", $meter, $name, $phone, $district, $area, $house, $email, $password);
                if (mysqli_stmt_execute($stmt)) {
                    $msg = "Customer added successfully.";
                    $msg_type = "success";
                } else {
                    $msg = "Error adding customer: " . mysqli_error($conn);
                    $msg_type = "danger";
                }
            }
        }
    }
}

// Search and Filter Logic
$search = isset($_GET['search']) ? sanitize_input($_GET['search']) : '';
$status_filter = isset($_GET['status']) ? sanitize_input($_GET['status']) : '';

$search_query = "";
if (!empty($search)) {
    $search_query .= " AND (customer_name LIKE '%$search%' OR customer_phone LIKE '%$search%' OR meter_number LIKE '%$search%')";
}
if (!empty($status_filter)) {
    $search_query .= " AND account_status = '$status_filter'";
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Manage Customers</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <?php include "../includes/admin_header.php"; ?>
    <div class="main-content">
        <div class="d-flex justify-content-between mb-4">
            <h2>Manage Customers</h2>
        </div>

        <?php if ($msg): ?>
            <div class='alert alert-<?php echo isset($msg_type) ? $msg_type : 'info'; ?> alert-dismissible fade show'
                role='alert'>
                <?php echo $msg; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <!-- Customer Form -->
        <div class="card mb-4 shadow-sm">
            <div class="card-header bg-success text-white">
                <?php echo $edit_mode ? "Edit Customer" : "Add New Customer"; ?>
            </div>
            <div class="card-body">
                <form method="post" class="row g-3">
                    <input type="hidden" name="customer_id"
                        value="<?php echo htmlspecialchars($customer_data['customer_id']); ?>">
                    <div class="col-md-4">
                        <label>Name</label>
                        <input type="text" name="name" class="form-control"
                            value="<?php echo htmlspecialchars($customer_data['customer_name']); ?>" required>
                    </div>
                    <div class="col-md-4">
                        <label>Phone</label>
                        <input type="text" name="phone" class="form-control"
                            value="<?php echo htmlspecialchars($customer_data['customer_phone']); ?>" required
                            pattern="[0-9]+" title="Please enter only numbers" inputmode="numeric">
                    </div>
                    <div class="col-md-4">
                        <label>Meter Number</label>
                        <input type="text" name="meter" class="form-control"
                            value="<?php echo htmlspecialchars($customer_data['meter_number']); ?>" required>
                    </div>
                    <div class="col-md-4">
                        <label>District</label>
                        <input type="text" name="district" class="form-control"
                            value="<?php echo htmlspecialchars($customer_data['district']); ?>" required>
                    </div>
                    <div class="col-md-4">
                        <label>Area</label>
                        <input type="text" name="area" class="form-control"
                            value="<?php echo htmlspecialchars($customer_data['area']); ?>" required>
                    </div>
                    <div class="col-md-4">
                        <label>House No</label>
                        <input type="text" name="house" class="form-control"
                            value="<?php echo htmlspecialchars($customer_data['house_number']); ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control"
                            value="<?php echo htmlspecialchars($customer_data['email']); ?>">
                    </div>
                    <div class="col-md-6">
                        <label>Password</label>
                        <input type="text" name="password" class="form-control"
                            value="<?php echo htmlspecialchars($customer_data['password']); ?>" required>
                    </div>
                    <div class="col-12">
                        <button type="submit" name="save_customer" class="btn btn-success">
                            <?php echo $edit_mode ? "Update Customer" : "Register Customer"; ?>
                        </button>
                        <?php if ($edit_mode): ?>
                            <a href="manage_customers.php" class="btn btn-secondary">Cancel</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>

        <!-- Search and Filter -->
        <div class="card mb-4 shadow-sm">
            <div class="card-body">
                <form method="get" class="row g-3 align-items-end">
                    <div class="col-md-5">
                        <label class="form-label">Search</label>
                        <input type="text" name="search" class="form-control" placeholder="Name, Phone, or Meter Number"
                            value="<?php echo htmlspecialchars($search); ?>">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="">All Statuses</option>
                            <option value="active" <?php echo ($status_filter == 'active') ? 'selected' : ''; ?>>Active
                            </option>
                            <option value="suspended" <?php echo ($status_filter == 'suspended') ? 'selected' : ''; ?>>
                                Suspended</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <button type="submit" class="btn btn-primary">Apply Filters</button>
                        <a href="manage_customers.php" class="btn btn-outline-secondary">Clear</a>
                    </div>
                </form>
            </div>
        </div>

        <!-- Customer List -->
        <div class="card shadow-sm">
            <div class="card-body">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Meter</th>
                            <th>Phone</th>
                            <th>Address</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sql = "SELECT * FROM customers WHERE 1=1 $search_query ORDER BY customer_id ASC";
                        $res = mysqli_query($conn, $sql);
                        while ($row = mysqli_fetch_assoc($res)) {
                            echo "<tr>";
                            echo "<td>" . $row['customer_id'] . "</td>";
                            echo "<td>" . $row['customer_name'] . "</td>";
                            echo "<td>" . $row['meter_number'] . "</td>";
                            echo "<td>" . $row['customer_phone'] . "</td>";
                            echo "<td>" . $row['district'] . ", " . $row['area'] . "</td>";
                            echo "<td>" . $row['account_status'] . "</td>";
                            echo "<td>
                                <a href='manage_customers.php?action=edit&id=" . $row['customer_id'] . "' class='btn btn-sm btn-primary'>Edit</a>
                                <a href='manage_customers.php?action=delete&id=" . $row['customer_id'] . "' class='btn btn-sm btn-danger' onclick='return confirm(\"Are you sure?\");'>Delete</a>
                            </td>";
                            echo "</tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>

</html>