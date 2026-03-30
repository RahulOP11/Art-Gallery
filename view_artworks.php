<?php
include 'config.php';
$sql = "SELECT artwork.title, artwork.image, artwork.description,
 artist.name as artist_name, categories.name as category FROM artwork 
 JOIN artist ON artwork.artist_id = artist.id JOIN categories ON artwork.category_id = categories.id";
$result = $conn->query($sql);
echo "<h2>Artworks List</h2><ul>";
while($row = $result->fetch_assoc()) {
    echo "<li><strong>" . $row['title'] . "</strong> by " . $row['artist_name'] . "<br>Category: " . $row['category'] .
     "<br><img src='uploads/" . $row['image'] . "' width='100'><br>Description: " . $row['description'] . "</li><hr>";
}
echo "</ul>";
?>
