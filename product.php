<?php
$id = $_GET['id'];
try {
$db = new PDO("mysql:host=localhost;dbname=beauty_shop", "root", "");
$query = $db->prepare("SELECT * FROM product WHERE category_id = " . $id);
$products = $query->fetchAll(PDO::FETCH_ASSOC);
$query->execute();
$results = $query->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Producten</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<nav>
    <?php include 'header.php'; ?>
    <?php include 'nav.php'; ?>

</nav>

<div class="back-button-container">
    <a href="category.php" class="back-button">Back to Categories</a>
</div>
<!--haalt data op uit de data base en laat de producten zien van de gekozen catogory-->
<div class="products-card-container">
<?php
//hier laat zien de img enzoovoort
        foreach ($results as &$item) {
            echo '<div class="products-card">';
            echo '<a href="detail.php?id=' . $item['id'] . '">';
            echo '<img src="img/products/' . $item['image'] . '" alt="Box ' . $item['name'] . '">';
            echo '</a>';
            echo '<div class="product-text">' . $item['name'] . '</div>';
            echo $item['brand'];
            echo '</div>';
        }
    } catch (PDOException $e) {
        die("error is " . $e->getMessage());
    }
    ?>
</div>
<footer>
    <?php include 'footer.php'; ?>
</footer>
</body>
</html>