<?php
//
//try{
//    $pdo = new PDO("mysql:host=localhost;dbname=beauty_shop",
//        "root","");
//} catch (PDOException $e) {
//    die("Verbinding mislukt: " . $e->getMessage());
//}
//?>

<?php
$host = 'localhost';
$db = 'beauty_shop';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';
$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

try {
    $pdo = new PDO($dsn, $user, $pass);
} catch (\PDOException $e) {
    throw new \PDOException($e->getMessage(), (int)$e->getCode());
}

?>
