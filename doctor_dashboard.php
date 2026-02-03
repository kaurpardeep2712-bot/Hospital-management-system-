<?php
include('component/header2.php');

// ✅ Check if session email is set
if (!isset($_SESSION["email"])) {
  echo "<div class='alert alert-warning text-center'>You are not logged in. <a href='login.php'>Login here</a>.</div>";
  exit;
}

$email = $_SESSION["email"];

// ✅ Optional: show SQL errors during development
// error_reporting(E_ALL); ini_set('display_errors', 1);

// ✅ Run query with error check
$sql = "SELECT * FROM doctor_detail WHERE email = '$email'";
$result = $conn->query($sql);

if (!$result) {
  die("<div class='alert alert-danger text-center'>Query failed: " . $conn->error . "</div>");
}

if ($result->num_rows > 0) {
  $doctor = $result->fetch_assoc();
} else {
  echo "<div class='alert alert-danger text-center'>No doctor found for this account.</div>";
  exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Doctor Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: #f0f4f8;
      font-family: 'Segoe UI', sans-serif;
    }

    .profile-container {
      max-width: 800px;
      margin: 50px auto;
      background: white;
      padding: 30px;
      border-radius: 15px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    }

    .profile-header {
      text-align: center;
      margin-bottom: 30px;
    }

    .profile-image img {
      width: 150px;
      height: 150px;
      border-radius: 50%;
      object-fit: cover;
      margin-bottom: 15px;
      border: 4px solid #007BFF;
    }

    .profile-details dt {
      font-weight: 600;
      color: #333;
    }

    .profile-details dd {
      margin-bottom: 15px;
    }
  </style>
</head>

<body>

  <div class="container profile-container">
    <div class="text-center profile-header">
      <div class="profile-image">
        <?php if (!empty($doctor['doctorimage'])): ?>
          <img src="uploads/<?php echo htmlspecialchars($doctor['doctorimage']); ?>" class="profile-img" alt="doctorImage">
        <?php else: ?>
          <img src="img/doct1.webp" class="profile-img" alt="No Image">
        <?php endif; ?>
      </div>

      <h2><?= htmlspecialchars($doctor['doctorname']) ?></h2>
      <p class="text-muted"><?= htmlspecialchars($doctor['specialization']) ?></p>
    </div>

    <dl class="row profile-details">
      <dt class="col-sm-4">Email:</dt>
      <dd class="col-sm-8"><?= htmlspecialchars($doctor['email']) ?></dd>

      <dt class="col-sm-4">Phone:</dt>
      <dd class="col-sm-8"><?= htmlspecialchars($doctor['phone']) ?></dd>

      <dt class="col-sm-4">Gender:</dt>
      <dd class="col-sm-8"><?= htmlspecialchars($doctor['gender']) ?></dd>

      <dt class="col-sm-4">Date of Birth:</dt>
      <dd class="col-sm-8"><?= htmlspecialchars($doctor['dob']) ?></dd>

      <dt class="col-sm-4">Qualification:</dt>
      <dd class="col-sm-8"><?= htmlspecialchars($doctor['qualification']) ?></dd>

      <dt class="col-sm-4">Experience:</dt>
      <dd class="col-sm-8"><?= htmlspecialchars($doctor['experience']) ?> years</dd>
    </dl>

    <div class="text-center">
      <a href="delete_doctor_dashboard.php?id=<?= htmlspecialchars($doctor['id']) ?>" class="btn btn-danger btn-sm">Delete</a>
      <a href="edit_doctor_dashboard.php?id=<?= htmlspecialchars($doctor['id']) ?>" class="btn btn-primary btn-sm">Edit</a>
    </div>
  </div>

</body>

</html>