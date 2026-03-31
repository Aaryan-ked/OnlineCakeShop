<?php
session_start();
include("../backend/config.php");
if (!isset($_SESSION['admin'])) {
    header("Location: ../backend/login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Orders</title>
<link rel="stylesheet" href="../style.css">
</head>
<body>

<div class="admin-card">
<h2>📦 Orders</h2>

<table>
<tr>
    <th>Order ID</th>
    <th>User</th>
    <th>Total</th>
    <th>Action</th>
</tr>

<?php
$res = mysqli_query($conn, "SELECT * FROM orders ORDER BY id DESC");
while ($row = mysqli_fetch_assoc($res)) {
?>
<tr>
    <td>#<?= $row['id'] ?></td>
    <td><?= $row['user_email'] ?></td>
    <td>₹<?= $row['total'] ?></td>
    <td>
        <a class="button" href="view_order_items.php?id=<?= $row['id'] ?>">View</a>
    </td>
</tr>
<?php } ?>

</table>

<a class="button" href="dashboard.php">⬅ Back</a>
</div>

</body>
</html>