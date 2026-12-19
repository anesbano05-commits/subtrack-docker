<?php
$host = getenv('DB_HOST') ?: 'db';$db   = getenv('DB_NAME') ?: 'subtrack_db';
$user = getenv('DB_USER') ?: 'root';$pass = getenv('DB_PASS') ?: 'root123';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Koneksi database gagal: " . $e->getMessage());
}
?>
