<?php
// include(__DIR__ . '/../config/config.php');
include('component/header.php');

$email=$_SESSION["email"];

$sql="SELECT * FROM patient_detail WHERE email='$email'";

$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    header("location:patient_dashboard.php");
}
else{
    header("location:patient_detail.php");
}
?>