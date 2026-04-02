<?php
include 'dbconnect.php';
const NAME_REQUIRED = 'Vul je naam in';
const EMAIL_REQUIRED = 'Vul je email in';
const PASSWORD_REQUIRED = 'Vul je wachtwoord in';

$errors = [];
$inputs = [];

if (isset($_POST['send'])) {
    $name = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_SPECIAL_CHARS);
    $name = trim($name);
    if (empty($name)) {
        $errors['name'] = NAME_REQUIRED;
    } else {
        $inputs['name'] = $name;
    }

    $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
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

    if (count($errors) === 0) {
        global $pdo;
        $hashedPassword = password_hash($inputs['password'], PASSWORD_DEFAULT);
        $role = "member";

        $query = $pdo->prepare('INSERT INTO users (name, email, password, role) VALUES(:name, :email, :password, :role)');
        $query->bindParam(':name', $inputs['name']);
        $query->bindParam(':email', $inputs['email']);
        $query->bindParam(':password', $hashedPassword);
        $query->bindParam(':role', $role);
        $query->execute();

        header('location: login.php');

    }
}

?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Registratieformulier</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="licham">
    <a href="homepage.php" class="back-sign-button">← Back to Home</a>
    <div class="container">
        <div class="left-panel">
            <h2>Welcome to Our Website!</h2>
            <p>To keep connected with us, please login to your personal account.</p>
            <button class="sign-in-btn" onclick="window.location.href='login.php'">Sign Up</button>
        </div>
        <div class="right-panel">
            <h2>Create an Account!</h2>
            <form action="register.php" method="POST">
                <label>Naam:
                    <input type="text" name="name" required>
                </label>
                <label>Email:
                    <input type="email" name="email" required>
                </label>
                <label>Wachtwoord:
                    <input type="password" name="password" required>
                </label>
                <input type="submit" name="send" value="Sign Up">
            </form>
        </div>
    </div>
</div>

</body>
</html>
