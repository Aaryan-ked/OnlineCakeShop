<?php
session_start();

$name = $_POST['name'];
$price = $_POST['price'];

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

/* Check if cake already exists in cart */
$found = false;
foreach ($_SESSION['cart'] as &$item) {
    if ($item['name'] === $name) {
        $item['quantity'] += 1;
        $found = true;
        break;
    }
}

/* If not found, add new item */
if (!$found) {
    $_SESSION['cart'][] = [
        'name' => $name,
        'price' => $price,
        'quantity' => 1
    ];
}

header("Location: cakes.php");
exit();