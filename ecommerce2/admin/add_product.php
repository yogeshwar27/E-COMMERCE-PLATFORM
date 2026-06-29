<?php
session_start();
include("../config.php");

if(isset($_POST['add'])){
    $name = $_POST['name'];
    $desc = $_POST['description'];
    $price = $_POST['price'];
    $cat = $_POST['category'];
    $stock = $_POST['stock'];

    $image = $_FILES['image']['name'];
    $target = "../uploads/" . basename($image);
    move_uploaded_file($_FILES['image']['tmp_name'], $target);

    $query = "INSERT INTO products (product_name, description, price, image, category, stock) 
              VALUES ('$name','$desc','$price','$image','$cat','$stock')";
    mysqli_query($conn, $query);
    echo "<p>Product added successfully!</p>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product</title>
    <link rel="stylesheet" href="../css/admin.css">
</head>
<body>
    <center>
        <header>
        <h2>Add Product</h2>
    </header>
    </center>
    
<center>
    <section class="form-section">
        <form method="post" enctype="multipart/form-data">
            <label for="name"><strong>Product Name</strong></label><br>
            <input type="text" id="name" name="name" placeholder="Enter product name" required><br><br>

            <label for="description"><strong>Description</strong></label><br>
            <textarea id="description" name="description" placeholder="Enter product description"></textarea><br>
            <label for="price"><strong>Price ($)</strong></label><br>
            <input type="number" step="0.01" id="price" name="price" placeholder="Enter price" required><br><br>

            <label for="category"><strong>Category</strong></label><br>
            <input type="text" id="category" name="category" placeholder="Enter category"><br><br>

            <label for="stock"><strong>Stock</strong></label><br>
            <input type="number" id="stock" name="stock" placeholder="Enter stock quantity"><br><br>

            <label for="image"><strong>Product Image</strong></label><br>
            <input type="file" id="image" name="image" required><br><br>

            <button type="submit" name="add">➕ Add Product</button>
        </form>
    </section>
    </ce
</body>
</html>
