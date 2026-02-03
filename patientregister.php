<?php
include('component/header.php');
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="/hospital/css/patientregister.css">
</head>

<body>
    <!-- Header -->
    <div class="container-fluid login-header text-center ">
        <h1>PATIENT REGISTER</h1>
    </div>

    <!--  Page Background Behind Form -->
    <div class="form-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-6 col-lg-5">
                    <form class="primary-shadow" action="" method="post">
                        <div class=" text-center mb-4">
                            <h4 class="text-success">--- Patient ---</h4>
                        </div>
                        <?php
                        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                            $username = $_POST['username'];
                            $email = $_POST['email'];
                            $password = $_POST['password'];

                            $check_email_sql = "SELECT * FROM patient WHERE email='$email'";

                            $email_result = $conn->query($check_email_sql);

                            if ($email_result->num_rows > 0) {
                                echo " Email already exists.";
                            } else {
                                $sql = "INSERT INTO patient (username,email,password) VALUES('$username','$email','$password')";

                                if ($conn->query($sql) === TRUE) {
                                    header("location:patientlogin.php");
                                  
                                } else {
                                    echo "Something went wrong. please try again later.";
                                }
                            }
                        }
                        ?>

                        <div class="mb-3">
                            <label for="inputUsername" class="form-label">Username</label>
                            <input type="text" class="form-control" id="inputUsername" placeholder="Enter your username" name="username">
                        </div>
                        <div class="mb-3">
                            <label for="inputEmail" class="form-label">Email</label>
                            <input type="email" class="form-control" id="inputEmail" placeholder="Enter your Email" name="email">
                        </div>
                        <div class="mb-3">
                            <label for="inputPassword" class="form-label">Password</label>
                            <input type="password" class="form-control" id="inputPassword" placeholder="Enter your password" name="password">
                        </div>
                        <div class="d-grid mb-3">
                            <button type="submit" class="btn btn-success">Register</button>
                        </div>

                        <div class="text-center">
                            <p class="mb-0">Already have an account?
                                <a href="" class="text-decoration-none text-primary">login</a>
                            </p>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

</body>

</html>

</body>