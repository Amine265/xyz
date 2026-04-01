<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

require '../connexion.php';

$data = json_decode(file_get_contents("php://input"), true);

$nom = $data['nom'] ?? '';
$prenom = $data['prenom'] ?? '';
$email = $data['email'] ?? '';
$password = $data['password'] ?? '';

if (empty($nom) || empty($prenom) || empty($email) || empty($password)) {
    echo json_encode([
        'success' => false,
        'message' => 'Champs manquants'
    ]);
    exit;
}

$check = $pdo->prepare("SELECT id FROM users WHERE email = ?");
$check->execute([$email]);
if ($check->fetch()) {
    echo json_encode([
        'success' => false,
        'message' => 'Cet email existe deja'
    ]);
    exit;
}

$passwordHash = password_hash($password, PASSWORD_DEFAULT);
$stmt = $pdo->prepare("INSERT INTO users (nom, prenom, email, password) VALUES (?, ?, ?, ?)");
$stmt->execute([$nom, $prenom, $email, $passwordHash]);

echo json_encode([
    'success' => true,
    'message' => 'Inscription reussie'
]);
?>