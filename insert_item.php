<?php
include("db.php");

$name = $_POST['name'];
$description = $_POST['description'];
$price = $_POST['price'];

$image_name = $_FILES["image"]["name"];
$image_temp = $_FILES["image"]["tmp_name"];

move_uploaded_file($image_temp, "images/" . $image_name);

$query = "INSERT INTO menu_items (name, description, price, image)
          VALUES ('$name', '$description', '$price', '$image_name')";

mysqli_query($connection, $query);

header("Location: index.php");
?>
