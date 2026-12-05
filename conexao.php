<?php
$host = 'localhost';
$db   = 'spi_site';
$user = 'root';
$pass = ''; 
header('Content-Type: application/json; charset=utf-8');

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo json_encode(['erro' => 'Falha na conexao: ' . $e->getMessage()]);
    exit;
}
?>