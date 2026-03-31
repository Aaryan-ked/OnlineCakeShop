<?php
session_start();
$cartEmpty = (!isset($_SESSION['cart']) || count($_SESSION['cart']) == 0);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Your Cart</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .empty-cart {
            background: white;
            max-width: 500px;
            margin: 80px auto;
            padding: 40px;
            border-radius: 25px;
            text-align: center;
            box-shadow: 0 15px 35px rgba(0,0,0,0.15);
        }
        .empty-cart h2 {
            margin-bottom: 15px;
        }
        .empty-cart p {
            color: #666;
            margin-bottom: 25px;
        }
    </style>
</head>
<body>

<?php if ($cartEmpty): ?>

<div class="empty-cart">
    <h2>🛒 Your Cart is Empty</h2>
    <p>Add some delicious cakes to get started!</p>
    <a href="cakes.php" class="button">🍰 Browse Cakes</a>
</div>

<?php else: ?>

<h1>🛒 Your Cart</h1>

<table>
<tr>
    <th>Cake</th>
    <th>Price</th>
    <th>Qty</th>
    <th>Subtotal</th>
    <th>Action</th>
</tr>

<?php
$total = 0;
foreach ($_SESSION['cart'] as $index => $item):
    $subtotal = $item['price'] * $item['quantity'];
    $total += $subtotal;
?>
<tr>
    <td><?= $item['name'] ?></td>
    <td>₹<?= $item['price'] ?></td>
    <td><?= $item['quantity'] ?></td>
    <td>₹<?= $subtotal ?></td>
    <td>
        <a href="remove_from_cart.php?index=<?= $index ?>">❌ Remove</a>
    </td>
</tr>
<?php endforeach; ?>

<tr>
    <td colspan="3"><strong>Total</strong></td>
    <td colspan="2"><strong>₹<?= $total ?></strong></td>
</tr>
</table>

<div style="text-align:center;">
    <a href="cakes.php" class="button">➕ Add More</a>
    <a href="checkout.php" class="button">💳 Checkout</a>
</div>

<?php endif; ?>

</body>
</html>