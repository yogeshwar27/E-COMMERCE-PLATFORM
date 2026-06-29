<?php
session_start();
include("config.php");
include("includes/header.php");

$result = mysqli_query($conn, "SELECT * FROM products");
?>

<div class="container">
    <h2 style="text-align:center; margin:30px 0;">All Products</h2>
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
