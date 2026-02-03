<?php
include('component/header.php'); // Must contain DB connection $conn and session_start()

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 🧹 Sanitize and collect form data
    $patientname = trim($_POST['patientname']);
    $fathername = trim($_POST['fathername']);
    $age = trim($_POST['age']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);
    $bloodGroup = $_POST['bloodgroup'];
    $services = $_POST['services'];
    $allergies = $_POST['allergies'];

    $imageName = '';

    // 🖼️ Handle image upload
    if (isset($_FILES['patientImage']) && $_FILES['patientImage']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = __DIR__ . "/uploads/";  // Absolute path
        $relativeDir = "uploads/";           // Relative path for DB

        // Create uploads folder if not exists
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $imageExt = strtolower(pathinfo($_FILES["patientImage"]["name"], PATHINFO_EXTENSION));
        $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'];

        if (in_array($imageExt, $allowedTypes)) {
            $imageName = uniqid("patient_", true) . "." . $imageExt;
            $targetFilePath = $uploadDir . $imageName;

            if (!move_uploaded_file($_FILES["patientImage"]["tmp_name"], $targetFilePath)) {
                echo "<div class='alert alert-danger text-center'>File upload failed: Unable to move file.</div>";
                exit;
            }

            // Store only relative path in DB
            $imageName = $relativeDir . $imageName;
        } else {
            echo "<div class='alert alert-danger text-center'>Invalid file type.</div>";
            exit;
        }
    }

    // 💾 Insert data into database
    $sql = "INSERT INTO patient_detail 
        (patientname, fathername, age, email, phone, address, bloodgroup, services, allergies, image)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);

    if ($stmt === false) {
        die("<div class='alert alert-danger text-center'>Prepare failed: " . $conn->error . "</div>");
    }

    $stmt->bind_param(
        "ssisssssss",
        $patientname,
        $fathername,
        $age,
        $email,
        $phone,
        $address,
        $bloodGroup,
        $services,
        $allergies,
        $imageName
    );

    if ($stmt->execute()) {
        header("Location: patient_dashboard.php");
        exit;
    } else {
        echo "<div class='alert alert-danger text-center'>Execute failed: " . $stmt->error . "</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Patient Registration Form</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/hospital/css/details.css">
</head>
<body>

<div class="container mt-5">
    <div class="form-container">
        <h2 class="text-center mb-4">Patient Registration</h2>
        <form method="post" enctype="multipart/form-data">
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Patient Name</label>
                    <input type="text" name="patientname" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Father Name</label>
                    <input type="text" name="fathername" class="form-control" required>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-4">
                    <label class="form-label">Age</label>
                    <input type="number" name="age" class="form-control" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control"
                           value="<?php echo htmlspecialchars($_SESSION['email'] ?? ''); ?>" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Phone Number</label>
                    <input type="tel" name="phone" class="form-control">
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Address</label>
                <textarea name="address" rows="2" class="form-control"></textarea>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Blood Group</label>
                    <select name="bloodgroup" class="form-select" required>
                        <option selected disabled>Choose...</option>
                        <?php
                        $bloodGroups = ['A+', 'A-', 'B+', 'B-', 'O+', 'O-', 'AB+', 'AB-'];
                        foreach ($bloodGroups as $bg) {
                            echo "<option value='$bg'>$bg</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Services</label>
                    <select name="services" class="form-select" required>
                        <option selected disabled>Select a service</option>
                        <?php
                        $services = ['General OPD', 'X-ray', 'ECG', 'Pathology Test', 'Surgery', 'Emergency', 'ICU', 'Vaccination'];
                        foreach ($services as $s) {
                            echo "<option value='$s'>$s</option>";
                        }
                        ?>
                    </select>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Allergies</label>
                <select name="allergies" class="form-select">
                    <option selected disabled>Select an allergy</option>
                    <?php
                    $allergyOptions = ['None', 'Penicillin', 'Peanuts', 'Seafood', 'Dust', 'Pollen', 'Latex', 'Other'];
                    foreach ($allergyOptions as $a) {
                        echo "<option value='$a'>$a</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Upload Image</label>
                <input type="file" name="patientImage" accept="image/*" class="form-control" required>
            </div>

            <div class="text-center">
                <button type="submit" class="btn btn-primary px-5">Submit</button>
            </div>
        </form>
    </div>
</div>

</body>
</html>
