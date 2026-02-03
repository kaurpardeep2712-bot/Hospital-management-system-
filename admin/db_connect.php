<?php
// db_connect.php
$servername = "localhost";  // Your server
$username = "root";         // Your database username
$password = "";        // Your database password (for local XAMPP, it's usually an empty string)                 // 
$dbname = "hospital";       // Your database name

// Create connection
$conn = new mysqli($servername, $username, $password,$dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
