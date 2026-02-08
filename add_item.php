<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="form-box">
    <h2>Add New Dish</h2>

    <form action="insert_item.php" method="POST" enctype="multipart/form-data">
        <input type="text" name="name" placeholder="Dish Name" required>

        <textarea name="description" placeholder="Description" required></textarea>

        <input type="number" name="price" placeholder="Price" required>

        <input type="file" name="image" required>

        <button type="submit">Add Dish</button>
    </form>
</div>

</body>
</html>
