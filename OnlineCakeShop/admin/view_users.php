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
    <title>View Users</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

<div class="admin-card">
    <h2>👥 Registered Users</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Username</th>
            <th>Email</th>
        </tr>

        <?php
        $res = mysqli_query($conn, "SELECT * FROM users ORDER BY id DESC");
        while ($row = mysqli_fetch_assoc($res)) {
        ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['username'] ?></td>
            <td><?= $row['email'] ?></td>
        </tr>
        <?php } ?>
    </table>

    <br>
    <a href="dashboard.php" class="button">⬅ Back to Dashboard</a>
</div>

</body>
</html>