<?php
$servername = "localhost";
$username = "root";         // Default for XAMPP
$password = "";             // Default is empty
$database = "artg";         // Your DB name

// Create connection
$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
