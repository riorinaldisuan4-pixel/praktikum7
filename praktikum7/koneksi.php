<?php
$host = 'localhost';
$dbname = 'toko_laptop';
$username = 'root';
$password = ''; // Password default XAMPP biasanya kosong

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );
} catch (PDOException $e) {
    exit('Koneksi database gagal. Periksa XAMPP dan pengaturan database.');
}
?>
