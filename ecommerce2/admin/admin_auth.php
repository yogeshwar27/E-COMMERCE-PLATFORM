<?php
session_start();

// Check if admin session exists
if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}
?>
