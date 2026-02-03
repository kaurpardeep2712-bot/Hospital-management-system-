<?php 
include('component/header.php');
// include('db_connect.php'); // Ensure DB connection is available

error_reporting(E_ALL);
ini_set('display_errors', 1);

// Check if ID is provided
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    $sql = "SELECT * FROM patient_detail WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();
    } else {
        echo "<div class='alert alert-danger text-center'>Patient not found.</div>";
        exit;
    }
} else {
    echo "<div class='alert alert-danger text-center'>No patient ID provided.</div>";
    exit;
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $patientname = $_POST['patientname'];
    $fathername = $_POST['fathername'];
    $age = $_POST['age'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $bloodgroup = $_POST['bloodgroup'];
    $services = $_POST['services'];
    $allergies = $_POST['allergies'];

    // Initialize image variable with existing image
    $image = $row['image'] ?? '';

    // Handle file upload safely
    if (isset($_FILES['image']) && is_uploaded_file($_FILES['image']['tmp_name'])) {

        $targetDir = "uploads/";
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true); // Create uploads folder if missing
        }

        $imageName = time() . '_' . basename($_FILES["image"]["name"]);
        $targetFile = $targetDir . $imageName;

        // Validate the uploaded file is an image
        $check = @getimagesize($_FILES["image"]["tmp_name"]);
        if ($check === false) {
            echo "<div class='alert alert-danger text-center'>File is not a valid image.</div>";
            exit;
        }

        // Move uploaded file
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile)) {
            $image = $imageName; // Set new image
        } else {
            echo "<div class='alert alert-danger text-center'>Error uploading image.</div>";
            exit;
        }
    }

    // Update patient details
    $update_sql = "UPDATE patient_detail SET 
        patientname=?, fathername=?, age=?, email=?, phone=?, address=?, 
        bloodgroup=?, services=?, allergies=?, image=? 
        WHERE id=?";

    $stmt = $conn->prepare($update_sql);
    $stmt->bind_param("ssisssssssi", 
        $patientname, $fathername, $age, $email, $phone, $address, 
        $bloodgroup, $services, $allergies, $image, $id
    );

    if ($stmt->execute()) {
        header("Location: patient_dashboard.php");
        exit;
    } else {
        echo "<div class='alert alert-danger text-center'>Error updating record: " . $conn->error . "</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Patient</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #74ebd5, #ACB6E5);
            min-height: 100vh;
            font-family: 'Segoe UI', sans-serif;
        }
        .card {
            background-color: #ffffff;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
        }
        h2 { color: #3a3a3a; }
        .form-label { font-weight: 600; }
        .btn-success {
            background-color: #28a745;
            border: none;
            font-weight: bold;
        }
        .btn-success:hover { background-color: #218838; }
        .image-preview {
            max-width: 100px;
            max-height: 100px;
            object-fit: cover;
            border-radius: 8px;
            margin-top: 10px;
        }
    </style>
</head>

<body>
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <h2 class="text-center mb-4">Edit Patient</h2>
                <form method="post" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="form-label">Patient Name</label>
                        <input type="text" name="patientname" class="form-control" value="<?php echo htmlspecialchars($row['patientname']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Father Name</label>
                        <input type="text" name="fathername" class="form-control" value="<?php echo htmlspecialchars($row['fathername']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Age</label>
                        <input type="number" name="age" class="form-control" value="<?php echo htmlspecialchars($row['age']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($row['email']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Phone</label>
                        <input type="text" name="phone" class="form-control" value="<?php echo htmlspecialchars($row['phone']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Address</label>
                        <input type="text" name="address" class="form-control" value="<?php echo htmlspecialchars($row['address']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Blood Group</label>
                        <input type="text" name="bloodgroup" class="form-control" value="<?php echo htmlspecialchars($row['bloodgroup']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Services</label>
                        <input type="text" name="services" class="form-control" value="<?php echo htmlspecialchars($row['services']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Allergies</label>
                        <input type="text" name="allergies" class="form-control" value="<?php echo htmlspecialchars($row['allergies']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Upload Image</label>
                        <input type="file" name="image" class="form-control">
                        <?php if (!empty($row['image'])): ?>
                            <div class="mt-2">
                                <img src="uploads/<?php echo htmlspecialchars($row['image']); ?>" class="image-preview" alt="Current Patient Image">
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="text-center">
                        <button type="submit" class="btn btn-success px-5">Update Patient</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
</body>
</html>
