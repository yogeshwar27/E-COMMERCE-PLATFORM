<?php
include("config.php");
include("includes/header.php");

$id = $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM products WHERE id=$id");
$product = mysqli_fetch_assoc($result);
?>
<center>
<div class="container">
    <h1><?php echo $product['product_name']; ?></h1>
    <img src="uploads/<?php echo $product['image']; ?>" alt="<?php echo $product['product_name']; ?>">
    <p><?php echo $product['description']; ?></p>
    <p>Price: ₹<?php echo $product['price']; ?></p>
    <a href="cart.php?action=add&id=<?php echo $product['id']; ?>" class="btn">Add to Cart</a>
</div>
</center>
<?php include("includes/footer.php"); ?>
