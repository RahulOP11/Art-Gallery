<?php
include 'config.php';

$title = $_POST['report_title'];
$details = $_POST['details'];

$sql = "INSERT INTO reports (report_title, details, report_date) VALUES (?, ?, CURDATE())";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $title, $details);
$stmt->execute();

echo "Report uploaded successfully.";
?>