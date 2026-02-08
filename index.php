<?php include("db.php"); ?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="header">
    <h1>Bhookhad Bhojanalay!! Menu</h1>
</div>

<a href="add_item.php" class="add-btn">+ Add New Dish</a>

<div class="menu-container">
    <?php
    $result = mysqli_query($connection, "SELECT * FROM menu_items");

    while ($row = mysqli_fetch_assoc($result)) {
        echo "
        <div class='menu-card'>
            <img src='images/".$row['image']."' alt='Food Image'>
            <h3>".$row['name']."</h3>
            <p>".$row['description']."</p>
            <div class='price'>₹".$row['price']."</div>
        </div>
        ";
    }
    ?>
</div>

</body>
</html>

