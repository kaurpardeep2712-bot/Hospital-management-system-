<?php
include('header.php');
include('db_connect.php'); 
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
            background: linear-gradient(to right, #f6f9fc, #e0eafc);
            font-family: 'Poppins', sans-serif;
        }

        .custom-container {
            background-color:rgb(182, 216, 239);
            padding: 40px;
            margin-top: 60px;
            border-radius: 16px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }

        h2 {
            text-align: center;
            margin-bottom: 30px;
            font-weight: bold;
            color: #34495e;
        }

        .custom-table {
            border-radius: 12px;
            overflow: hidden;
        }

        .custom-table thead {
            background-color: #1abc9c;
            color: #ffffff;
        }

        .custom-table th,
        .custom-table td {
            text-align: center;
            vertical-align: middle;
            padding: 12px;
            background-color:rgb(182, 216, 239);
            color: #2c3e50;
        }

        .custom-table tbody tr:nth-child(odd) {
            background-color: #e8f6f3;
        }

        .custom-table tbody tr:nth-child(even) {
            background-color: #d1f2eb;
        }

        .custom-table tbody tr:hover {
            background-color: #b2dfdb;
            transition: background-color 0.3s ease;
        }
  </style>
</head>
<body>
  <div class="custom-container container">
    <h2 class="pt-5">All Appointments</h2>
    <table class="custom-table table table-bordered">
      <thead>
        <tr>
          <th>id</th>
          <th>Patient Name</th>
          <th>Email</th>
          <th>Phone</th>
          <th>Department</th>
          <th>Doctor</th>
          <th>Appointment Date</th>
          <th>Time Slot</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $sql = "SELECT * FROM appointments ORDER BY appointmentDate DESC";
        $result = $conn->query($sql);
        if ($result && $result->num_rows > 0) {
          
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
          echo "<tr><td colspan='8' class='text-center'>No appointments found.</td></tr>";
        }
        ?>
      </tbody>
    </table>
  </div>
</body>
</html>
