<?php
include("db_connect.php");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Custom Navbar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Color theme */
        :root {
            --main-color: #1de9b6;
            --accent-color: #1dc4e9;
            --text-light: #ffffff;
        }

        /* Navbar styling */
        .navbar {
            background: linear-gradient(90deg, var(--main-color), var(--accent-color));
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        .navbar-brand {
            color: darkblue;
            /* Dark Blue */
            font-weight: 800;
            font-size: 1.6rem;
            letter-spacing: 1px;
            transition: color 0.3s;
            position: relative;
        }


        .navbar-brand:hover {

            color: #fff !important;
        }


        /* Unique Nav Links Styling */
        .nav-link {
            color: darkblue;
            font-weight: 700;
            margin: 0 8px;
            padding: 8px 15px;
            border-radius: 20px;
            position: relative;
            transition: all 0.4s ease-in-out;
        }

        .nav-link:hover {
            background: linear-gradient(135deg, #1DE0C2, #1DCEDB);
            color: #fff !important;
            transform: scale(1.05);
            box-shadow: 0 0 8px rgba(29, 224, 194, 0.6);
        }

        .nav-link::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            border-radius: 20px;
            background: rgba(255, 255, 255, 0.1);
            opacity: 0;
            z-index: -1;
            transition: opacity 0.3s;
        }

        .nav-link:hover::before {
            opacity: 1;
        }

        /* Search input */
        .form-control {
            border-radius: 30px;
            padding-left: 15px;
        }

        @media (max-width: 576px) {
            .navbar-brand {
                font-size: 1.3rem;
            }
        }
    </style>
</head>

<body>
    <nav class="navbar navbar-expand-lg">
        <div class="container-fluid">
            <a class="navbar-brand" href="#"> ADMIN</a>
            <button class="navbar-toggler text-white" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link" href="doctor_reg1.php">Doctor Register</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="doctor_detail1.php">Doctor Detail</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="patient_reg1.php">Patient Register</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="patient_detail1.php">Patient Detail</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="appointments.php">Appointments</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="queries.php">Queries</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>