<?php
session_start();
include("config.php");
include("includes/header.php");

$user_id = $_SESSION['user_id'];

if(isset($_POST['checkout'])){
    $result = mysqli_query($conn, "SELECT c.*, p.price 
                                   FROM cart c 
                                   JOIN products p ON c.product_id = p.id 
                                   WHERE c.user_id='$user_id'");
    $total = 0;
    while($row = mysqli_fetch_assoc($result)){
        $total += $row['price'] * $row['quantity'];
    }

    mysqli_query($conn, "INSERT INTO orders (user_id, total_amount) VALUES ('$user_id','$total')");
    $order_id = mysqli_insert_id($conn);

    mysqli_data_seek($result, 0);
    while($row = mysqli_fetch_assoc($result)){
        mysqli_query($conn, "INSERT INTO order_items (order_id, product_id, quantity, price) 
                             VALUES ('$order_id', '{$row['product_id']}', '{$row['quantity']}', '{$row['price']}')");
    }

    mysqli_query($conn, "DELETE FROM cart WHERE user_id='$user_id'");
    echo "<p>Order placed successfully! <a href='orders.php'>View Orders</a></p>";
}
?>

<div class="container">
    <h2>Checkout</h2>
    <form method="post">
        <button type="submit" name="checkout">Confirm Order</button>
    </form>
</div>

<?php include("includes/footer.php"); ?>
