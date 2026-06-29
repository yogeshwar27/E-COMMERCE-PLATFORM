<?php
session_start();
include("config.php");
include("includes/header.php");

if(isset($_POST['login'])){
    $email = $_POST['email'];
    $pass  = md5($_POST['password']);

    $query = "SELECT * FROM users WHERE email='$email' AND password='$pass'";
    $result = mysqli_query($conn, $query);

    if(mysqli_num_rows($result) == 1){
        $user = mysqli_fetch_assoc($result);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        header("Location: user_dashboard.php");
    } else {
        echo "<p>Invalid email or password!</p>";
    }
}
?>

<div class="container">
    <h2>Login</h2>
    <form method="post">
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" name="login">Login</button>
    </form>
</div>

<?php include("includes/footer.php"); ?>
