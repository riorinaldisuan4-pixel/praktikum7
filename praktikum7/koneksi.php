<?php

$host     = "localhost";
$database = "perpustakaan";
$username = "root";
$password = "";

$dsn = "mysql:host=$host;dbname=$database;charset=utf8mb4";

try {
    $pdo = new PDO($dsn, $username, $password, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false
    ]);
    echo "Berhasil terhubung ke database";
} catch (PDOException $e) {
    error_log($e->getMessage());
    exit("maaf, tidak dapat terhubung ke database.");
}
