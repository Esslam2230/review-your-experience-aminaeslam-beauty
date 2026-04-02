<?php
require_once("dbconnect.php");

//  Gebruiker verwijderen
if (isset($_GET['delete_id'])) {
    $userId = intval($_GET['delete_id']);

    $delete = $pdo->prepare("DELETE FROM users WHERE id = :id");
    $delete->bindParam(':id', $userId);
    $delete->execute();

    echo "<p class='green-text'> Gebruiker verwijderd</p>";
}

// Gebruiker toevoegen
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {
    $name = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_SPECIAL_CHARS);
    $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    if ($name && $email && $password) {
        $insert = $pdo->prepare("INSERT INTO users (name, email, password) VALUES (:name, :email, :password)");
        $insert->bindParam(':name', $name);
        $insert->bindParam(':email', $email);
        $insert->bindParam(':password', $password);
        $insert->execute();


    }
}

//  Alle gebruikers ophalen
$users = $pdo->query("SELECT * FROM users")->fetchAll(PDO::FETCH_ASSOC);
?>

<link rel="stylesheet" href="style.css">
<a href="admin.php" class="back-sign-button">← Back to Admin</a><br>
<br>
<h2 class="admin-title">Nieuwe gebruiker toevoegen</h2>
<div class="admin-product-form-container">
    <form method="post" enctype="multipart/form-data">
        <label for="name">Naam:</label>
        <input type="text" name="name" id="name" required>

        <label for="email">E-mail:</label>
        <input type="email" name="email" id="email" required>

        <label for="password">Wachtwoord:</label>
        <input type="password" name="password" id="password" required>

        <input type="submit" name="submit" value="Gebruiker toevoegen">
    </form>
</div>


<!-- Overzicht van gebruikers -->
<h2 class="admin-title">Alle gebruikers</h2>
<table class="admin-user-table">
    <tr>
        <th>ID</th>
        <th>Naam</th>
        <th>Email</th>
        <th>Actie</th>
    </tr>
    <?php foreach ($users as $user): ?>
        <tr>
            <td><?= $user['id'] ?></td>
            <td><?= htmlspecialchars($user['name']) ?></td>
            <td><?= htmlspecialchars($user['email']) ?></td>
            <td>
                <a class="admin-user-delete-link" href="admin-users.php?delete_id=<?= $user['id'] ?>" onclick="return confirm('Weet je zeker dat je deze gebruiker wilt verwijderen?')">🗑 Verwijder</a>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

