<?php
require_once 'includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php?msg=login_required');
    exit;
}

$product_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$user_id    = $_SESSION['user_id'];

if ($product_id > 0) {
    // Check if product exists
    $check_product = mysqli_query($conn, "SELECT id FROM products WHERE id=$product_id");
    if (mysqli_num_rows($check_product) === 0) {
        header('Location: products.php');
        exit;
    }

    // Check if already in cart
    $check_cart = mysqli_query($conn, "SELECT id, quantity FROM cart WHERE user_id=$user_id AND product_id=$product_id");
    if (mysqli_num_rows($check_cart) > 0) {
        // Increase quantity
        $row = mysqli_fetch_assoc($check_cart);
        $new_qty = $row['quantity'] + 1;
        mysqli_query($conn, "UPDATE cart SET quantity=$new_qty WHERE user_id=$user_id AND product_id=$product_id");
    } else {
        // Add new item
        mysqli_query($conn, "INSERT INTO cart (user_id, product_id, quantity) VALUES ($user_id, $product_id, 1)");
    }
}

header('Location: cart.php?added=1');
exit;
?>
