<?php
include('header.php'); // Assumes database connection is in header.php

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Fetch doctor details
    $sql = "SELECT * FROM doctor WHERE id = $id";
    $result = $conn->query($sql);

    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();
    } else {
        echo "Doctor not found.";
        exit;
    }
} else {
    echo "No doctor ID provided.";
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST['email'];
    $createpassword = $_POST['createpassword'];



    // Update doctor
    $update_sql = "UPDATE doctor SET
        
        email = '$email',
        createpassword='$createpassword'
        WHERE id = $id";

    if ($conn->query($update_sql) === TRUE) {
        echo "<div class='alert alert-success mt-3'>Doctor updated successfully. <a href='doctor_reg1.php'>Go back</a></div>";
        exit;
    } else {
        echo "Error updating record: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Edit Doctor</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(to right, #eef2f3, #8e9eab);
        }

        .form-container {
            background: #fff;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
            max-width: 700px;
            margin: 50px auto;
        }

        .form-container h2 {
            color: #007bff;
            margin-bottom: 25px;
        }

        .form-group label {
            font-weight: 600;
        }
    </style>
</head>

<body>
    <div class="form-container">
        <h2>Edit Doctor Details</h2>
        <form method="post" enctype="multipart/form-data">
            <!-- email -->
            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($row['email']); ?>" required>
            </div>
            <!-- createpassword -->
            <div class="mb-3">
                <label>PASSWORD</label>
                <input type="createpassword" name="createpassword" class="form-control" value="<?php echo htmlspecialchars($row['createpassword']); ?>" required>
            </div>
            <button type="submit" class="btn btn-primary">Update Doctor</button>
        </form>
    </div>

</body>

</html>