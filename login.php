<?php
session_start();

// Check if already logged in
if (isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true) {
    header("location: customer/dashboard.php"); // Customer
    exit;
}
if (isset($_SESSION["admin_loggedin"]) && $_SESSION["admin_loggedin"] === true) {
    header("location: admin/dashboard.php"); // Admin
    exit;
}

require_once "includes/config.php";
require_once "includes/functions.php";

$username = $password = $role = "";
$username_err = $password_err = $login_err = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Check Role
    if (empty($_POST["role"])) {
        $login_err = "Please select a role.";
    } else {
        $role = $_POST["role"];
    }

    // Validate Username
    if (empty(trim($_POST["username"]))) {
        $username_err = "Please enter username/phone.";
    } else {
        $username = trim($_POST["username"]);
    }

    // Validate Password
    if (empty(trim($_POST["password"]))) {
        $password_err = "Please enter your password.";
    } else {
        $password = trim($_POST["password"]);
    }

    // Validate Credentials
    if (empty($username_err) && empty($password_err) && empty($login_err)) {

        if ($role == 'admin') {
            // ADMIN LOGIN
            $sql = "SELECT admin_id, username, password, role FROM admins WHERE username = ?";
            if ($stmt = mysqli_prepare($conn, $sql)) {
                mysqli_stmt_bind_param($stmt, "s", $param_username);
                $param_username = $username;

                if (mysqli_stmt_execute($stmt)) {
                    mysqli_stmt_store_result($stmt);
                    if (mysqli_stmt_num_rows($stmt) == 1) {
                        mysqli_stmt_bind_result($stmt, $id, $username, $stored_password, $admin_role);
                        if (mysqli_stmt_fetch($stmt)) {
                            if ($password === $stored_password) {
                                $_SESSION["admin_loggedin"] = true;
                                $_SESSION["admin_id"] = $id;
                                $_SESSION["admin_username"] = $username;
                                $_SESSION["role"] = $admin_role;
                                header("location: admin/dashboard.php");
                                exit;
                            } else {
                                $login_err = "Invalid username or password.";
                            }
                        }
                    } else {
                        $login_err = "Invalid username or password.";
                    }
                } else {
                    $login_err = "Oops! Something went wrong.";
                }
                mysqli_stmt_close($stmt);
            }

        } else {
            // CUSTOMER LOGIN
            $sql = "SELECT customer_id, customer_name, meter_number, password FROM customers WHERE customer_phone = ? OR meter_number = ?";
            if ($stmt = mysqli_prepare($conn, $sql)) {
                mysqli_stmt_bind_param($stmt, "ss", $param_username, $param_username);
                $param_username = $username;

                if (mysqli_stmt_execute($stmt)) {
                    mysqli_stmt_store_result($stmt);
                    if (mysqli_stmt_num_rows($stmt) == 1) {
                        mysqli_stmt_bind_result($stmt, $id, $customer_name, $meter_number, $stored_password);
                        if (mysqli_stmt_fetch($stmt)) {
                            if ($password === $stored_password) {
                                $_SESSION["loggedin"] = true;
                                $_SESSION["id"] = $id;
                                $_SESSION["customer_name"] = $customer_name;
                                $_SESSION["meter_number"] = $meter_number;
                                header("location: customer/dashboard.php");
                                exit;
                            } else {
                                $login_err = "Invalid username or password.";
                            }
                        }
                    } else {
                        $login_err = "Invalid username or password.";
                    }
                } else {
                    $login_err = "Oops! Something went wrong.";
                }
                mysqli_stmt_close($stmt);
            }
        }
    }
    mysqli_close($conn);
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Unified Login - Electric Billing</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 100%);
            color: #f8fafc;
        }

        .card {
            background-color: rgba(30, 41, 59, 0.8);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: white;
        }

        .form-control,
        .form-select {
            background-color: #0f172a;
            border: 1px solid #334155;
            color: white;
        }

        .form-control:focus,
        .form-select:focus {
            background-color: #0f172a;
            color: white;
            border-color: #6366f1;
            box-shadow: 0 0 0 0.25rem rgba(99, 102, 241, 0.25);
        }
    </style>
</head>

<body class="d-flex align-items-center min-vh-100">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-4">
                <div class="card shadow-lg border-0 rounded-lg">
                    <div class="card-body p-5">
                        <div class="text-center mb-4">
                            <h2 class="fw-bold text-primary">Welcome Back</h2>
                            <p class="text-muted">Please select your role and login.</p>
                        </div>

                        <?php
                        if (!empty($login_err)) {
                            echo '<div class="alert alert-danger text-center">' . $login_err . '</div>';
                        }
                        ?>

                        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
                            <div class="mb-3">
                                <label class="form-label">Role</label>
                                <select name="role" class="form-select">
                                    <option value="customer" <?php echo ($role == 'customer') ? 'selected' : ''; ?>>
                                        Customer</option>
                                    <option value="admin" <?php echo ($role == 'admin') ? 'selected' : ''; ?>>Admin
                                    </option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Username / Phone / Meter</label>
                                <input type="text" name="username"
                                    class="form-control <?php echo (!empty($username_err)) ? 'is-invalid' : ''; ?>"
                                    value="<?php echo $username; ?>">
                                <div class="invalid-feedback"><?php echo $username_err; ?></div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Password</label>
                                <input type="password" name="password"
                                    class="form-control <?php echo (!empty($password_err)) ? 'is-invalid' : ''; ?>">
                                <div class="invalid-feedback"><?php echo $password_err; ?></div>
                            </div>
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary btn-lg">Login</button>
                            </div>
                            <div class="text-center mt-3">
                                <a href="customer/forgot_password.php" class="text-decoration-none text-muted">Forgot
                                    Password?</a>
                            </div>
                            <div class="text-center mt-2">
                                <a href="customer/register.php" class="text-decoration-none text-primary">Create New
                                    Account</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>