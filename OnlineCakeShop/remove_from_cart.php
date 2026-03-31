<?php
session_start();

if (isset($_GET['index']) && isset($_SESSION['cart'])) {

    $index = $_GET['index'];

    // Remove item
    unset($_SESSION['cart'][$index]);

    // Re-index array (VERY IMPORTANT)
    $_SESSION['cart'] = array_values($_SESSION['cart']);
}

header("Location: cart.php");
exit();