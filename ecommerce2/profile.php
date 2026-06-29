<?php
session_start();
include("config.php");
include("includes/header.php");

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$result = mysqli_query($conn, "SELECT * FROM users WHERE id='$user_id'");
$user = mysqli_fetch_assoc($result);
?>

<div class="profile-page">
  <div class="profile-section">
    <h3>My Profile</h3>
    <?php if(!empty($user['image'])): ?>
      <img src="uploads/<?php echo $user['image']; ?>" alt="Profile Picture">
    <?php endif; ?>
    <p><strong>Name:</strong> <?php echo $user['name']; ?></p>
    <p><strong>Email:</strong> <?php echo $user['email']; ?></p>
    <a href="logout.php" class="btn btn-danger">Logout</a>
  </div>

  <div class="profile-sidebar">
    <div class="quick-links">
      <h3>Quick Links</h3>
      <ul>
        <li><a href="orders.php">My Orders</a></li>
        <li><a href="cart.php">My Cart</a></li>
        <li><a href="products.php">Browse Products</a></li>
        <li><a href="logout.php">Logout</a></li>
      </ul>
    </div>
  </div>
</div>

<?php include("includes/footer.php"); ?>
