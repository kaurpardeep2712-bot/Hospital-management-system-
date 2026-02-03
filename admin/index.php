<?php
session_start();  // Start the session to manage login state
// Include the database connection file
include('db_connect.php'); // Ensure the file exists and the path is correct
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="patientlogin.css">
</head>

<body>
    <!-- Header -->
    <div class="container-fluid  text-center mt-5">
        <h1>Admin Login</h1>
    </div>

    <!-- Page Background Behind Form -->
    <div class="form-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-6 col-lg-5">

                    <!-- Login Form -->
                    <form class="primary-shadow" action="" method="post">
                        <div class="text-center mb-4">
                            <h4 class="text-success">--- Admin LOGIN ---</h4>
                        </div>
                        <?php
                        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                            $username = $_POST['username'];
                            $password = $_POST['password'];

                            // Basic email format validation

                            $sql = "SELECT * FROM admin WHERE username = '$username' AND password = '$password'";
                            $result = $conn->query($sql);

                            if ($result && $result->num_rows > 0) {
                                header("location:patient_reg1.php");
                            } else {
                                echo '<div class="alert alert-danger" role="alert">Invalid credentials. Please try again.</div>';
                            }
                        }
                        ?>
                        <!-- Username input -->
                        <div class="mb-3">
                            <label for="inputUsername" class="form-label">Username</label>
                            <input type="text" class="form-control" id="inputUsername" name="username" required>
                        </div>

                        <!-- Password input -->
                        <div class="mb-3">
                            <label for="inputPassword" class="form-label">Password</label>
                            <input type="password" class="form-control" id="inputPassword" name="password" required>
                        </div>

                        <!-- Submit button -->
                        <div class="d-grid mb-3 mt-4">
                            <button type="submit" class="btn btn-success" name="login">Login</button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>

</body>

</html>