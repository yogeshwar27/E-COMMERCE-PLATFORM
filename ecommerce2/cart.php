<?php
session_start();
include("config.php");
include("includes/header.php");

if(isset($_GET['action']) && $_GET['action'] == "add"){
    $id = $_GET['id'];
    $user_id = $_SESSION['user_id'];

    $check = mysqli_query($conn, "SELECT * FROM cart WHERE user_id='$user_id' AND product_id='$id'");
    if(mysqli_num_rows($check) > 0){
        mysqli_query($conn, "UPDATE cart SET quantity = quantity + 1 WHERE user_id='$user_id' AND product_id='$id'");
    } else {
        mysqli_query($conn, "INSERT INTO cart (user_id, product_id, quantity) VALUES ('$user_id','$id',1)");
    }
}

$result = mysqli_query($conn, "SELECT c.*, p.product_name, p.price, p.image 
                               FROM cart c 
                               JOIN products p ON c.product_id = p.id 
                               WHERE c.user_id='{$_SESSION['user_id']}'");
?>

<div class="container">
    <h2>Your Cart</h2>
    <table>
        <tr>
            <th>Image</th><th>Name</th><th>Price</th><th>Quantity</th><th>Total</th>
        </tr>
        <?php 
        $grand_total = 0;
        while($row = mysqli_fetch_assoc($result)) { 
            $total = $row['price'] * $row['quantity'];
            $grand_total += $total;
        ?>
        <tr>
            <td><img src="uploads/<?php echo $row['image']; ?>" width="50"></td>
            <td><?php echo $row['product_name']; ?></td>
            <td>₹<?php echo $row['price']; ?></td>
            <td><?php echo $row['quantity']; ?></td>
            <td>₹<?php echo $total; ?></td>
        </tr>
        <?php } ?>
    </table>
    <h3>Grand Total: ₹<?php echo $grand_total; ?></h3>
    <a href="checkout.php" class="btn">Proceed to Checkout</a>
</div>

<?php include("includes/footer.php"); ?>
