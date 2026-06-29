<?php
session_start();
include("../config.php");

$id = $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM products WHERE id='$id'");
$product = mysqli_fetch_assoc($result);

if(isset($_POST['update'])){
    $name = $_POST['name'];
    $desc = $_POST['description'];
    $price = $_POST['price'];
    $cat = $_POST['category'];
    $stock = $_POST['stock'];

    $query = "UPDATE products SET product_name='$name', description='$desc', price='$price', category='$cat', stock='$stock' WHERE id='$id'";
    mysqli_query($conn, $query);
    echo "<p>Product updated successfully!</p>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Product</title>
    <link rel="stylesheet" href="../css/admin.css">
</head>
<body>
<h2>Edit Product</h2>
<form method="post">
    <input type="text" name="name" value="<?php echo $product['product_name']; ?>" required>
    <textarea name="description"><?php echo $product['description']; ?></textarea>
    <input type="number" step="0.01" name="price" value="<?php echo $product['price']; ?>" required>
    <input type="text" name="category" value="<?php echo $product['category']; ?>">
    <input type="number" name="stock" value="<?php echo $product['stock']; ?>">
    <button type="submit" name="update">Update Product</button>
</form>
</body>
</html>
