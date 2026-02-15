<?php
session_start();
require_once "../includes/config.php";
require_once "../includes/functions.php";
check_login();

$message = "";
$error = "";
$customer_id = $_SESSION['id'];

// --- HANDLE DELETE ---
if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);
    // Verify ownership and status
    $check_sql = "SELECT status FROM complaints WHERE complaint_id = ? AND customer_id = ?";
    if ($stmt = mysqli_prepare($conn, $check_sql)) {
        mysqli_stmt_bind_param($stmt, "ii", $delete_id, $customer_id);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        if ($row = mysqli_fetch_assoc($res)) {
            if ($row['status'] == 'pending') {
                $del_sql = "DELETE FROM complaints WHERE complaint_id = ?";
                if ($del_stmt = mysqli_prepare($conn, $del_sql)) {
                    mysqli_stmt_bind_param($del_stmt, "i", $delete_id);
                    if (mysqli_stmt_execute($del_stmt)) {
                        header("location: submit_complaint.php?msg=deleted");
                        exit;
                    }
                }
            } else {
                $error = "Only pending complaints can be deleted.";
            }
        }
    }
}

// --- HANDLE EDIT FETCH ---
$edit_id = 0;
$edit_type = "";
$edit_desc = "";
if (isset($_GET['edit_id'])) {
    $edit_id = intval($_GET['edit_id']);
    $fetch_sql = "SELECT * FROM complaints WHERE complaint_id = ? AND customer_id = ? AND status = 'pending'";
    if ($stmt = mysqli_prepare($conn, $fetch_sql)) {
        mysqli_stmt_bind_param($stmt, "ii", $edit_id, $customer_id);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        if ($row = mysqli_fetch_assoc($res)) {
            $edit_type = $row['complaint_type'];
            $edit_desc = $row['description'];
        } else {
            $error = "Cannot edit this complaint (it might be resolved or not yours).";
            $edit_id = 0;
        }
    }
}

if (isset($_GET['msg']) && $_GET['msg'] == 'deleted') {
    $message = "Complaint deleted successfully.";
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $type = sanitize_input($_POST['complaint_type']);
    $desc = sanitize_input($_POST['description']);
    $complaint_id = isset($_POST['complaint_id']) ? intval($_POST['complaint_id']) : 0;

    if (empty($desc) || empty($type)) {
        $error = "Please fill in all fields.";
    } else {
        if ($complaint_id > 0) {
            // UPDATE Logic
            $sql = "UPDATE complaints SET complaint_type = ?, description = ? WHERE complaint_id = ? AND customer_id = ? AND status = 'pending'";
            if ($stmt = mysqli_prepare($conn, $sql)) {
                mysqli_stmt_bind_param($stmt, "ssii", $type, $desc, $complaint_id, $customer_id);
                if (mysqli_stmt_execute($stmt)) {
                    $message = "Complaint updated successfully.";
                    $edit_id = 0; // Exit edit mode
                } else {
                    $error = "Update failed. Please try again.";
                }
            }
        } else {
            // INSERT Logic
            $sql = "INSERT INTO complaints (customer_id, complaint_type, description) VALUES (?, ?, ?)";
            if ($stmt = mysqli_prepare($conn, $sql)) {
                mysqli_stmt_bind_param($stmt, "iss", $customer_id, $type, $desc);
                if (mysqli_stmt_execute($stmt)) {
                    $message = "Complaint submitted successfully. We will check it shortly.";
                } else {
                    $error = "Something went wrong. Please try again.";
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Submit Complaint</title>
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

        .form-control,
        .form-select {
            background-color: #0f172a;
            border-color: #334155;
            color: white;
        }

        .form-control:focus,
        .form-select:focus {
            background-color: #0f172a;
            color: white;
            border-color: #334155;
            box-shadow: none;
            outline: none;
        }
    </style>
</head>

<body>
    <?php include "../includes/customer_header.php"; ?>
    <div class="container pb-5">
        <div class="row justify-content-center">
            <div class="col-md-10">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white d-flex justify-content-between">
                        <h4 class="mb-0"><?php echo $edit_id > 0 ? 'Edit Complaint' : 'Submit a Complaint'; ?></h4>
                        <?php if ($edit_id > 0): ?>
                            <a href="submit_complaint.php" class="btn btn-sm btn-light">Cancel Edit</a>
                        <?php endif; ?>
                    </div>
                    <div class="card-body p-4">
                        <?php if ($message): ?>
                            <div class="alert alert-success"><?php echo $message; ?></div>
                        <?php endif; ?>
                        <?php if ($error): ?>
                            <div class="alert alert-danger"><?php echo $error; ?></div>
                        <?php endif; ?>

                        <form method="post" action="submit_complaint.php">
                            <?php if ($edit_id > 0): ?>
                                <input type="hidden" name="complaint_id" value="<?php echo $edit_id; ?>">
                            <?php endif; ?>
                            <div class="mb-3">
                                <label class="form-label">Complaint Type</label>
                                <select name="complaint_type" class="form-select" required>
                                    <option value="">Select Type...</option>
                                    <option value="meter_fault" <?php echo ($edit_type == 'meter_fault') ? 'selected' : ''; ?>>Meter Fault</option>
                                    <option value="billing_error" <?php echo ($edit_type == 'billing_error') ? 'selected' : ''; ?>>Billing Error</option>
                                    <option value="other" <?php echo ($edit_type == 'other') ? 'selected' : ''; ?>>Other
                                    </option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Description</label>
                                <textarea name="description" class="form-control" rows="5" required
                                    placeholder="Describe your issue..."><?php echo htmlspecialchars($edit_desc); ?></textarea>
                            </div>
                            <button type="submit" class="btn btn-<?php echo $edit_id > 0 ? 'primary' : 'success'; ?>">
                                <?php echo $edit_id > 0 ? 'Update Complaint' : 'Submit Complaint'; ?>
                            </button>
                        </form>
                    </div>
                </div>

                <div class="card mt-4">
                    <div class="card-header">
                        <h5 class="mb-0">Your Complaints History</h5>
                    </div>
                    <div class="card-body p-0">
                        <table class="table table-dark table-striped mb-0">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Type</th>
                                    <th>Status</th>
                                    <th>Response</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $sql = "SELECT * FROM complaints WHERE customer_id = ? ORDER BY complaint_date DESC";
                                if ($stmt = mysqli_prepare($conn, $sql)) {
                                    mysqli_stmt_bind_param($stmt, "i", $_SESSION['id']);
                                    mysqli_stmt_execute($stmt);
                                    $result = mysqli_stmt_get_result($stmt);
                                    while ($row = mysqli_fetch_assoc($result)) {
                                        echo "<tr>";
                                        echo "<td>" . $row['complaint_date'] . "</td>";
                                        echo "<td>" . ucfirst(str_replace('_', ' ', $row['complaint_type'])) . "</td>";
                                        $statusClass = $row['status'] == 'resolved' ? 'text-success' : ($row['status'] == 'in_progress' ? 'text-info' : 'text-warning');
                                        echo "<td class='$statusClass'>" . ucfirst($row['status']) . "</td>";
                                        echo "<td>" . ($row['admin_response'] ? $row['admin_response'] : '-') . "</td>";
                                        echo "<td>";
                                        if ($row['status'] == 'pending' && $edit_id != $row['complaint_id']) {
                                            echo "<a href='submit_complaint.php?edit_id=" . $row['complaint_id'] . "' class='btn btn-sm btn-outline-primary me-2'>Edit</a>";
                                            echo "<a href='submit_complaint.php?delete_id=" . $row['complaint_id'] . "' class='btn btn-sm btn-outline-danger' onclick='return confirm(\"Are you sure you want to delete this complaint?\")'>Delete</a>";
                                        } else {
                                            echo "-";
                                        }
                                        echo "</td>";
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
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>