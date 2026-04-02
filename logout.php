<?php
session_start();
unset($_SESSION['login']);
unset($_SESSION['email']);
unset($_SESSION['user_id']);

$_SESSION['alert'] = "Je bent uitgelogd";

header("Location: login.php");


?>

