<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}
include("../config.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../css/admin.css">
</head>
<body>
    <center>
    <header>
        <h1>Welcome, <?php echo htmlspecialchars($_SESSION['admin']); ?>!</h1>
    </header>
    <br>

    <nav>
        <ul>
            <li><h2><a href="products.php">📦 Manage Products</a></h2></li>
            <br>
            <li><h2><a href="orders.php">🛒 View Orders</a></h2></li>
            <br>
            <li><h2><a href="users.php">👥 Manage Users</a></h2></li>
            <br>
            <li><h2><a href="logout.php">🚪 Logout</a></h2></li>
        </ul>
    </nav>
    </center>
</body>
</html>



