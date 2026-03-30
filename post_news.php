<?php
include 'config.php';

$title = $_POST['title'];
$content = $_POST['content'];

$sql = "INSERT INTO news (title, content, created_at) VALUES (?, ?, CURDATE())";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $title, $content);
$stmt->execute();

echo "News posted successfully.";
?>