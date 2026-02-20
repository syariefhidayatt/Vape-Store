<?php 
// memanggil file proses
include "proses_login.php"; 
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Design by foolishdeveloper.com -->
    <title>Login</title>

    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/login.css">
</head>

<body>
    <div class="background">
        <div class="shape"></div>
        <div class="shape"></div>
    </div>
    <!-- data login akan dikirim ke proses_login.php -->
    <form action="proses_login.php" method="POST">
        <h3>Login Here</h3>
        <label for="username">Username</label>
        <input type="text" name="username" placeholder="Username" id="username">
        <label for="password">Password</label>
        <input type="password" name="password" placeholder="Password" id="password">
        <input type="submit" name="login" value="Login">
        <!-- <div class="social">
            <div class="go"><i class="fab fa-google"></i> Google</div>
            <div class="fb"><i class="fab fa-facebook"></i> Facebook</div>
        </div> -->
    </form>
</body>

</html>