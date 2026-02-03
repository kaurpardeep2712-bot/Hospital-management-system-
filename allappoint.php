<?php
include('component/header2.php');

$doctorEmail = $_SESSION['email'] ?? '';

// Get doctor name from doctor_detail using session email
$doctorName = '';
if (!empty($doctorEmail)) {
    $sql = "SELECT doctorname FROM doctor_detail WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $doctorEmail);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        $doctorName = $row['doctorname'];
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>All Appointments - Guru Cherrytable Hospital</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
    body {
      background-color: #f0f2f5;
      font-family: 'Segoe UI', sans-serif;
    }

    .container {
      margin-top: 50px;
    }

    h2 {
      color: #009ca0;
      text-align: center;
      margin-bottom: 30px;
    }

    table {
      background: #fff;
      border-radius: 8px;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
      overflow: hidden;
    }

    thead {
      background-color: #1DD0D7;
      color: white;
    }
  </style>
</head>
<body>
  <div class="container">
    <h2>Your Appointments</h2>
    <table class="table table-bordered">
      <thead>
        <tr>
          <th>id</th>
          <th>Patient Name</th>
          <th>Email</th>
          <th>Phone</th>
          <th>Department</th>
          <th>Doctorname</th>
          <th>Appointment Date</th>
          <th>Time Slot</th>
        </tr>
      </thead>
      <tbody>
        <?php
        if (!empty($doctorName)) {
          $sql = "SELECT * FROM appointments WHERE doctor = ? ORDER BY appointmentDate DESC";
          $stmt = $conn->prepare($sql);
          $stmt->bind_param("s", $doctorName);
          $stmt->execute();
          $result = $stmt->get_result();

          if ($result->num_rows > 0) {
        
            while ($row = $result->fetch_assoc()) {
              echo "<tr>
                      <td>" . htmlspecialchars($row['id']) . "</td>
                      <td>" . htmlspecialchars($row['fullName']) . "</td>
                      <td>" . htmlspecialchars($row['email']) . "</td>
                      <td>" . htmlspecialchars($row['phone']) . "</td>
                      <td>" . htmlspecialchars($row['department']) . "</td>
                      <td>" . htmlspecialchars($row['doctor']) . "</td>
                      <td>" . htmlspecialchars($row['appointmentDate']) . "</td>
                      <td>" . htmlspecialchars($row['timeSlot']) . "</td>
                    </tr>";
             
            }
          } else {
            echo "<tr><td colspan='7' class='text-center'>No appointments found.</td></tr>";
          }
          $stmt->close();
        } else {
          echo "<tr><td colspan='7' class='text-center text-danger'>Doctor not identified.</td></tr>";
        }
        ?>
      </tbody>
    </table>
  </div>
</body>
</html>
