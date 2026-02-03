<?php
include('component/header.php');
if (!isset($_SESSION["email"])) {
  echo "<div class='alert alert-warning text-center'>You are not logged in. <a href='patientlogin.php'>Login here</a>.</div>";
  exit;
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Guru cherrytable Hospital – Book Appointment</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: #f0f2f5;
      scroll-behavior: smooth;
      height: 500px;
    }

    /* Navbar */
    .navbar {
      background: linear-gradient(to right, #1DD0D7, #1DE2BF);
      padding: 15px 30px;
      color: white;
      display: flex;
      justify-content: space-between;
      align-items: center;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }

    .navbar h1 {
      font-size: 24px;
      font-weight: 600;
    }

    .navbar a.button {
      background-color: white;
      color: #1CB8C2;
      padding: 10px 20px;
      text-decoration: none;
      border-radius: 5px;
      font-weight: bold;
      transition: background 0.3s ease, color 0.3s ease;
    }

    .navbar a.button:hover {
      background-color: #e6fdfc;
      color: #128c94;
    }

    /* Hero Section */
    .hero {
      padding: 100px 30px;
      text-align: center;
      background-color: #ffffff;
    }

    .hero h2 {
      font-size: 36px;
      margin-bottom: 20px;
      color: #009ca0;
    }

    .hero p {
      font-size: 18px;
      color: #555;
    }

    /* Appointment Form Section */
    #appointment {
      padding: 50px 30px;
      background-color: #ffffff;
      max-width: 600px;
      margin: 0 auto;
      border-radius: 10px;
      box-shadow: 0 0 15px rgba(0,0,0,0.1);
    }

    form label {
      display: block;
      margin-top: 15px;
      font-weight: bold;
      color: #333;
    }

    form input, form select, form textarea {
      width: 100%;
      padding: 10px;
      margin-top: 5px;
      border: 1px solid #ccc;
      border-radius: 5px;
    }

    form input[type="submit"] {
      margin-top: 20px;
      background-color: #1DD0D7;
      color: white;
      font-size: 16px;
      border: none;
      cursor: pointer;
      transition: background-color 0.3s ease;
    }

    form input[type="submit"]:hover {
      background-color: #17b9be;
    }
  </style>
</head>
<body>
    <!-- Hero Section -->
    <div class="hero">
    <h2>Welcome to Gurucherrytable Hospital</h2>
    <p>Trusted care, modern treatments, and compassionate service. Schedule your appointment with us today.</p>
  </div>
<?php
if($_SERVER["REQUEST_METHOD"] == "POST"){
    $fullName = $_POST['fullName'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $department = $_POST['department'];
    $doctor = $_POST['doctor'];
    $appointmentDate = $_POST['appointmentDate'];
    $timeSlot = $_POST['timeSlot'];
    $policy = isset($_POST['policy']) ? 1 : 0; 

    $sql = "INSERT INTO appointments (fullName, email, phone, department,doctor, appointmentDate, timeSlot,policy) VALUES ('$fullName', '$email', '$phone', '$department','$doctor','$appointmentDate', '$timeSlot','$policy')";
    if ($conn->query($sql) === TRUE) {
        echo "<div class='alert alert-success' role='alert'>Appointment booked successfully!</div>";
    } else {
        echo "<div class='alert alert-danger' role='alert'>Error: " . $sql . "<br>" . $conn->error . "</div>";
    }

}
$email = $_SESSION["email"];
?>




  <!-- Appointment Form Section -->
  <div id="appointment" class="mt-5">
    <h2 style="text-align:center; margin-bottom: 20px;">Book an Appointment</h2>
    <form action="" method="POST">
      <label for="fullName">Full Name:</label>
      <input type="text" id="fullName" name="fullName" required>

      <label for="email">Email Address:</label>
      <input type="email" id="email" name="email" value="<?php echo $email?>" required>

      <label for="phone">Phone Number:</label>
      <input type="tel" id="phone" name="phone">

      <label for="department">Department:</label>
      <select id="department" name="department" required>
        <option value="">Select Department</option>
        <option value="cardiology">Cardiology</option>
        <option value="neurology">Neurology</option>
        <option value="orthopedics">Orthopedics</option>
        <option value="general">General Medicine</option>
      </select>

      <label for="doctor">Doctor:</label>
<select id="doctor" name="doctor" required>
  <option value="">Select Doctor</option>
  <?php
    // Fetch unique doctor names
    $sql = "SELECT DISTINCT doctorname FROM doctor_detail ORDER BY doctorname ASC";
    $result = $conn->query($sql);

    while ($row = $result->fetch_assoc()) {
      $doctor = htmlspecialchars($row['doctorname']);
      echo "<option value=\"$doctor\">$doctor</option>";
    }
  ?>
</select>


      <label for="appointmentDate">Preferred Date:</label>
      <input type="date" id="appointmentDate" name="appointmentDate" required>

      <label for="timeSlot">Preferred Time:</label>
      <select id="timeSlot" name="timeSlot" required>
        <option value="8am - 9am">8am - 9am</option>
        <option value="9am - 10am">9am - 10am</option>
        <option value="10am - 11am">10am - 11am</option>
        <option value="11am - 12am">11am - 12am</option>
        <option value="12am - 1am">12am - 1am</option>
        <option value="3am - 4am">3am - 4am</option>
        <option value="4am - 5am">4am - 5am</option>
        <option value="5am - 6am">5am - 6am</option>
        <option value="6am - 7am">6am - 7am</option>
        <option value="7am - 8am">7am - 8am</option>
        <option value="8am - 9am">8am - 9am</option>
     
       
      </select>

      <label>
        <input type="checkbox" name="policy" required> I agree to the hospital's Terms & Privacy Policy.
      </label>

      <input type="submit" value="Submit Appointment">
    </form>
  </div>

</body>
</html>
