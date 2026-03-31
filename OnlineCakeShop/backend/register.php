<?php
include("config.php");

$success = "";
$error = "";
$showPopup = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST["email"];
    $pass = $_POST["password"];

    $check = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn, $check);

    if (mysqli_num_rows($result) > 0) {
        $error = "❌ Email already exists. Try a different one.";
    } else {
        $sql = "INSERT INTO users (email, password) VALUES ('$email', '$pass')";
        if (mysqli_query($conn, $sql)) {
            $success = "✅ Registration successful!";
            $showPopup = true;
        } else {
            $error = "❌ Something went wrong. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register - Cake Shop</title>
    <style>
        body {
            background: linear-gradient(to right, #ffecd2, #fcb69f);
            font-family: 'Segoe UI', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .card {
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.2);
            text-align: center;
            width: 300px;
        }
        h2 { margin-bottom: 20px; color: #ff69b4; }
        input[type="email"], input[type="password"] {
            width: 90%; padding: 10px; margin: 10px 0;
            border: 1px solid #ccc; border-radius: 8px;
        }
        .button {
            background: linear-gradient(to right, #ff5f6d, #ffc371);
            border: none; padding: 10px 25px;
            border-radius: 50px; color: white;
            font-weight: bold; cursor: pointer;
            margin-top: 10px;
        }
        .button:hover { background: linear-gradient(to right, #ff416c, #ff4b2b); }
        .error { color: red; font-size: 14px; }
        .success-popup {
            position: fixed;
            top: 20px;
            left: 50%;
            transform: translateX(-50%);
            background: #d4edda;
            color: #155724;
            padding: 15px 25px;
            border-radius: 10px;
            border: 1px solid #c3e6cb;
            box-shadow: 0 4px 12px rgba(0,0,0,0.2);
            z-index: 999;
        }
        a {
            margin-top: 15px;
            display: inline-block;
            color: #ff1493;
            text-decoration: none;
        }
        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

    <?php if ($showPopup): ?>
        <div class="success-popup" id="popup">✅ Registration successful! Redirecting to login...</div>
        <script>
            setTimeout(() => {
                window.location.href = "login.php";
            }, 2500); // 2.5 second delay
        </script>
    <?php endif; ?>

    <div class="card">
        <h2>Create an Account</h2>
        <?php if ($error) echo "<p class='error'>$error</p>"; ?>
        <form method="post">
            <input type="email" name="email" placeholder="Email" required><br>
            <input type="password" name="password" placeholder="Password" required><br>
            <input class="button" type="submit" value="Register">
        </form>
        <a href="login.php">Already have an account? Login</a>
    </div>
</body>
</html>
