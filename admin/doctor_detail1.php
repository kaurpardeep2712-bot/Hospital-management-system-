<?php
include('header.php');
include('db_connect.php');

// Fetch all doctor records
$sql = "SELECT * FROM doctor_detail";
$result = $conn->query($sql);

if (!$result) {
    die("Query failed: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>All Doctor Records</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body {
            background: linear-gradient(to right, #eef2f3, #8e9eab);
            font-family: 'Segoe UI', sans-serif;
        }

        .custom-container {
            background-color: rgb(132, 179, 238);
            padding: 40px;
            margin: 60px auto;
            border-radius: 16px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
            max-width: 95%;
        }

        h2 {
            text-align: center;
            margin-bottom: 30px;
            color: #2c3e50;
        }

        .custom-table {
            border-radius: 12px;
            overflow: hidden;
        }

        .custom-table thead {
            background-color: #2c3e50;
            color: #ffffff;
        }

        .custom-table tbody tr:nth-child(odd) {
            background-color: #d0e6ff;
            /* Light Blue */
        }

        .custom-table tbody tr:nth-child(even) {
            background-color: #f0d7ff;
            /* Light Purple */
        }

        .custom-table tbody tr:hover {
            background-color: #c8f7dc;
            /* Light green on hover */
            transition: background-color 0.3s ease;
        }

        .custom-table th,
        .custom-table td {
            text-align: center;
            padding: 12px 15px;
            vertical-align: middle;
            background-color: rgb(132, 179, 238);
            color: #2c3e50;
        }
    </style>
</head>

<body>
    <div class="container custom-container">
        <h2>Doctor Records</h2>
        <table class="table table-bordered custom-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Doctor Name</th>
                    <th>Gender</th>
                    <th>DOB</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Qualification</th>
                    <th>Specialization</th>
                    <th>Experience</th>
                    <th>Doctor image</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($result->num_rows > 0) 
                {
                    while ($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($row['id']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['doctorname']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['gender']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['dob']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['email']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['phone']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['qualification']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['specialization']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['experience']) . "</td>";
                        echo "<td><img src='/uploads" . htmlspecialchars($row['doctorimage']) . "' alt='Doctor Image' width='100'></td>";
                        echo "<td> <a href='delete_doctor_detail1.php?id=".$row["id"]."'class='btn btn-danger btn-sm'>delete</a></td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='9'>No doctor records found.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</body>

</html>