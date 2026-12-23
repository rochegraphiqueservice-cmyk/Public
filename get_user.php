<?php
require 'db.php';

$phone = $_GET['phone'] ?? '';
if (!$phone) {
    http_response_code(400);
    echo json_encode(['error' => 'Téléphone manquant']);
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM users WHERE phone = ?");
$stmt->execute([$phone]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($user) {
    echo json_encode($user);
} else {
    echo json_encode(['error' => 'Utilisateur non trouvé']);
}