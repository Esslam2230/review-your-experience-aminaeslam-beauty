<?php
session_start();

include_once 'functions.php';

if (!isLoggedIn()) {
    header('Location: login.php');
}

?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <link rel="stylesheet" href="style.css">
    <title>Admin</title>
</head>

<body>

<nav class="custom-navbar">
    <div class="navbar-container">
        <img class="logo-navbar" src="img/logo Beautty AminaEslam porject p3.png" alt="Logo">

        <input type="checkbox" id="menu-toggle" class="menu-toggle">
        <label for="menu-toggle" class="hamburger">&#9776;</label>

        <ul class="nav-links">
            <li><a href="homepage.php">Home</a></li>
            <li class="right"><a href="logout.php">Uitloggen</a></li>
        </ul>
    </div>
</nav>


<p>
    <?php
    echo $_SESSION['email'];
    ?>
</p>

<h2 class="admin-title">Admin Dashboard</h2>
<div class="card-container">
    <div class="card">
        <img src="img/products-img.png" alt="">
        <a href="admin-product.php">All Products</a>
    </div>
    <div class="card">
        <img src="img/users_img.webp" alt="">
        <a href="admin-users.php">All Users</a>
    </div>
</div>


</body>
</html>
