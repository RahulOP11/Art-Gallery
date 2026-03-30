<?php
// Database connection
$conn = new mysqli("localhost", "root", "", "artg");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Capture form data
$name = $_POST['name'];
$email = $_POST['email'];
$medium = $_POST['medium'];
$size = $_POST['size'];
$vision = $_POST['vision'];
$ph_no = $_POST['ph_no'];
$com_artist = $_POST['com_artist'];

// Insert into database
$sql = "INSERT INTO commissions (name, email, medium, size, vision, ph_no, com_artist) 
        VALUES ('$name', '$email', '$medium', '$size', '$vision', '$ph_no', '$com_artist')";

if ($conn->query($sql) === TRUE) {
    // Redirect to payment page with order ID (optional)
    $last_id = $conn->insert_id;
    header("Location: payment.php?order_id=" . $last_id);
    exit();
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}
$conn->close();
?>
