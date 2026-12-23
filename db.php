<?php
$host = 'localhost';
$db   = 'wave_demo';
$user = 'root';       // utilisateur par défaut XAMPP
$pass = '';           // mot de passe vide par défaut

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
    exit;
}

// Autorise le JS à appeler ce PHP depuis une autre origine si besoin
header('Content-Type: application/json; charset=utf-8');