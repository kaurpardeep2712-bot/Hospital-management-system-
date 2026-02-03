<?php
include('./component/header2.php'); // Session + DB connection assumed to be included
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Doctor Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/hospital/css/doctlogin.css">
</head>

<body>
    <div class="container-fluid login-header text-center doctor">
        <h1>Doctor Login</h1>
    </div>

    <div class="form-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-6 col-lg-5">
                    <form class="primary-shadow" method="POST">
                        <div class="text-center mb-4">
                            <h4 class="text-success">--- DOCTOR LOGIN ---</h4>
                        </div>

                        <?php
                        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                            $email = trim($_POST['email']);
                            $createpassword = trim($_POST['createpassword']);

                            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                                echo '<div class="alert alert-warning">Invalid email format.</div>';
                            } else {
                                // Basic query with plain-text password check
                                $sql = "SELECT * FROM doctor WHERE email = '$email' AND createpassword = '$createpassword'";
                                $result = $conn->query($sql);

                                if ($result && $result->num_rows > 0) {
                                    $_SESSION['email'] = $email;
                                    header("Location:check_doctor_dashboard.php");
                                    exit;
                                } else {
                                    echo '<div class="alert alert-danger">Incorrect email or password.</div>';
                                }
                            }
                        }
                        ?>

                        <div class="mb-3">
                            <label for="inputEmail" class="form-label">Email</label>
                            <input type="email" class="form-control" id="inputEmail" name="email" required>
                        </div>

                        <div class="mb-3">
                            <label for="inputPassword" class="form-label">Password</label>
                            <input type="password" class="form-control" id="inputPassword" name="createpassword" required>
                        </div>

                        <div class="d-grid mb-3 mt-4">
                            <button type="submit" class="btn btn-success">Login</button>
                        </div>

                        <div class="text-center">
                            <p class="mb-0">Don't have an account?
                                <a href="./component/doctor_detail.php" class="text-decoration-none text-primary">Register</a>
                            </p>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

</body>

</html>