<?php
session_start();
require_once("dbconnect.php");

if (isset($_POST['submit'])) {
    // Waarden veilig ophalen en filteren
    $name = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_SPECIAL_CHARS);
    $brand = filter_input(INPUT_POST, 'brand', FILTER_SANITIZE_SPECIAL_CHARS);
    $description = filter_input(INPUT_POST, 'description', FILTER_SANITIZE_SPECIAL_CHARS);
    $price = filter_input(INPUT_POST, 'price', FILTER_VALIDATE_FLOAT);

    // Afbeelding uploaden
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = 'img/products/';
        $filename = basename($_FILES['image']['name']);
        $targetFile = $uploadDir . $filename;

        // Verplaats geüploade file naar de doelmap
        if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
            // INSERT in database
            $stmt = $pdo->prepare("INSERT INTO product (name, brand, description, price, image) VALUES (:name, :brand, :description, :price, :image)");
            $stmt->bindParam(':name', $name);
            $stmt->bindParam(':brand', $brand);
            $stmt->bindParam(':description', $description);
            $stmt->bindParam(':price', $price);
            $stmt->bindParam(':image', $filename);

            if ($stmt->execute()) {
                echo "Product succesvol toegevoegd!";
                header('Location: admin-product.php'); // Terug naar overzicht
                exit;
            } else {
                echo "Fout bij opslaan in database.";
            }
        } else {
            echo "Fout bij uploaden afbeelding.";
        }
    } else {
        echo "Geen afbeelding geselecteerd of uploadfout.";
    }
}
?>
