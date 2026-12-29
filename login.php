<?php 
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Rental Outdoor</title>
</head>
<body>
    <h2>Login Petugas Rental Outdoor</h2>
    <form action="proses_login.php" method="POST">
        <label>Username</label><br>
        <input type="text" name="username" required autofocus>
        <br><br>

        <label>Password</label><br>
        <input type="password" name="password" required>
        <br><br>

        <button type="submit" name="login">Login</button>
    </form>
</body>
</html>