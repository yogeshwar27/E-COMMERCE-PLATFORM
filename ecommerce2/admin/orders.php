<?php
session_start();
include("../config.php");

$result = mysqli_query($conn, "SELECT o.*, u.name 
                               FROM orders o 
                               JOIN users u ON o.user_id = u.id");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Orders</title>
    <link rel="stylesheet" href="../css/admin.css">
</head>
<body>
<h2>Orders</h2>
<table>
    <tr><th>ID</th><th>User</th><th>Total</th><th>Status</th><th>Date</th></tr>
    <?php while($row = mysqli_fetch_assoc($result)) { ?>
    <tr>
        <td><?php echo $row['id']; ?></td>
        <td><?php echo $row['name']; ?></td>
        <td>₹<?php echo $row['total_amount']; ?></td>
        <td><?php echo $row['order_status']; ?></td>
        <td><?php echo $row['order_date']; ?></td>
    </tr>
    <?php } ?>
</table>
</body>
</html>
