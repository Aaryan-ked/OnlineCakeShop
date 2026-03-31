<?php
session_start();
include("../backend/config.php");
if (!isset($_SESSION['admin'])) {
    header("Location: ../backend/login.php");
    exit();
}

$totalProducts = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM products"));
$totalOrders   = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM orders"));
$totalUsers    = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM users"));
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

<div class="admin-card">
    <h2>👑 Admin Dashboard</h2>

    <table>
        <tr>
            <th>Total Cakes</th>
            <th>Total Orders</th>
            <th>Total Users</th>
        </tr>
        <tr>
            <td><?= $totalProducts ?></td>
            <td><?= $totalOrders ?></td>
            <td><?= $totalUsers ?></td>
        </tr>
    </table>

    <br>
    <a class="button" href="add_product.php">➕ Add Cake</a>
    <a class="button" href="manage_products.php">🍰 Manage Cakes</a>
    <a class="button" href="view_orders.php">📦 View Orders</a>
    <a class="button" href="view_users.php">👥 View Users</a>
    <a class="button" href="../backend/logout.php">🚪 Logout</a>
</div>

</body>
</html>