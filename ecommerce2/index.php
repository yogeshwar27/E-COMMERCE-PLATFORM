<?php
session_start();
include("config.php");
include("includes/header.php");

$result = mysqli_query($conn, "SELECT * FROM products LIMIT 8");
?>

<div class="hero">
  <h1>Welcome to Ecommerce</h1>
  <p>Your one-stop shop for everything you love</p>
  <br>
  <a href="products.php" class="btn btn-primary">Start Shopping</a>
</div>

<div class="container">
   <h2 style="text-align:center; margin:30px 0;">Featured Products</h2>
   <div class="products-grid">
        <?php while($row = mysqli_fetch_assoc($result)) { ?>
            <div class="product-card">
                <div class="product-image">
                    <img src="uploads/<?php echo $row['image']; ?>" alt="<?php echo $row['product_name']; ?>">
                </div>
                <div class="product-info">
                    <h3><?php echo $row['product_name']; ?></h3>
                    <p class="description"><?php echo $row['description']; ?></p>
                    <div class="product-footer">
                        <span class="price">₹<?php echo $row['price']; ?></span>
                        <div class="product-actions">
                            <a href="product.php?id=<?php echo $row['id']; ?>" class="btn btn-primary">View</a>
                            <a href="cart.php?action=add&id=<?php echo $row['id']; ?>" class="btn btn-primary">Add to Cart</a>
                        </div>
                    </div>
                </div>
            </div>
        <?php } ?>
   </div>
</div>

<?php include("includes/footer.php"); ?>
