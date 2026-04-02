<?php
session_start();
include_once 'dbconnect.php';
include_once 'functions.php';


// Melding tonen na uitloggen
if (isset($_SESSION['alert'])) {
    echo "<p class='green-text'>" . $_SESSION['alert'] . "</p>";
    unset($_SESSION['alert']);
}

const EMAIL_REQUIRED = 'Vul je email in';
const PASSWORD_REQUIRED = 'Vul je wachtwoord in';

const CREDENTIALS_NOT_VALID = 'De ingevulde gebruikersnaam/wachtwoord combinatie is niet correct.';

$errors = [];
$inputs = [];

if (isset($_POST['send'])) {

    $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_SPECIAL_CHARS);
    $email = trim($email);
    if (empty($email)) {
        $errors['email'] = EMAIL_REQUIRED;
    } else {
        $inputs['email'] = $email;
    }

    $password = filter_input(INPUT_POST, 'password', FILTER_SANITIZE_SPECIAL_CHARS);
    $password = trim($password);
    if (empty($password)) {
        $errors['password'] = PASSWORD_REQUIRED;
    } else {
        $inputs['password'] = $password;
    }

    if (count($errors) == 0) {
        $result = checkLogin($inputs);

        switch ($result) {
            case 'member':
                header('location: homepage.php');
                break;
            case 'admin':
                header('location: admin.php');
                break;

            case 'FAILURE':
                $errors['credentials'] = CREDENTIALS_NOT_VALID;
                break;
        }
    }
}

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
    <a href="homepage.php" class="back-sign-button">← Back to Home</a>
    <div class="container">
        <div class="left-panel">
            <h2>Welcome Back!</h2>
            <p>Don’t have an account? Register now to get started.</p>
            <button class="sign-in-btn" onclick="window.location.href='register.php'">Sign Up</button>
        </div>
        <div class="right-panel">
            <h2>Sign In to Your Account</h2>
            <form action="login.php" method="POST">
                <label>Email:
                    <input type="email" name="email" required>
                </label>
                <label>Wachtwoord:
                    <input type="password" name="password" required>
                </label>
                <input type="submit" name="send">
            </form>
            <a href="forgotPassword.php">Forgot password</a>
        </div>
    </div>
</div>
</body>
</html>
