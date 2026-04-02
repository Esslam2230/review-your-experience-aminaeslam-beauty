<?php
session_start();
include_once 'dbconnect.php';
include_once 'functions.php';


?>

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Inloggen</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="licham">
    <a href="login.php" class="back-sign-button">← Back to login</a>
    <div class="container">
        <h1>Reset your password</h1>
        <p>An e-mail will be send to you with instructions on how to reset your password.</p>
        <form action="reset-request.inc.php" method="post">
            <input type="email" name="email" placeholder="Enter your e-mail adderss...">
            <button type="submit" name="reset-request-submit">Resceive new password by email</button>
        </form>


    </div>
</div>
</body>
</html>
