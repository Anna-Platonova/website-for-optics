<?php
// config/db.php
$host = "MySQL-8.0";
$username = "root";
$password = "";
$database = "Kursovaia";

// PDO для новых функций
try {
    $pdo = new PDO("mysql:host=$host;dbname=$database;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Ошибка PDO: " . $e->getMessage());
}

// MySQLi для старых функций
$db = mysqli_connect($host, $username, $password, $database);
mysqli_set_charset($db, "utf8mb4");
?>