<?php
// config/database.php
$host = 'localhost';
$username = 'root';
$password = '';
$database = 'family_funds';

try {
    // create a PDO instance named $pdo so calling files can use $pdo
    $pdo = new PDO("mysql:host=$host;dbname=$database;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $conn = $pdo;

} catch (PDOException $e) {
    // stop execution and show error
    die(" فشل الاتصال: " . $e->getMessage());
}
?>
