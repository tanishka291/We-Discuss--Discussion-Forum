<?php
// Script to connect to the database 
$servername = "127.0.0.1"; // use IP instead of 'localhost'
$username = "root";
$password = "";
$database = "wediscuss";
$port = 3308; // <-- change this to your actual MySQL port from XAMPP

// Create connection
$conn = mysqli_connect($servername, $username, $password, $database, $port);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// echo "Connected successfully!"; // uncomment to test
?>
