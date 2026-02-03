<?php
include('header.php');

if(isset($_GET['id'])){
    $id=$_GET['id'];
}
$sql="DELETE FROM patient_detail WHERE id='$id'";

if($conn->query($sql)===TRUE){
    echo"record deleted successfully";
}else{
    echo"Error:".$sql."<br>".$conn->error;
}


header("location:patient_detail1.php");
exit();

$conn->close();
?>