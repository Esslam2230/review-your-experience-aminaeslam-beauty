<?php include 'header.php'; ?>
<?php include 'nav.php'; ?>

<div class="category-page">
    <h1 class="category-text">
        Choose which products you want to view!
    </h1>
    <div class="category-boxen">
        <!--catogory ophalen uit data base en laat zien in catogory pagina-->
        <?php
        try {
            $db = new PDO("mysql:host=localhost;dbname=beauty_shop", "root", "");
            $query = $db->prepare("SELECT * FROM category");
            $query->execute();
            $result = $query->fetchAll(PDO::FETCH_ASSOC);

            foreach ($result as &$item) {
                echo '<a href="product.php?id=' . $item['id'] . '">';
                echo '<div class="category-box">';
                echo '<img src="img/' . $item['image'] . '" alt="Box ' . $item['name'] . '">';
                echo '<div class="category-text-name">' . $item['name'] . '</div>';
                echo '</div>';
                echo '</a>';
            }

        } catch (PDOException $e) {
            die("Error: " . $e->getMessage());
        }
        ?>
    </div>
</div>
<footer>
    <?php include 'footer.php'; ?>
</footer>
</body>
</html>


