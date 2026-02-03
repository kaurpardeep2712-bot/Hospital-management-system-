<?php
// include(__DIR__ . '/../config/config.php');
include('component/header2.php');

$email=$_SESSION["email"];

$sql="SELECT * FROM doctor_detail WHERE email='$email'";

$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    header("location:doctor_dashboard.php");
}
else{
    header("location:doctor_detail.php");
}
?>