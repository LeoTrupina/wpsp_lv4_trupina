<?php
$host = 'mysql';
$db   = 'app_db';
$user = 'app_user';
$pass = 'app_pass';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
    echo "Spojeno na bazu!";
} catch (PDOException $e) {
    echo "Greška: " . $e->getMessage();
}