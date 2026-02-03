<?php
include('/component/header.php');

// Make sure the session has the email set before using it
$sessionEmail = isset($_SESSION['email']) ? $_SESSION['email'] : '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $doctorname = $_POST['doctorname'];
  $gender = $_POST['gender'];
  $dob = $_POST['dob'];
  $email = $_POST['email'];
  $phone = $_POST['phone'];
  $qualification = $_POST['qualification'];
  $specialization = $_POST['specialization'];
  $experience = $_POST['experience'];

  $imageName = '';

  if (isset($_FILES['doctorimage']) && $_FILES['doctorimage']['error'] == 0) {
    $fileTmpPath = $_FILES['doctorimage']['tmp_name'];
    $fileName = basename($_FILES["doctorimage"]["name"]);
    $fileSize = $_FILES["doctorimage"]["size"];
    $fileType = $_FILES["doctorimage"]["type"];

    $allowedFileTypes = ['image/jpeg', 'image/png', 'image/jpg'];
    $maxFileSize = 2 * 1024 * 1024;

    if (in_array($fileType, $allowedFileTypes) && $fileSize <= $maxFileSize) {
      $targetDir = "uploads/";
      $targetFilePath = $targetDir . $fileName;

      if (move_uploaded_file($fileTmpPath, $targetFilePath)) {
        $imageName = $fileName;
      } else {
        echo "<div class='alert alert-danger text-center'>Image upload failed.</div>";
      }
    } else {
      echo "<div class='alert alert-danger text-center'>Invalid file type or file too large.</div>";
    }
  }

  $sql = "INSERT INTO doctor_detail 
            (doctorname, gender, dob, email, phone, qualification, specialization, experience, doctorimage)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

  $stmt = $conn->prepare($sql);
  if ($stmt === false) {
    die("Prepare failed: " . $conn->error);
  }

  $stmt->bind_param("sssssssss", $doctorname, $gender, $dob, $email, $phone, $qualification, $specialization, $experience, $imageName);

  if ($stmt->execute()) {
    header("Location: doctor_dashboard.php");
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
  <title>Doctor Details Form</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: linear-gradient(to right, #e0eafc, #cfdef3);
      margin: 0;
      padding: 0;
    }

    .form-container {
      background: #fff;
      margin: 80px auto 40px;
      max-width: 700px;
      padding: 0;
      border-radius: 16px;
      box-shadow: 0 15px 40px rgba(0, 0, 0, 0.1);
      overflow: hidden;
    }

    .form-section {
      padding: 30px 40px;
    }

    .form-section:nth-child(odd) {
      background-color: #f8f9fa;
    }

    .form-section:nth-child(even) {
      background-color: #eef5ff;
    }

    .form-section h2 {
      margin-top: 0;
      margin-bottom: 20px;
      color: #007BFF;
      font-size: 22px;
      border-left: 6px solid #007BFF;
      padding-left: 12px;
      background: #e6f0ff;
      border-radius: 8px;
      padding: 10px 15px;
    }

    .form-group {
      margin-bottom: 20px;
    }

    .form-group label {
      display: block;
      margin-bottom: 6px;
      font-weight: 600;
      color: #333;
    }

    .form-group input,
    .form-group select {
      width: 100%;
      padding: 12px;
      font-size: 16px;
      border: 1px solid #ccc;
      border-radius: 10px;
      transition: all 0.3s ease;
    }

    .form-group input:focus,
    .form-group select:focus {
      border-color: #007BFF;
      box-shadow: 0 0 5px rgba(0, 123, 255, 0.3);
      outline: none;
    }

    .button {
      display: block;
      width: 100%;
      padding: 14px;
      font-size: 18px;
      background: linear-gradient(135deg, #007BFF, #00c6ff);
      color: white;
      border: none;
      border-radius: 12px;
      cursor: pointer;
      transition: background 0.4s ease;
    }

    .button:hover {
      background: linear-gradient(135deg, #0056b3, #0096c7);
    }

    @media (max-width: 600px) {
      .form-section {
        padding: 20px;
      }
    }
  </style>
</head>

<body>
  <div class="container">
    <div class="form-container">
      <form action="" method="post" enctype="multipart/form-data">

        <div class="form-section">
          <h2>🩺 Basic Information</h2>

          <div class="form-group">
            <label for="name">Doctor Name</label>
            <input type="text" id="name" name="doctorname" required>
          </div>

          <div class="form-group">
            <label for="gender">Gender</label>
            <select id="gender" name="gender" required>
              <option value="">-- Select Gender --</option>
              <option value="Male">Male</option>
              <option value="Female">Female</option>
              <option value="Other">Other</option>
            </select>
          </div>

          <div class="form-group">
            <label for="dob">Date of Birth</label>
            <input type="date" id="dob" name="dob" required>
          </div>

          <div class="form-group">
            <label for="phone">Phone Number</label>
            <input type="tel" id="phone" name="phone" required>
          </div>

          <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($sessionEmail); ?>" required>
          </div>
        </div>

        <div class="form-section">
          <h2>📚 Professional Details</h2>

          <div class="form-group">
            <label for="qualification">Qualification</label>
            <input type="text" id="qualification" name="qualification" required>
          </div>

          <div class="form-group">
            <label for="specialization">Specialization</label>
            <input type="text" id="specialization" name="specialization" required>
          </div>

          <div class="form-group">
            <label for="experience">Years of Experience</label>
            <input type="number" id="experience" name="experience" min="0" required>
          </div>
        </div>

        <div class="form-section">
          <div class="form-group">
            <label for="doctorimage">Upload Image</label>
            <input type="file" id="doctorimage" name="doctorimage" accept="image/*">
          </div>
          <button type="submit" class="button">Submit</button>
        </div>
      </form>
    </div>
  </div>
</body>

</html>