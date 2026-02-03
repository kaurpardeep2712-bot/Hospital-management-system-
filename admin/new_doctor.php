<?php
include('header.php');
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $createpassword = $_POST['createpassword'];

    // Escape user inputs to prevent SQL injection
    $email = $conn->real_escape_string($email);
    $createpassword = $conn->real_escape_string($createpassword);

    // Use the correct column name in your table!
    $sql = "INSERT INTO doctor (email, createpassword) VALUES ('$email', '$createpassword')";
    $result = $conn->query($sql);

    if (!$result) {
        die("Query failed: " . $conn->error);
    } else {
        header("location:doctor_reg1.php");
    }
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <!-- Header -->
    <div class="container-fluid  text-center mt-5">
        <h1>ADD NEW DOCTOR</h1>
    </div>

    <!-- Page Background Behind Form -->
    <div class="form-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-6 col-lg-5">

                    <!-- Login Form -->
                    <form class="primary-shadow" action="" method="post">
                        <div class="text-center mb-4">
                            <h4 class="text-success">--- ADD NEW DOCTOR ---</h4>
                        </div>

                        <!-- email input -->
                        <div class="mb-3">
                            <label for="inputemail" class="form-label">Email</label>
                            <input type="email" class="form-control" id="inputemail" name="email" required>
                        </div>
                        <!-- Password input -->
                        <div class="mb-3">
                            <label for="inputcreatePassword" class="form-label">createPassword</label>
                            <input type="createpassword" class="form-control" id="inputcreatePassword" name="createpassword" required>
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