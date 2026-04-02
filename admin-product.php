<?php
require_once("dbconnect.php");

//  Afbeelding bijwerken
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_image']) && isset($_POST['product_id'])) {
    $product_id = $_POST['product_id'];
    $uploadDir = 'img/products/';

    // Haal huidige afbeelding op
    $stmt = $pdo->prepare("SELECT image FROM product WHERE id = :id");
    $stmt->bindParam(':id', $product_id);
    $stmt->execute();
    $product = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($product && isset($_FILES['new_image']) && $_FILES['new_image']['error'] === UPLOAD_ERR_OK) {
        $newFile = basename($_FILES['new_image']['name']);
        $targetFile = $uploadDir . $newFile;

        if (move_uploaded_file($_FILES['new_image']['tmp_name'], $targetFile)) {
            // Oude afbeelding verwijderen
            if (!empty($product['image']) && file_exists($uploadDir . $product['image'])) {
                unlink($uploadDir . $product['image']);
            }

            // Bijwerken in database
            $updateStmt = $pdo->prepare("UPDATE product SET image = :new_image WHERE id = :id");
            $updateStmt->bindParam(':new_image', $newFile);
            $updateStmt->bindParam(':id', $product_id);
            $updateStmt->execute();

            echo "<p class='green-text'>Afbeelding bijgewerkt.</p>";
        } else {
            echo "<p class='rede-text'>Uploaden mislukt.</p>";
        }
    }
}

// Product verwijderen
if (isset($_GET['delete_id']) && is_numeric($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];

    $stmt = $pdo->prepare("SELECT image FROM product WHERE id = :id");
    $stmt->bindParam(':id', $delete_id);
    $stmt->execute();
    $product = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($product) {
        $imagePath = 'img/products/' . $product['image'];
        if (file_exists($imagePath)) {
            unlink($imagePath);
        }

        $deleteStmt = $pdo->prepare("DELETE FROM product WHERE id = :id");
        $deleteStmt->bindParam(':id', $delete_id);
        $deleteStmt->execute();

        echo "<p class='green-text'>Product verwijderd.</p>";
    }
}

// Nieuw product toevoegen
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {
    $name = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_SPECIAL_CHARS);
    $brand = filter_input(INPUT_POST, 'brand', FILTER_SANITIZE_SPECIAL_CHARS);
    $description = filter_input(INPUT_POST, 'description', FILTER_SANITIZE_SPECIAL_CHARS);
    $price = filter_input(INPUT_POST, 'price', FILTER_VALIDATE_FLOAT);
    $category_id = filter_input(INPUT_POST, 'category_id', FILTER_VALIDATE_INT);

    if (!$category_id) {
        echo "<p class='rede-text'>Kies een geldige categorie.</p>";
    } elseif (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = 'img/products/';
        $filename = basename($_FILES['image']['name']);
        $targetFile = $uploadDir . $filename;

        if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
            $stmt = $pdo->prepare("INSERT INTO product (name, brand, description, price, image, category_id)
                                   VALUES (:name, :brand, :description, :price, :image, :category_id)");
            $stmt->bindParam(':name', $name);
            $stmt->bindParam(':brand', $brand);
            $stmt->bindParam(':description', $description);
            $stmt->bindParam(':price', $price);
            $stmt->bindParam(':image', $filename);
            $stmt->bindParam(':category_id', $category_id);
            $stmt->execute();
            echo "<p class='green-text'>Product succesvol toegevoegd!</p>";
        } else {
            echo "<p class='rede-text'>Upload van afbeelding mislukt.</p>";
        }
    } else {
        echo "<p class='rede-text'>Afbeelding is vereist.</p>";
    }
}

//Haal categorieën op
$catQuery = $pdo->prepare("SELECT * FROM category");
$catQuery->execute();
$categories = $catQuery->fetchAll(PDO::FETCH_ASSOC);

// 📦 Haal alle producten op
$query = $pdo->prepare("SELECT * FROM product");
$query->execute();
$producten = $query->fetchAll(PDO::FETCH_ASSOC);
?>
<link rel="stylesheet" href="style.css">
<a href="admin.php" class="back-sign-button">← Back to Admin</a><br>
<br>

<h2 class="admin-title">Nieuw product toevoegen</h2>
<div class="admin-product-form-container">
    <form method="post" enctype="multipart/form-data">
        <label for="name">Productnaam:</label>
        <input type="text" name="name" id="name" required>

        <label for="brand">Merk:</label>
        <input type="text" name="brand" id="brand" required>

        <label for="description">Beschrijving:</label>
        <textarea name="description" id="description" required></textarea>

        <label for="price">Prijs:</label>
        <input type="number" step="0.01" name="price" id="price" required>

        <label for="category_id">Categorie:</label>
        <select name="category_id" id="category_id" required>
            <option value="">Kies een categorie</option>
            <?php foreach ($categories as $category): ?>
                <option value="<?= $category['id'] ?>"><?= htmlspecialchars($category['name']) ?></option>
            <?php endforeach; ?>
        </select>

        <label for="image">Afbeelding:</label>
        <input type="file" name="image" id="image" required>

        <input type="submit" name="submit" value="Product toevoegen">
    </form>
</div>

<h2 class="admin-product-form-container-title">Alle producten</h2>

<div class="admin-product-products-container">
    <?php foreach ($producten as $product): ?>
        <div class="admin-product-card">
            <img src="img/products/<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>">

            <strong>Naam:</strong>
            <p><?= htmlspecialchars($product['name']) ?></p>

            <strong>Merk:</strong>
            <p><?= htmlspecialchars($product['brand']) ?></p>

            <strong>Beschrijving:</strong>
            <p><?= htmlspecialchars($product['description']) ?></p>

            <strong>Prijs:</strong>
            <p>€<?= number_format($product['price'], 2) ?></p>

            <!-- Afbeelding bijwerken -->
            <form method="post" enctype="multipart/form-data">
                <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                <input type="file" name="new_image" id="new_image_<?= $product['id'] ?>" required>
                <input type="submit" name="update_image" value="Afbeelding bijwerken" class="admin-product-update-btn">
            </form>

            <!-- Verwijderen -->
            <form method="get" onsubmit="return confirm('Weet je zeker dat je dit product wilt verwijderen?')">
                <input type="hidden" name="delete_id" value="<?= $product['id'] ?>">
                <input type="submit" value="Product verwijderen" class="admin-product-delete-btn">
            </form>
        </div>
    <?php endforeach; ?>
</div>
