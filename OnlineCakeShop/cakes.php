<?php
session_start();
include("backend/config.php");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Our Cakes - Online Cake Shop</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>🍰 Our Cakes</h1>

<h2>Best Sellers</h2>
<div class="cake-grid">
<?php
$result = mysqli_query($conn, "SELECT * FROM products WHERE category='Best Seller'");
while ($row = mysqli_fetch_assoc($result)) {
?>
    <div class="cake-card">
        <img src="uploads/<?php echo $row['image']; ?>">
        <div class="cake-info">
            <h3><?php echo $row['name']; ?></h3>
            <p>₹<?php echo $row['price']; ?></p>
            <form method="post" action="add_to_cart.php">
                <input type="hidden" name="name" value="<?php echo $row['name']; ?>">
                <input type="hidden" name="price" value="<?php echo $row['price']; ?>">
                <button class="button">Add to Cart</button>
            </form>
        </div>
    </div>
<?php } ?>
</div>

<h2>All Cakes</h2>
<div class="cake-grid">
<?php
$result = mysqli_query($conn, "SELECT * FROM products WHERE category='All Cakes'");
while ($row = mysqli_fetch_assoc($result)) {
?>
    <div class="cake-card">
        <img src="uploads/<?php echo $row['image']; ?>">
        <div class="cake-info">
            <h3><?php echo $row['name']; ?></h3>
            <p>₹<?php echo $row['price']; ?></p>
            <form method="post" action="add_to_cart.php">
                <input type="hidden" name="name" value="<?php echo $row['name']; ?>">
                <input type="hidden" name="price" value="<?php echo $row['price']; ?>">
                <button class="button">Add to Cart</button>
            </form>
        </div>
    </div>
<?php } ?>
</div>

<br>
<a href="cart.php" class="button">🛒 View Cart</a>
<a href="index.html" class="button">🏠 Home</a>

</body>
</html>