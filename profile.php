<?php
session_start();
include_once 'dbconnect.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$userId = $_SESSION['user_id'];

try {

    $stmt = $pdo->prepare("SELECT name, email, password FROM users WHERE id = ?");
    $stmt->execute([$userId]);
    $user = $stmt->fetch();

    $name = $user['name'];
    $email = $user['email'];
    $password = $user['password'];

    // Verwerk update
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $newName = $_POST['name'] ?? $name;
        $newEmail = $_POST['email'] ?? $email;
        $newPassword = $_POST['password'] ?? $password;

        if ($newPassword !== $password) {
            $newPasswordHashed = password_hash($newPassword, PASSWORD_DEFAULT);
        } else {
            $newPasswordHashed = $password;
        }

        $updateStmt = $pdo->prepare("UPDATE users SET name = ?, email = ?, password = ? WHERE id = ?");
        $updateStmt->execute([$newName, $newEmail, $newPasswordHashed, $userId]);

        // Herlaad nieuwe waarden
        $name = $newName;
        $email = $newEmail;
        $password = $newPasswordHashed;

        echo "<p class='green-text'>Profiel bijgewerkt!</p>";
    }

} catch (Exception $e) {
    echo "<p class='rede-text'>Fout: " . $e->getMessage() . "</p>";
}
?>
<link rel="stylesheet" href="style.css">
<div class="bg-licham">
    <h1 class="profile-title">Profiel van <?= ($name) ?></h1>

    <div class="profile-wrapper">
        <div class="profile-details">
            <p><strong>Naam:</strong> <?= ($name) ?></p>
            <p><strong>Email:</strong> <?= ($email) ?></p>
        </div>

        <h2 class="section-title">Gegevens bijwerken</h2>

        <div class="profile-form-box">
            <form method="post">
                <label for="name">Naam:</label>
                <input type="text" name="name" id="name" class="form-input" required>

                <label for="email">Email:</label>
                <input type="email" name="email" id="email" class="form-input" required>

                <label for="password">Wachtwoord:</label>
                <input type="password" name="password" id="password" class="form-input" required>

                <button type="submit" class="form-button">Opslaan</button>
            </form>
        </div>

        <div class="link-wrapper">
            <a href="login.php" class="back-sign-button">← Back to login</a><br>
        </div>
    </div>
</div>
<footer class="bg-licham">

</footer>


