<?php
include 'config.php';

$title = $_POST['title'];
$artist_id = $_POST['artist_id'];
$description = $_POST['description'];
$category = $_POST['category'];
$image = $_FILES['image']['name'];
$tmp = $_FILES['image']['tmp_name'];
$upload_dir = "uploads/";
move_uploaded_file($tmp, $upload_dir.$image);

// Insert gory if not exist
$cat_sql = "SELECT id FROM categories WHERE name=?";
$stmt = $conn->prepare($cat_sql);
$stmt->bind_param("s", $category);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $category_id = $row['id'];
} else {
    $ins = $conn->prepare("INSERT INTO categories(name) VALUES (?)");
    $ins->bind_param("s", $category);
    $ins->execute();
    $category_id = $conn->insert_id;
}

$sql = "INSERT INTO artwork (title, artist_id, image, description, category_id, created_at) VALUES (?, ?, ?, ?, ?, CURDATE())";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sisss", $title, $artist_id, $image, $description, $category_id);
$stmt->execute();

echo "Artwork added successfully.";
?>echo