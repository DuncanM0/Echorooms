<?php
session_start();

$_SESSION['cart'] = array();

echo "Shopping cart cleared.";

header("Location: {$_SERVER['HTTP_REFERER']}");
exit;
?>