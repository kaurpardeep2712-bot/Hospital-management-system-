<?php
include('component/header.php'); // Assumes $conn is initialized here

if (!isset($_GET['id'])) {
    die("No doctor ID provided.");
}

$id = intval($_GET['id']); // sanitize input

// Fetch doctor details
$sql = "SELECT * FROM doctor_detail WHERE id = $id";
$result = $conn->query($sql);

if ($result->num_rows !== 1) {
    die("Doctor not found.");
}

$row = $result->fetch_assoc();

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $doctorname = $_POST['doctorname'];
    $specialization = $_POST['specialization'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $gender = $_POST['gender'];
    $dob = $_POST['dob'];
    $experience = $_POST['experience'];
    $qualification = $_POST['qualification'];

    $image = $row['doctorimage']; // Default to existing image

    // Handle image upload
    if (!empty($_FILES['doctorimage']['name'])) {
        $targetDir = "uploads/";
        $imageName = time() . '_' . basename($_FILES["doctorimage"]["name"]);
        $targetFile = $targetDir . $imageName;

        // Check file extension
        $fileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));
        $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'];

        if (in_array($fileType, $allowedTypes)) {
            if (move_uploaded_file($_FILES["doctorimage"]["tmp_name"], $targetFile)) {
                $image = $imageName;
            } else {
                echo "<div class='alert alert-danger text-center'>Image upload failed.</div>";
            }
        } else {
            echo "<div class='alert alert-warning text-center'>Invalid image file type.</div>";
        }
    }

    // Update doctor info
    $update_sql = "UPDATE doctor_detail SET
        doctorname = '$doctorname',
        specialization = '$specialization',
        email = '$email',
        phone = '$phone',
        gender = '$gender',
        dob = '$dob',
        experience = '$experience',
        qualification = '$qualification',
        doctorimage = '$image'
        WHERE id = $id";

    if ($conn->query($update_sql) === TRUE) {
        header('Location: doctor_dashboard.php');
        exit;
    } else {
        echo "Error updating record: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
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
        <div class="mb-3">
            <label>Doctor Name</label>
            <input type="text" name="doctorname" class="form-control" value="<?php echo htmlspecialchars($row['doctorname']); ?>" required>
        </div>
        <div class="mb-3">
            <label>Specialization</label>
            <input type="text" name="specialization" class="form-control" value="<?php echo htmlspecialchars($row['specialization']); ?>" required>
        </div>
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($row['email']); ?>" required>
        </div>
        <div class="mb-3">
            <label>Phone</label>
            <input type="text" name="phone" class="form-control" value="<?php echo htmlspecialchars($row['phone']); ?>" required>
        </div>
        <div class="mb-3">
            <label>Gender</label>
            <select name="gender" class="form-control" required>
                <option value="Male" <?php if ($row['gender'] == 'Male') echo 'selected'; ?>>Male</option>
                <option value="Female" <?php if ($row['gender'] == 'Female') echo 'selected'; ?>>Female</option>
                <option value="Other" <?php if ($row['gender'] == 'Other') echo 'selected'; ?>>Other</option>
            </select>
        </div>
        <div class="mb-3">
            <label>Date of Birth</label>
            <input type="date" name="dob" class="form-control" value="<?php echo htmlspecialchars($row['dob']); ?>" required>
        </div>
        <div class="mb-3">
            <label>Qualification</label>
            <input type="text" name="qualification" class="form-control" value="<?php echo htmlspecialchars($row['qualification']); ?>" required>
        </div>
        <div class="mb-3">
            <label>Experience (Years)</label>
            <input type="number" name="experience" class="form-control" value="<?php echo htmlspecialchars($row['experience']); ?>" required>
        </div>
        <div class="mb-3">
            <label>Upload Image</label>
            <input type="file" name="doctorimage" class="form-control">
            <?php if (!empty($row['doctorimage'])): ?>
                <img src="uploads/<?php echo htmlspecialchars($row['doctorimage']); ?>" alt="Doctor" class="mt-2 rounded" width="80" height="80" style="object-fit: cover;">
            <?php endif; ?>
        </div>

        <button type="submit" class="btn btn-primary">Update Doctor</button>
    </form>
</div>

</body>
</html>
