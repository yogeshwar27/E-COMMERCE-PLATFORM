<?php
session_start();
include("config.php");
include("includes/header.php");

if(!isset($_SESSION['user_id'])){
    echo "<div class='container'><h2>Please log in to view your orders.</h2></div>";
    include("includes/footer.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$result = mysqli_query($conn, "SELECT * FROM orders WHERE user_id='$user_id'");
?>

<div class="container">
    <h2>Your Orders</h2>
    <table>
        <tr><th>ID</th><th>Total</th><th>Status</th><th>Date</th></tr>
        <?php while($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td>₹<?php echo $row['total_amount']; ?></td>
            <td><?php echo $row['order_status']; ?></td>
            <td><?php echo $row['order_date']; ?></td>
        </tr>
        <?php } ?>
    </table>
</div>

<?php include("includes/footer.php"); ?>
