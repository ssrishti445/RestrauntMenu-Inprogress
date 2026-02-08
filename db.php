<?php
$connection = mysqli_connect("localhost", "root", "", "restaurant");

if (!$connection) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>
