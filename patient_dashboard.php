<?php 
// session_start();
include('component/header.php');
// include('db_connect.php');

if (!isset($_SESSION["email"])) {
    echo "<div class='alert alert-danger text-center'>User not logged in.</div>";
    exit;
}

$email = $_SESSION["email"];

// Use prepared statement for safety
$stmt = $conn->prepare("SELECT * FROM patient_detail WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $patient = $result->fetch_assoc();
} else {
    echo "<div class='alert alert-warning text-center'>No patient record found for this email.</div>";
    exit;
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Patient Profile</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #1DCEDA, #1DE1C0);
            font-family: 'Segoe UI', sans-serif;
        }

        .profile-card {
            background-color: #ffffff;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            margin: 60px auto;
            max-width: 700px;
        }

        .profile-img {
            width: 140px;
            height: 140px;
            object-fit: cover;
            border-radius: 50%;
            border: 4px solid #1DE1C0;
            margin-bottom: 20px;
        }

        .profile-title {
            color: #1DCEDA;
            font-size: 26px;
            font-weight: bold;
            margin-bottom: 20px;
            text-align: center;
        }

        .info-block {
            margin-bottom: 15px;
        }

        .profile-label {
            font-weight: 600;
            color: #333;
        }

        .profile-value {
            color: #444;
            margin-left: 5px;
        }

        .btn-back {
            background-color: #1DE1C0;
            border: none;
            color: white;
            padding: 10px 20px;
            border-radius: 30px;
            font-weight: bold;
            transition: all 0.3s ease;
            margin-top: 25px;
            margin-right: 10px;
        }

        .btn-back:hover {
            background-color: #1DCEDA;
        }
        .card {
    border-radius: 15px;
}

.appointment-history-container {
    max-width: 1140px !important;
    margin: 40px auto;
}

.appointment-history-card {
    background-color: #ffffff;
    padding: 25px 30px;
    border-radius: 20px;
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
    margin-bottom: 25px;
    transition: transform 0.2s ease;
}

.appointment-history-card:hover {
    transform: scale(1.01);
}

.appointment-title {
    color: #1DCEDA;
    font-size: 20px;
    font-weight: 600;
    margin-bottom: 15px;
    border-bottom: 1px solid #eee;
    padding-bottom: 10px;
}

.appointment-info p {
    margin: 6px 0;
    font-size: 15px;
    color: #444;
}

.no-appointment-message {
    text-align: center;
    font-size: 16px;
    color: #666;
    background-color: #f7f7f7;
    padding: 20px;
    border-radius: 12px;
}



    </style>
</head>

<body>

    <div class="container">
        <div class="profile-card">
            <div class="text-center">
                <?php if (!empty($patient['image']) && file_exists('uploads/' . $patient['image'])): ?>
                    <img src="uploads/<?php echo htmlspecialchars($patient['image']); ?>" class="profile-img" alt="Patient Image">
                <?php else: ?>
                    <img src="uploads/doctor-with-his-arms-crossed-white-background.jpg" class="profile-img" alt="No Image">
                <?php endif; ?>
            </div>

            <h3 class="profile-title"><?php echo htmlspecialchars($patient['patientname']); ?></h3>

            <div class="info-block"><span class="profile-label">Father's Name:</span> <span class="profile-value"><?php echo htmlspecialchars($patient['fathername']); ?></span></div>
            <div class="info-block"><span class="profile-label">Age:</span> <span class="profile-value"><?php echo htmlspecialchars($patient['age']); ?></span></div>
            <div class="info-block"><span class="profile-label">Email:</span> <span class="profile-value"><?php echo htmlspecialchars($patient['email']); ?></span></div>
            <div class="info-block"><span class="profile-label">Phone:</span> <span class="profile-value"><?php echo htmlspecialchars($patient['phone']); ?></span></div>
            <div class="info-block"><span class="profile-label">Address:</span> <span class="profile-value"><?php echo htmlspecialchars($patient['address']); ?></span></div>
            <div class="info-block"><span class="profile-label">Blood Group:</span> <span class="profile-value"><?php echo htmlspecialchars($patient['bloodgroup']); ?></span></div>
            <div class="info-block"><span class="profile-label">Services:</span> <span class="profile-value"><?php echo htmlspecialchars($patient['services']); ?></span></div>
            <div class="info-block"><span class="profile-label">Allergies:</span> <span class="profile-value"><?php echo htmlspecialchars($patient['allergies']); ?></span></div>

            <a href='edit_patient.php?id=<?php echo htmlspecialchars($patient["id"]); ?>' class='btn btn-back btn-sm'>Edit</a>
            <a href='delete_patient_dashboard.php?id=<?php echo htmlspecialchars($patient["id"]); ?>' class='btn btn-back btn-sm' onclick="return confirm('Are you sure you want to delete your profile?');">Delete</a>
         
        </div>
    </div>

    <!-- Appointment History Card View -->
    <div class="appointment-history-container">
    <div class="profile-card2">
    <h1 class="text-center">Appointments History</h1>
        <?php
        $email = $_SESSION['email'];
        $history_sql = "SELECT * FROM appointments WHERE email='$email' ORDER BY id DESC";
        $history_result = $conn->query($history_sql);

        if ($history_result->num_rows > 0):
            while ($row = $history_result->fetch_assoc()):
        ?>
            <div class="appointment-history-card">
                <div class="appointment-title"><?php echo htmlspecialchars($row['department']); ?> Appointment</div>
                <div class="appointment-info">
                    <p><strong>Full Name:</strong> <?php echo htmlspecialchars($row['fullName']); ?></p>
                    <p><strong>Phone:</strong> <?php echo htmlspecialchars($row['phone']); ?></p>
                    <p><strong>Doctor:</strong> <?php echo htmlspecialchars($row['doctor']); ?></p>
                    <p><strong>Date:</strong> <?php echo htmlspecialchars($row['appointmentDate']); ?></p>
                    <p><strong>Time Slot:</strong> <?php echo htmlspecialchars($row['timeSlot']); ?></p>
                    <p><strong>Policy Agreed:</strong> <?php echo $row['policy'] ? 'Yes' : 'No'; ?></p>
                </div>
            </div>
        <?php
            endwhile;
        else:
            echo "<div class='no-appointment-message'>No appointments found.</div>";
        endif;
        ?>
    </div>
</div>



</body>

</html>
