<?php
session_start();
include("../backend/config.php");
if (!isset($_SESSION['admin'])) {
    header("Location: ../backend/login.php");
    exit();
}

$order_id = $_GET['id'];
$items = mysqli_query($conn, "SELECT * FROM order_items WHERE order_id=$order_id");
?>

<!DOCTYPE html>
<html>
<head>
<title>Order Details</title>
<link rel="stylesheet" href="../style.css">
</head>
<body>

<div class="admin-card">
<h2>🧾 Order #<?= $order_id ?></h2>

<table>
<tr>
    <th>Item</th>
    <th>Qty</th>
    <th>Price</th>
</tr>

<?php while ($row = mysqli_fetch_assoc($items)) { ?>
<tr>
    <td><?= $row['product_name'] ?></td>
    <td><?= $row['quantity'] ?></td>
    <td>₹<?= $row['price'] * $row['quantity'] ?></td>
</tr>
<?php } ?>

</table>

<a class="button" href="view_orders.php">⬅ Back</a>
</div>

</body>
</html>