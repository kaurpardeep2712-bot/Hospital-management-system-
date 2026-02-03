<?php
include('component/header.php');
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/hospital/css/patientlogin.css">
</head>

<body>
    <!-- Header -->
    <div class="container-fluid login-header text-center patient">
        <h1>Patient Login</h1>
    </div>

    <!-- Page Background Behind Form -->
    <div class="form-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-6 col-lg-5">
                    <form class="primary-shadow" action="" method="post">
                        <div class="text-center mb-4">
                            <h4 class="text-success">--- Patient LOGIN ---</h4>
                        </div>

                        <?php
                        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                            $email = trim($_POST['email']);
                            $password = trim($_POST['password']);

                            // Basic email format validation
                            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                                echo '<div class="alert alert-warning" role="alert">Invalid email format!</div>';
                            } else {
                                $sql = "SELECT * FROM patient WHERE email = '$email' AND password = '$password'";
                                $result = $conn->query($sql);

                                if ($result && $result->num_rows > 0) {
                                    $_SESSION["email"] = $email;
                                    header("Location: check_patient_dashboard.php");
                                    exit;
                                } else {
                                    echo '<div class="alert alert-danger" role="alert">Invalid credentials. Please try again.</div>';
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
                            <input type="password" class="form-control" id="inputPassword" name="password" required>
                        </div>

                        <div class="d-grid mb-3 mt-4">
                            <button type="submit" class="btn btn-success">Login</button>
                        </div>

                        <div class="text-center">
                            <p class="mb-0">Don't have an account?
                                <a href="patient.php" class="text-decoration-none text-primary">Register</a>
                            </p>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

</body>

</html>