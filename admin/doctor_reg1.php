<?php
include('header.php');
include('db_connect.php');

// Fetch all patient records
$sql = "SELECT * FROM doctor";
$result = $conn->query($sql);

// Check for errors
if (!$result) {
    die("Query failed: " . $conn->error);
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title> All Doctor record </title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #eef1f7;
            font-family: 'Segoe UI', sans-serif;
        }

        .custom-table-container {
            background-color:rgb(182, 216, 239);
            padding: 30px;
            margin-top: 50px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        }

        .custom-table thead {
            background-color: #34495e;
            color:rgb(162, 222, 248);
        }

        .custom-table th,
        .custom-table td {
            text-align: center;
            padding: 12px;
            background-color:rgb(182, 216, 239);
            color: #2c3e50;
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

        h3 {
            text-align: center;
            margin-bottom: 25px;
            font-weight: bold;
            color: #2c3e50;
        }
        
    </style>
</head>

<body>
<div class="fs-1   text-center txt mt-5">
        <h1 class='text-info'>WELCOME DOCTOR</h1>
        <a href='new_doctor.php'class='btn btn-info btn-lg text-white mt-5'>ADD NEW DOCTOR</a>
    </div>
    <div class="container custom-table-container">
        <h3>Doctor Records</h3>
        <table class="table custom-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Email</th>
                    <th>Password</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                include('db_connect.php');
                // Fetching id, email, and password from doctor table
                $result = $conn->query("SELECT id, email, createpassword FROM doctor");
                if ($result->num_rows > 0) {
                    $row_number = 1;
                    while ($row = $result->fetch_assoc()) {
                        // Dynamic alternating row color
                        $row_color_class = ($row_number % 2 == 0) ? 'bg-light' : 'bg-secondary';
                        echo "<tr class='$row_color_class'>";
                        echo "<td>" . htmlspecialchars($row['id']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['email']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['createpassword']) . "</td>";
                        echo "<td> <a href='delete_doctor_reg1.php?id=".$row["id"]."'class='btn btn-danger btn-sm'>DELETE</a></td>";
                        echo "<td> <a href='edit_doctor_reg1.php?id=".$row["id"]."'class='btn btn-danger btn-sm'>EDIT</a></td>";
                        echo "</tr>";
                        $row_number++;
                    }
                } else {
                    echo "<tr><td colspan='3'>No doctor records found.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

</body>

</html>