<?php
session_start();
include("../backend/config.php");

if (!isset($_SESSION['admin'])) {
    header("Location: ../backend/login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST['name'];
    $price = $_POST['price'];
    $category = $_POST['category'];

    // Image upload
    $imageName = $_FILES['image']['name'];
    $tmpName = $_FILES['image']['tmp_name'];

    $uploadPath = "../uploads/" . $imageName;

    if (move_uploaded_file($tmpName, $uploadPath)) {

        mysqli_query($conn,
            "INSERT INTO products (name, price, image, category)
             VALUES ('$name', $price, '$imageName', '$category')"
        );

        $success = "Cake added successfully!";
    } else {
        $error = "Image upload failed!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Cake</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

<div class="admin-card">
    <h2>➕ Add New Cake</h2>

    <?php if (isset($success)) echo "<p style='color:green'>$success</p>"; ?>
    <?php if (isset($error)) echo "<p style='color:red'>$error</p>"; ?>

    <form method="post" enctype="multipart/form-data">
        <input type="text" name="name" placeholder="Cake Name" required>
        <input type="number" name="price" placeholder="Price" required>

        <select name="category" required>
            <option value="">Select Category</option>
            <option value="Best Seller">Best Seller</option>
            <option value="All Cakes">All Cakes</option>
        </select>

        <input type="file" name="image" accept="image/*" required>

        <button class="button">Add Cake</button>
    </form>

    <br>
    <a href="dashboard.php">⬅ Back to Dashboard</a>
</div>

</body>
</html>