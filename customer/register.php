<?php
require_once "../includes/config.php";
require_once "../includes/functions.php";

$name = $phone = $meter = $district = $area = $house = $email = $password = "";
$name_err = $phone_err = $meter_err = $district_err = $area_err = $house_err = $password_err = "";
$msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Validate Name
    if (empty(trim($_POST["name"]))) {
        $name_err = "Please enter your name.";
    } else {
        $name = trim($_POST["name"]);
    }

    // Validate Phone
    if (empty(trim($_POST["phone"]))) {
        $phone_err = "Please enter your phone number.";
    } else {
        $sql = "SELECT customer_id FROM customers WHERE customer_phone = ?";
        if ($stmt = mysqli_prepare($conn, $sql)) {
            mysqli_stmt_bind_param($stmt, "s", $param_phone);
            $param_phone = trim($_POST["phone"]);
            if (mysqli_stmt_execute($stmt)) {
                mysqli_stmt_store_result($stmt);
                if (mysqli_stmt_num_rows($stmt) > 0) {
                    $phone_err = "This phone number is already taken.";
                } else {
                    $phone = trim($_POST["phone"]);
                }
            }
            mysqli_stmt_close($stmt);
        }
    }

    // Validate Meter
    if (empty(trim($_POST["meter"]))) {
        $meter_err = "Please enter your meter number.";
    } else {
        $sql = "SELECT customer_id FROM customers WHERE meter_number = ?";
        if ($stmt = mysqli_prepare($conn, $sql)) {
            mysqli_stmt_bind_param($stmt, "s", $param_meter);
            $param_meter = trim($_POST["meter"]);
            if (mysqli_stmt_execute($stmt)) {
                mysqli_stmt_store_result($stmt);
                if (mysqli_stmt_num_rows($stmt) > 0) {
                    $meter_err = "This meter number is already registered.";
                } else {
                    $meter = trim($_POST["meter"]);
                }
            }
            mysqli_stmt_close($stmt);
        }
    }

    // Other fields (Basic validation)
    $district = trim($_POST["district"]);
    $area = trim($_POST["area"]);
    $house = trim($_POST["house"]);
    $email = trim($_POST["email"]);
    $password = trim($_POST["password"]);

    if (empty($district))
        $district_err = "Please enter district.";
    if (empty($area))
        $area_err = "Please enter area.";
    if (empty($house))
        $house_err = "Please enter house number.";
    if (empty($password))
        $password_err = "Please enter a password.";

    // Check input errors before inserting
    if (empty($name_err) && empty($phone_err) && empty($meter_err) && empty($district_err) && empty($area_err) && empty($house_err) && empty($password_err)) {

        $sql = "INSERT INTO customers (meter_number, customer_name, customer_phone, district, area, house_number, email, password, registration_date) VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())";

        if ($stmt = mysqli_prepare($conn, $sql)) {
            mysqli_stmt_bind_param($stmt, "ssssssss", $meter, $name, $phone, $district, $area, $house, $email, $password);

            if (mysqli_stmt_execute($stmt)) {
                // Redirect to login page
                header("location: ../login.php");
                exit;
            } else {
                $msg = "Something went wrong. Please try again later.";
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
    <title>Register - Electric Billing</title>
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

<body class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-lg border-0 rounded-lg">
                    <div class="card-body p-5">
                        <div class="text-center mb-4">
                            <h2 class="fw-bold text-primary">Create Account</h2>
                            <p class="text-muted">Register for a new customer account.</p>
                        </div>

                        <?php if ($msg)
                            echo "<div class='alert alert-danger'>$msg</div>"; ?>

                        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Full Name</label>
                                    <input type="text" name="name"
                                        class="form-control <?php echo (!empty($name_err)) ? 'is-invalid' : ''; ?>"
                                        value="<?php echo $name; ?>">
                                    <div class="invalid-feedback"><?php echo $name_err; ?></div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Phone Number</label>
                                    <input type="text" name="phone"
                                        class="form-control <?php echo (!empty($phone_err)) ? 'is-invalid' : ''; ?>"
                                        value="<?php echo $phone; ?>">
                                    <div class="invalid-feedback"><?php echo $phone_err; ?></div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Meter Number</label>
                                    <input type="text" name="meter"
                                        class="form-control <?php echo (!empty($meter_err)) ? 'is-invalid' : ''; ?>"
                                        value="<?php echo $meter; ?>">
                                    <div class="invalid-feedback"><?php echo $meter_err; ?></div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Email (Optional)</label>
                                    <input type="email" name="email" class="form-control" value="<?php echo $email; ?>">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">District</label>
                                    <input type="text" name="district"
                                        class="form-control <?php echo (!empty($district_err)) ? 'is-invalid' : ''; ?>"
                                        value="<?php echo $district; ?>">
                                    <div class="invalid-feedback"><?php echo $district_err; ?></div>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Area</label>
                                    <input type="text" name="area"
                                        class="form-control <?php echo (!empty($area_err)) ? 'is-invalid' : ''; ?>"
                                        value="<?php echo $area; ?>">
                                    <div class="invalid-feedback"><?php echo $area_err; ?></div>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">House Number</label>
                                    <input type="text" name="house"
                                        class="form-control <?php echo (!empty($house_err)) ? 'is-invalid' : ''; ?>"
                                        value="<?php echo $house; ?>">
                                    <div class="invalid-feedback"><?php echo $house_err; ?></div>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Password</label>
                                    <input type="password" name="password"
                                        class="form-control <?php echo (!empty($password_err)) ? 'is-invalid' : ''; ?>"
                                        value="<?php echo $password; ?>">
                                    <div class="invalid-feedback"><?php echo $password_err; ?></div>
                                </div>
                                <div class="col-12 mt-4">
                                    <button type="submit" class="btn btn-primary btn-lg w-100">Register</button>
                                </div>
                                <div class="col-12 text-center mt-3">
                                    <a href="../login.php" class="text-decoration-none text-muted">Already have an
                                        account?
                                        Login</a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>