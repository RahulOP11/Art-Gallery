<?php
include 'config.php';

$name = $_POST['name'];
$bio = $_POST['bio'];
$image = $_FILES['image']['name'];
$tmp = $_FILES['image']['tmp_name'];
$upload_dir = "uploads/";
move_uploaded_file($tmp, $upload_dir.$image);

$sql = "INSERT INTO artist (name, bio, image) VALUES (?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sss", $name, $bio, $image);
$stmt->execute();

echo "Artist added successfully.";
?>
