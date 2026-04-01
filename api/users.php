<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

require_once '../connexion.php';

try {
    $stmt = $pdo->query("SELECT id, prenom, nom, email FROM users");
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode(["success" => true, "users" => $users]);
} catch (Exception $e) {
    echo json_encode(["success" => false, "message" => $e->getMessage()]);
}
?>