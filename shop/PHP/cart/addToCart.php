<?php
session_start();

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = array();
}

$product = $_POST['product'];
$quantity = $_POST['quantity'];
$price = $_POST['price'];
$imageUrl = $_POST['image'];

$_SESSION['cart'][$product] = array(
    'quantity' => $quantity,
    'price' => $price,
    'image' => $imageUrl,
);

echo "Product added to cart!";

header("Location: {$_SERVER['HTTP_REFERER']}");
exit;
?>
