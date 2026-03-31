<?php
session_start();
include("../backend/config.php");

if (!isset($_SESSION['admin'])) {
    header("Location: ../backend/login.php");
    exit();
}

$id = $_GET['id'];
$product = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM products WHERE id=$id"));

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $price = $_POST['price'];

    if (!empty($_FILES['image']['name'])) {

        // delete old image
        if (file_exists("../uploads/".$product['image'])) {
            unlink("../uploads/".$product['image']);
        }

        $image = $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], "../uploads/".$image);

        mysqli_query($conn,
            "UPDATE products SET price=$price, image='$image' WHERE id=$id"
        );
    } else {
        mysqli_query($conn,
            "UPDATE products SET price=$price WHERE id=$id"
        );
    }

    // ✅ Redirect with success flag
    header("Location: manage_products.php?updated=1");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Cake</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

<div class="admin-card">
    <h2>✏️ Edit Cake</h2>

    <form method="post" enctype="multipart/form-data">
        <p><strong><?= $product['name'] ?></strong></p>

        <input type="number" name="price" value="<?= $product['price'] ?>" required>
        <input type="file" name="image">

        <button class="button">Update Cake</button>
    </form>

    <br>
    <a href="manage_products.php">⬅ Back</a>
</div>

</body>
</html>