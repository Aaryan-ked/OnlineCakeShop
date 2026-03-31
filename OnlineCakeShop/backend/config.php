<?php
$conn = mysqli_connect("localhost", "root", "", "cake_shop", 3307);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>