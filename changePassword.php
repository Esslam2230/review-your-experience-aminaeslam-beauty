<?php
session_start();

// Check of gebruiker is ingelogd
if (!isset($_SESSION['user_id'])) {
    die("Je moet ingelogd zijn om je wachtwoord te veranderen.");
}

$message = '';
$errors = [];

try {
    $db = new PDO("mysql:host=localhost;dbname=beauty_shop", "root", "");

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $oldPassword = $_POST['oldPassword'] ?? '';
        $newPassword = $_POST['newPassword'] ?? '';
        $confirmPassword = $_POST['confirmPassword'] ?? '';

        // Basiscontrole
        if (empty($oldPassword) || empty($newPassword) || empty($confirmPassword)) {
            $errors[] = "Alle velden zijn verplicht.";
        }

        if (strlen($newPassword) < 6) {
            $errors[] = "Nieuw wachtwoord moet minstens 6 tekens lang zijn.";
        }

        if ($newPassword !== $confirmPassword) {
            $errors[] = "Nieuw wachtwoord en bevestiging komen niet overeen.";
        }

        if (empty($errors)) {
            // Haal huidige wachtwoord op uit de database
            $stmt = $db->prepare("SELECT password FROM users WHERE id = ?");
            $stmt->execute([$_SESSION['user_id']]);
            $user = $stmt->fetch();

            if (!$user || !password_verify($oldPassword, $user['password'])) {
                $errors[] = "Oude wachtwoord is onjuist.";
            } else {
                // Update wachtwoord
                $newHash = password_hash($newPassword, PASSWORD_DEFAULT);
                $update = $db->prepare("UPDATE users SET password = ? WHERE id = ?");
                $update->execute([$newHash, $_SESSION['user_id']]);

                $message = "Je wachtwoord is succesvol gewijzigd.";
            }
        }
    }
} catch (PDOException $e) {
    $errors[] = "Databasefout: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Wachtwoord wijzigen</title>
    <link rel="stylesheet" href="style.css">

</head>
<body class="bg-licham">
<a href="homepage.php" class="back-sign-button">← Back to Home</a>

<div class="profile-form-box">
    <h2 class="section-title">Wachtwoord wijzigen</h2>

    <?php if (!empty($errors)): ?>
        <div style="color: red;">
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <?php if ($message): ?>
        <p style="color: green;"><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>

    <form method="POST" action="changePassword.php">
        <label>Oude wachtwoord:<br>
            <input type="password" name="oldPassword" class="form-input" required>
        </label><br><br>

        <label>Nieuw wachtwoord:<br>
            <input type="password" name="newPassword" class="form-input" required>
        </label><br><br>

        <label>Bevestig nieuw wachtwoord:<br>
            <input type="password" name="confirmPassword" class="form-input" required>
        </label><br><br>

        <input type="submit" class="form-button" value="Wachtwoord wijzigen">
    </form>
</div>
</body>
</html>
