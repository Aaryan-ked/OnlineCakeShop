<?php
session_start();
include("backend/config.php");

if (!isset($_SESSION['user'])) {
    header("Location: backend/login.php");
    exit();
}

if (!isset($_SESSION['cart']) || count($_SESSION['cart']) == 0) {
    die("Your cart is empty.");
}

/* Calculate total */
$total = 0;
foreach ($_SESSION['cart'] as $item) {
    $total += $item['price'] * $item['quantity'];
}

/* When payment is submitted */
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['pay'])) {

    $user_email = $_SESSION['user'];

    /* Save order */
    mysqli_query($conn,
        "INSERT INTO orders (user_email, total)
         VALUES ('$user_email', $total)"
    );

    $order_id = mysqli_insert_id($conn);

    /* Save order items with quantity */
    foreach ($_SESSION['cart'] as $item) {
        $name = $item['name'];
        $price = $item['price'];
        $qty = $item['quantity'];

        mysqli_query($conn,
            "INSERT INTO order_items (order_id, product_name, price, quantity)
             VALUES ($order_id, '$name', $price, $qty)"
        );
    }

    /* Save items for receipt before clearing cart */
    $receiptItems = $_SESSION['cart'];

    $_SESSION['cart'] = [];
    ?>

<!DOCTYPE html>
<html>
<head>
    <title>Payment Successful</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            background: linear-gradient(to right, #d4fc79, #96e6a1);
            font-family: 'Segoe UI', sans-serif;
            text-align: center;
            padding: 60px;
        }
        .success-card {
            background: white;
            max-width: 500px;
            margin: auto;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 6px 15px rgba(0,0,0,0.2);
        }
    </style>
</head>
<body>

<div class="success-card">
    <h2>✅ Payment Successful</h2>
    <p><strong>Total Paid: ₹<?= $total ?></strong></p>

    <h3>🧾 Order Receipt</h3>
    <table style="margin:auto;">
        <tr>
            <th>Item</th>
            <th>Qty</th>
            <th>Price</th>
        </tr>
        <?php foreach ($receiptItems as $item): ?>
        <tr>
            <td><?= $item['name'] ?></td>
            <td><?= $item['quantity'] ?></td>
            <td>₹<?= $item['price'] * $item['quantity'] ?></td>
        </tr>
        <?php endforeach; ?>
    </table>

    <br>
    <a href="index.html" class="button">🏠 Back to Home</a>
</div>

</body>
</html>

<?php
exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Checkout</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>💳 Payment Details</h2>

<form method="post">
    <input type="text" placeholder="Name on Card" required><br>
    <input type="text" placeholder="Card Number" maxlength="16" required><br>
    <input type="month" required><br>
    <input type="number" placeholder="CVV" maxlength="3" required><br>

    <p><strong>Total Amount: ₹<?= $total ?></strong></p>

    <input type="hidden" name="pay" value="1">
    <button class="button">Pay Now</button>
</form>

</body>
</html>