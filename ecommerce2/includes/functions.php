<?php
// Sanitize user input
function sanitize($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

// Format price with currency
function formatPrice($amount) {
    return "₹" . number_format($amount, 2);
}

// Check if user is logged in
function isUserLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Check if admin is logged in
function isAdminLoggedIn() {
    return isset($_SESSION['admin']);
}

// Redirect helper
function redirect($url) {
    header("Location: $url");
    exit();
}

// Get product by ID
function getProduct($conn, $id) {
    $result = mysqli_query($conn, "SELECT * FROM products WHERE id='$id'");
    return mysqli_fetch_assoc($result);
}

// Get cart items for user
function getCartItems($conn, $user_id) {
    $query = "SELECT c.*, p.product_name, p.price, p.image 
              FROM cart c 
              JOIN products p ON c.product_id = p.id 
              WHERE c.user_id='$user_id'";
    return mysqli_query($conn, $query);
}

// Calculate cart total
function getCartTotal($conn, $user_id) {
    $items = getCartItems($conn, $user_id);
    $total = 0;
    while($row = mysqli_fetch_assoc($items)){
        $total += $row['price'] * $row['quantity'];
    }
    return $total;
}
?>
