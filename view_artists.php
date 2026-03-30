<?php
include 'config.php';
$result = $conn->query("SELECT * FROM artist");
echo "<h2>Artists List</h2><ul>";
while($row = $result->fetch_assoc()) {
    echo "<li><strong>" . $row['name'] . "</strong>: " . $row['bio'] . "<br><img src='uploads/" . $row['image'] . "' width='100'></li>";
}
echo "</ul>";
?>
