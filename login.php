<?php
session_start();
$host = "localhost";
$user = "root";
$password = "";
$db = "artg"; // Change to your DB name

$conn = mysqli_connect($host, $user, $password, $db);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $role = $_POST["role"];
    $username = $_POST["username"];
    $password = $_POST["password"];

 
$sql = "SELECT * FROM users WHERE username='$username' AND role='$role'";
$result = mysqli_query($conn, $sql);

if ($result && mysqli_num_rows($result) == 1) {
    $user = mysqli_fetch_assoc($result);
    if (password_verify($password, $user['password'])) {
        $_SESSION["username"] = $username;
        $_SESSION["role"] = $role;
        

        // Redirect based on role
        if ($role == "admin") {
            header("Location: admin_dashboard.php");
        } else {
            header("Location: user_dashboard.php");
        }
        exit();
    } else {
        echo "<script>alert('Invalid credentials. Please try again.'); window.location.href='index.html';</script>";
    }
} else {
    echo "<script>alert('Invalid credentials. Please try again.'); window.location.href='index.html';</script>";
}
}
