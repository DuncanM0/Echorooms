<?php
session_start();

$cartContents = isset($_SESSION['cart']) ? $_SESSION['cart'] : array();

?>
<html>
<header>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>ReDRUG</title>
  <link href="../CSS/pretty.css" rel="stylesheet" type="text/css" />

 <link rel="apple-touch-icon" sizes="57x57" href="../IMAGES/imag/apple-icon-57x57.png">
 <link rel="apple-touch-icon" sizes="60x60" href="../IMAGES/imag/apple-icon-60x60.png">
 <link rel="apple-touch-icon" sizes="72x72" href="../IMAGES/imag/apple-icon-72x72.png">
 <link rel="apple-touch-icon" sizes="76x76" href="../IMAGES/imag/apple-icon-76x76.png">
 <link rel="apple-touch-icon" sizes="114x114" href="../IMAGES/imag/apple-icon-114x114.png">
 <link rel="apple-touch-icon" sizes="120x120" href="../IMAGES/imag/apple-icon-120x120.png">
 <link rel="apple-touch-icon" sizes="144x144" href="../IMAGES/imag/apple-icon-144x144.png">
 <link rel="apple-touch-icon" sizes="152x152" href="../IMAGES/imag/apple-icon-152x152.png">
 <link rel="apple-touch-icon" sizes="180x180" href="../IMAGES/imag/apple-icon-180x180.png">
 <link rel="icon" type="image/png" sizes="192x192"  href="../IMAGES/imag/android-icon-192x192.png">
 <link rel="icon" type="image/png" sizes="32x32" href="../IMAGES/imag/favicon-32x32.png">
 <link rel="icon" type="image/png" sizes="96x96" href="../IMAGES/imag/favicon-96x96.png">
 <link rel="icon" type="image/png" sizes="16x16" href="../IMAGES/imag/favicon-16x16.png">
 <link rel="manifest" href="../IMAGES/imag/manifest.json">
 <meta name="msapplication-TileColor" content="#ffffff">
 <meta name="msapplication-TileImage" content="../IMAGES/imag/ms-icon-144x144.png">
 <meta name="theme-color" content="#ffffff">

<img class="imageBanner" src="../../IMAGES/logo.png" width="525px"  height="385px"> 

<style>
        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            margin: 0;
            font-family: Arial, sans-serif;
        }

        nav {
          height:80px;
        }

        main {
            flex: 1;
            padding: 20px;
        }

        .cart-container {
            background-color: #f9f9f9;
            border: 1px solid #ddd;
            padding: 10px;
            border-radius: 5px;
        }

        .cart-item {
            display: flex;
            align-items: center;
            margin-bottom: 10px;
        }

        .product-image {
            width: 50px;
            height: 50px;
            margin-right: 10px;
        }

        footer {
            color: white;
            text-align: center;
            padding: 10px;
            margin-top: auto;
        }

        .empty-cart-container {
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh; /* Adjust as needed */
    }

    .empty-cart-message {
        text-align: center;
        padding: 20px;
        background-color: #f2f2f2;
        border: 1px solid #ddd;
        border-radius: 10px; /* Rounded corners */
        max-width: 300px; /* Adjust the maximum width as needed */
        width: 100%; /* Ensure responsiveness */
        margin: auto; /* Center horizontally */
    }

    .empty-cart-message p {
        margin-bottom: 10px;
    }

    .empty-cart-message img {
        max-width: 100px;
        margin-top: 10px;
    }




    </style>

</header>

<nav>
  <ul>
  <li><a href="../../HTML/home page.html">HOME PAGE</a></li>
  <li><a href="../../HTML/shop.html">SHOP</a></li>
  <li><a href="viewCart.php"> <img src="../../IMAGES/cart.png" width="40px"  height="40px"> </a></li>
  </ul>
</nav>

<footer>
  <p>&copy; 2024 WAGTOTW. All rights reserved.</p>
</footer>






<?php
if (empty($cartContents)) {
  echo "<div class='empty-cart-message'>";
  echo "<p>Your shopping cart is currently empty.</p>";
  echo "<img src='../IMAGES/empty cart.jpg' alt='Empty Cart Image'>";
  echo "</div>";
} else {
    echo "<div class='empty-cart-message'>";
    echo "<div class='cart-container'>";
    $totalPrice = 0;

    foreach ($cartContents as $product => $item) {
        echo "<div class='cart-item'>";

        if (!is_array($item) || !array_key_exists('quantity', $item) || !array_key_exists('price', $item)) {
            echo "</div>";
            continue;
        }

        $subtotal = $item['quantity'] * $item['price'];
        $totalPrice += $subtotal;

        $imageUrl = isset($item['image']) ? $item['image'] : '';

        echo "<img src='$imageUrl' class='product-image' alt='Product Image'>";
        echo "<div>";
        echo "<strong>$product</strong><br>";
        echo "Quantity: {$item['quantity']} - £{$item['price']} ";
        echo "</div>";

        echo "</div>";
    }

    echo "<div>SubTotal : £ $totalPrice</div>";
    echo "<button Add to Cart</button><a href='../../HTML/Checkout.html'>Checkout</a>";
    echo "<button Add to Cart</button><a href='clearCart.php'>Clear Cart</a>";
    echo "</div>";
}
?>


</body>
</html>