<?php
require_once "../includes/config.php";

$username_email = "";
$username_email_err = $message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (empty(trim($_POST["username_email"]))) {
        $username_email_err = "Please enter your username or email.";
    } else {
        $username_email = trim($_POST["username_email"]);
    }

    if (empty($username_email_err)) {
        // Check in admins table
        $sql = "SELECT admin_id, password FROM admins WHERE username = ? OR email = ?";
        if ($stmt = mysqli_prepare($conn, $sql)) {
            mysqli_stmt_bind_param($stmt, "ss", $param_val, $param_val);
            $param_val = $username_email;

            if (mysqli_stmt_execute($stmt)) {
                mysqli_stmt_store_result($stmt);
                if (mysqli_stmt_num_rows($stmt) == 1) {
                    if (isset($_POST['new_password']) && !empty($_POST['new_password'])) {
                        $new_password = trim($_POST['new_password']);
                        $update_sql = "UPDATE admins SET password = ? WHERE username = ? OR email = ?";
                        if ($update_stmt = mysqli_prepare($conn, $update_sql)) {
                            mysqli_stmt_bind_param($update_stmt, "sss", $new_password, $param_val, $param_val);
                            if (mysqli_stmt_execute($update_stmt)) {
                                $message = "Password updated successfully. <a href='../admin_login.php'>Login here</a>";
                            }
                            mysqli_stmt_close($update_stmt);
                        }
                    } else {
                        $show_reset_form = true;
                    }

                } else {
                    $username_email_err = "No admin account found with that username or email.";
                }
            }
            mysqli_stmt_close($stmt);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Forgot Password</title>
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

        .form-control {
            background-color: #0f172a;
            border: 1px solid #334155;
            color: white;
        }

        .form-control:focus {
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
                            <h2 class="fw-bold text-primary">Admin Reset</h2>
                        </div>

                        <?php if (!empty($message))
                            echo '<div class="alert alert-success text-center">' . $message . '</div>'; ?>

                        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
                            <div class="mb-3">
                                <label class="form-label">Username or Email</label>
                                <input type="text" name="username_email" class="form-control"
                                    value="<?php echo $username_email; ?>">
                                <span class="text-danger small"><?php echo $username_email_err; ?></span>
                            </div>

                            <?php if (isset($show_reset_form) && $show_reset_form): ?>
                                <div class="mb-3">
                                    <label class="form-label">New Password</label>
                                    <input type="text" name="new_password" class="form-control"
                                        placeholder="Enter new password">
                                </div>
                            <?php endif; ?>

                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary">
                                    <?php echo (isset($show_reset_form)) ? "Reset Password" : "Verify Account"; ?>
                                </button>
                            </div>
                            <div class="text-center mt-3">
                                <a href="../admin_login.php" class="text-decoration-none text-muted">Back to Login</a>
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