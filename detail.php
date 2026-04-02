<?php
session_start();
require_once ("dbconnect.php");
global $pdo;


$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if (isset($_POST['like-button'])) {

    $reviewId = filter_input(INPUT_POST, 'review-id', FILTER_SANITIZE_NUMBER_INT);

   $query = $pdo->prepare('UPDATE review SET likes = likes + 1 WHERE id = :reviewId');
    $query->bindParam(":reviewId", $reviewId );
    $query->execute();
    header('location: detail.php?id='.$id);


}

$query = $pdo->prepare("SELECT * FROM product WHERE id = :id");
$query->bindParam(":id", $id, PDO::PARAM_INT);
$query->execute();
$result = $query->fetchAll(PDO::FETCH_ASSOC);
?>
<?php include 'header.php'; ?>
<?php include 'nav.php'; ?>
<!-- vanaf hier begint de pagina>
<?php foreach ($result as &$item){?>
<div class="back-button-container">
    <a href="product.php?id=<?php echo $item["category_id"]?>" class="back-button">Back to products</a>
</div>

<!-OPhalen uit data base en laat dat zien op de pagin van product-->
<?php
    if (isset($_SESSION['email'])) {
        echo  $_SESSION['email'];

    }

    echo '<div class="detail-review-container">';

    echo '<div class="detail-page">';

    echo '<div class="product-card">';
    echo ' <img src="img/products/' . $item['image'] . '" alt="Box ' . $item['name'] . '"><br>';
    echo "Naam: " . $item['name']. "<br>";
    echo "Merk: " . $item['brand']. "<br>";
    echo "Beschrijving: " . $item['description']. "<br>";
    echo "Prijs: " . $item['price']. "<br>";
    echo '</div>';
    echo '</div>';

}

?>
<!--html voor formulier -->
<?php
if (isset($_SESSION['email'])){
    ?>
    <div class="review-section">
        <h2 class="detail-h2">Review</h2>
        <form method="post" action="">
            <label for="naam">Naam:</label>
            <input type="text" id="naam" name="naam" required><br>

            <label for="content" >Content:</label><br>
            <textarea id="content" name="content" required></textarea><br>
<!--sterretjes voor de review-->
            <label for="star">Score:</label><br>
            <div class="star-rating">
                <input type="radio" id="star5" name="rating" value="5"><label for="star5">&#9733;</label>
                <input type="radio" id="star4" name="rating" value="4"><label for="star4">&#9733;</label>
                <input type="radio" id="star3" name="rating" value="3"><label for="star3">&#9733;</label>
                <input type="radio" id="star2" name="rating" value="2"><label for="star2">&#9733;</label>
                <input type="radio" id="star1" name="rating" value="1"><label for="star1">&#9733;</label>
            </div>
            <br><br>

            <input type="submit"  class="btn-verzonden" name="verzonden" value="Verzenden">
        </form>
        <?php
        }
        ?>
<!--reviews sturen naar data base en slaat op -->
        <?php
        $error = [];

        if (isset($_POST['verzonden'])) {

            echo "Het formulier is verzonden! <br>";
            $name = filter_input(INPUT_POST, 'naam', FILTER_SANITIZE_SPECIAL_CHARS);
            $content = filter_input(INPUT_POST, 'content', FILTER_SANITIZE_SPECIAL_CHARS);
            $rating = filter_input(INPUT_POST, 'rating', FILTER_SANITIZE_SPECIAL_CHARS);

            $sth = $pdo->prepare('INSERT INTO review (naam, content, rating, product_id ) VALUES (:name, :review, :rating, :product_id)');
            $sth->bindParam(':name', $name);
            $sth->bindParam(':review', $content);
            $sth->bindParam(':rating', $rating);
            $sth->bindParam(':product_id', $id);
            $result = $sth->execute();
            header('location: detail.php?id='.$id);
        }
//hier haalt de data uit de databse op
        $query = $pdo->prepare("SELECT * FROM review WHERE product_id = " . $id);
        $query->execute();
        $result = $query->fetchAll(PDO::FETCH_ASSOC);
// laat het zien voor de gebruiker
      foreach ($result as &$content){
          echo '<div class="review-box">';
        echo "Naam: " . $content['naam'] . "<br>";
        echo "Content: " . $content['content'] . "<br>";
        echo "Rating: " . $content['rating'] . "<br>";

// for loop voor sterrentjes
          echo "<p><strong>Rating:</strong> ";
          for ($i = 1; $i <= 5; $i++) {
              if ($i <= $content['rating']) {
                  echo "&#9733;";
              } else {
                  echo "&#9734;";
              }
          }
          echo "</p>";
          ?>
              <p>likes: <?= $content['likes']?></p>
          <form method="post" action="">
          <input type="hidden" name="review-id" value="<?= $content ['id'];?>"/>
          <button type="submit"  class=btn-verzonden name="like-button">Like</button>
          </form>



          <?php
          echo '</div>';

      }

        ?>
    </div>
</div>


    <?php include 'footer.php'; ?>



