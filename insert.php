<?php
require 'login.php';

$sql = "INSERT INTO users (name, email, password)
VALUES ('Amine', 'amine@test.com', '1234')";

$pdo->exec($sql);

echo "Utilisateur ajouté avec succès";
?>