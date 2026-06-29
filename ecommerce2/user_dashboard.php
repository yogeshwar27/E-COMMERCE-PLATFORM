<?php
session_start();
include("config.php");
include("includes/header.php");

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}
?>

<div class="container">
    <h2>Welcome, <?php echo $_SESSION['user_name']; ?>!</h2>
    <ul>
        <li><a href="products.php">Browse Products</a></li>
        <br>
        <li><a href="cart.php">View Cart</a></li>
        <br>
        <li><a href="orders.php">My Orders</a></li>
        <br>
        <li><a href="profile.php">My Profile</a></li>
        <br>
        <li><a href="logout.php">Logout</a></li>
        
    </ul>
</div>

<?php include("includes/footer.php"); ?>
