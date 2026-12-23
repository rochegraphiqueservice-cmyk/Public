<?php
require 'db.php';

// On lit le corps de la requête (JSON envoyé par fetch)
$data = json_decode(file_get_contents('php://input'), true);

$phone  = $data['phone']  ?? null;
$step   = $data['step']   ?? null;   // 'phone' | 'step1' | 'step2'
$value  = $data['value']  ?? null;

if (!$phone || !$step || $value === null) {
    http_response_code(400);
    echo json_encode(['error' => 'Données manquantes']);
    exit;
}

// 1) Cherche l'utilisateur par téléphone
$stmt = $pdo->prepare("SELECT id FROM users WHERE phone = ?");
$stmt->execute([$phone]);
$user = $stmt->fetch();

// 2) S'il n'existe pas, on le crée
if (!$user) {
    $insert = $pdo->prepare("INSERT INTO users (phone) VALUES (?)");
    $insert->execute([$phone]);
    $userId = $pdo->lastInsertId();
} else {
    $userId = $user['id'];
}

// 3) On met à jour la bonne colonne selon l'étape
$column = match($step) {
    'step1' => 'step1_digit',
    'step2' => 'step2_digit',
    default => null
};

if ($column) {
    $upd = $pdo->prepare("UPDATE users SET $column = ? WHERE id = ?");
    $upd->execute([$value, $userId]);
}

echo json_encode(['success' => true, 'user_id' => $userId]);