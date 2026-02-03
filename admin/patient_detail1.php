<?php 
include('header.php');
include('db_connect.php');

// Fetch all patient records
$sql = "SELECT * FROM patient_detail";
$result = $conn->query($sql);

if (!$result) {
    die("Query failed: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>All Patient Records</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body {
            background: linear-gradient(to right, #f6f9fc, #e0eafc);
            font-family: 'Poppins', sans-serif;
        }
        .custom-container {
            background-color: rgb(182, 216, 239);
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
        .custom-table th, .custom-table td {
            text-align: center;
            vertical-align: middle;
            padding: 12px;
            background-color: rgb(182, 216, 239);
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
    <div class="container custom-container">
        <h2>Patient Records</h2>
        <table class="table table-bordered custom-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Patient Name</th>
                    <th>Father's Name</th>
                    <th>Age</th>
                    <th>Email</th>
                    <th>Address</th>
                    <th>Blood Group</th>
                    <th>Services</th>
                    <th>Allergies</th>
                    <th>Patient Image</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($row['id'] ?? '') . "</td>";
                        echo "<td>" . htmlspecialchars($row['patientname'] ?? '') . "</td>";
                        echo "<td>" . htmlspecialchars($row['fathername'] ?? '') . "</td>";
                        echo "<td>" . htmlspecialchars($row['age'] ?? '') . "</td>";
                        echo "<td>" . htmlspecialchars($row['email'] ?? '') . "</td>";
                        echo "<td>" . htmlspecialchars($row['address'] ?? '') . "</td>";
                        echo "<td>" . htmlspecialchars($row['bloodgroup'] ?? '') . "</td>";
                        echo "<td>" . htmlspecialchars($row['services'] ?? '') . "</td>";
                        echo "<td>" . htmlspecialchars($row['allergies'] ?? '') . "</td>";

                        // Image display fix — handle missing image gracefully
                        $imagePath = $row['image'] ?? ''; // column name in DB should match your upload field
                        if (!empty($imagePath)) {
                            echo "<td><img src='../" . htmlspecialchars($imagePath) . "' alt='Patient Image' width='100' height='100'></td>";
                        } else {
                            echo "<td><span class='text-muted'>No Image</span></td>";
                        }

                        echo "<td><a href='delete_patient_detail1.php?id=" . urlencode($row["id"]) . "' class='btn btn-danger btn-sm'>Delete</a></td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='11' class='text-center text-muted'>No patient records found.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</body>
</html>
