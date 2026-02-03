<?php
include('header.php');
include('db_connect.php');

// Fetch all patient records
$sql = "SELECT * FROM patient";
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
            background: linear-gradient(120deg, #f3f4f6, #dce3ea);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .custom-container {
            background-color:rgb(182, 216, 239);
            padding: 40px;
            margin-top: 50px;
            border-radius: 20px;
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.1);
        }

        h2 {
            text-align: center;
            color: #2c3e50;
            font-weight: 600;
            margin-bottom: 30px;
        }

        .table-custom thead {
            background-color: #2980b9;
            color: white;
        }

        .table-custom tbody tr:nth-child(odd) {
            background-color: #ecf0f1;
        }

        .table-custom tbody tr:nth-child(even) {
            background-color: #d6eaf8;
        }

        .table-custom tbody tr:hover {
            background-color: #aed6f1;
            transition: background-color 0.3s ease;
        }

        .table-custom th,
        .table-custom td {
            text-align: center;
            vertical-align: middle;
            padding: 12px 16px;
            background-color:rgb(182, 216, 239);
            color: #2c3e50;
        }
    </style>
</head>

<body>
    <div class="container custom-container">
        <h2>Patient Records</h2>
        <table class="table table-bordered table-custom">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Password</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($row['id']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['username']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['email']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['password']) . "</td>";
                        echo "<td> <a href='delete_patient_reg1.php?id=".$row["id"]."'class='btn btn-danger btn-sm'>delete</a></td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='4'>No patient records found.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</body>

</html>