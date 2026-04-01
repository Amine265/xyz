<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

require_once '../connexion.php';

$data = json_decode(file_get_contents("php://input"), true);

if (!isset($data['prenom'], $data['nom'], $data['email'], $data['password'])) {
    echo json_encode(["success" => false, "message" => "Champs manquants"]);
    exit;
}

try {
    $hash = password_hash($data['password'], PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO users (prenom, nom, email, password) VALUES (?, ?, ?, ?)");
    $stmt->execute([$data['prenom'], $data['nom'], $data['email'], $hash]);
    echo json_encode(["success" => true, "message" => "Utilisateur ajouté"]);
} catch (Exception $e) {
    echo json_encode(["success" => false, "message" => $e->getMessage()]);
}
?>