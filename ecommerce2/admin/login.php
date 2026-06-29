<?php
session_start();
include("../config.php");

if(isset($_POST['login'])){
    $username = $_POST['username'];
    $pass     = md5($_POST['password']);

    $query = "SELECT * FROM admin WHERE username='$username' AND password='$pass'";
    $result = mysqli_query($conn, $query);

    if(mysqli_num_rows($result) == 1){
        $_SESSION['admin'] = $username;
        header("Location: dashboard.php");
    } else {
        echo "<p>Invalid credentials!</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <link rel="stylesheet" href="../css/admin.css">
</head>
<body>
    <div class="login-box">
        <h2>Admin Login</h2>
        <form method="post" autocomplete="off">
            <label for="username" class="sr-only">Username</label>
            <input type="text" id="username" name="username" placeholder="Username" required>

            <label for="password" class="sr-only">Password</label>
            <input type="password" id="password" name="password" placeholder="Password" required>

            <button type="submit" name="login">Login</button>
        </form>
    </div>
</body>
</html>

