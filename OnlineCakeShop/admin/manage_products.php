<?php
session_start();
include("../backend/config.php");
if (!isset($_SESSION['admin'])) {
    header("Location: ../backend/login.php");
    exit();
}

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];

    $img = mysqli_fetch_assoc(mysqli_query($conn, "SELECT image FROM products WHERE id=$id"));
    if ($img && file_exists("../uploads/".$img['image'])) {
        unlink("../uploads/".$img['image']);
    }

    mysqli_query($conn, "DELETE FROM products WHERE id=$id");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Cakes</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

<div class="admin-card">
<h2>🍰 Manage Cakes</h2>

<table>
<tr>
    <th>Cake</th>
    <th>Price</th>
    <th>Category</th>
    <th>Actions</th>
</tr>

<?php
$res = mysqli_query($conn, "SELECT * FROM products");
while ($row = mysqli_fetch_assoc($res)) {
?>
<tr>
    <td><?= $row['name'] ?></td>
    <td>₹<?= $row['price'] ?></td>
    <td><?= $row['category'] ?></td>
    <td>
        <a class="button" href="edit_product.php?id=<?= $row['id'] ?>">✏️ Edit</a>
        <a class="button" href="?delete=<?= $row['id'] ?>">❌ Delete</a>
    </td>
</tr>
<?php } ?>

</table>

<br>
<a class="button" href="dashboard.php">⬅ Back</a>
</div>

</body>
</html>