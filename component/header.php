<?php
include(__DIR__ . '/../config/config.php'); 
session_start();
ob_start();
?>

<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Medicare guru</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  <link rel="stylesheet" href="/hospital/css/header.css">

</head>

<body>
  <!-- Header -->
  <nav class="navbar navbar-expand-lg">
    <div class="container-fluid px-5">
      <a class="navbar-brand" href="index.html">
        <img src="./assets/img/bg navbar1.png" alt="" srcset="" style="height:65px; width:106%;"></a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
          <li class="nav-item">
            <a class="nav-link active fw-bold fs-5" aria-current="page" href="index.php">Home</a>
          </li>
          <li class="nav-item">
            <a class="nav-link fw-bold fs-5" href="about.php">About</a>
          </li>
          <li class="nav-item">
            <a class="nav-link fw-bold fs-5" href="service.php">Services</a>
          </li>
          <li class="nav-item">
            <a class="nav-link fw-bold fs-5" href="contact.php">Contact</a>
          </li>

          <?php
          if(isset($_SESSION["email"])){
            echo '<li class="nav-item">
            <a class="nav-link fw-bold fs-5" href="logout.php">Logout</a>
          </li>';
          }
          else{
            echo '
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle fw-bold fs-5" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                Register
              </a>
              <ul class="dropdown-menu">
                <li><a class="dropdown-item " href="patientregister.php">Patient Register</a></li>
              </ul>
            </li>
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle fw-bold fs-5" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                Login
              </a>
              <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="doctorlogin.php">Doctor Login</a></li>
                <li><a class="dropdown-item" href="patientlogin.php">Patient Login</a></li>
              </ul>
            </li>';
            }
          
          ?>
        </ul>
        <form class="d-flex gap-3" role="search">
  <?php if(isset($_SESSION['email'])): ?>
    <a href="./component/check_patient_dashboard.php" class="btn btn-danger">Dashboard</a>
  <?php endif; ?>
  <a href="bookappoint.php" class="btn btn-danger">Book Appointment</a>
</form>

      </div>
    </div>
  </nav>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>

</html>