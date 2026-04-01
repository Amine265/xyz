<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require 'connexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nom = $_POST['nom'] ?? '';
    $prenom = $_POST['prenom'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    if (!empty($nom) && !empty($prenom) && !empty($email) && !empty($password)) {
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $pdo->prepare("INSERT INTO users (nom, prenom, email, password) VALUES (?, ?, ?, ?)");
        $stmt->execute([$nom, $prenom, $email, $passwordHash]);

        header("Location: login.php?success=1");
        exit;
    } else {
        $errorMessage = "Champs manquants";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Montserrat:wght@400;500;600&display=swap" rel="stylesheet">
</head>
<body class="login-page">
    <div class="login-container">
        <div class="login-box">
            <div class="login-header">
                <h1>Inscription</h1>
            </div>

            <?php if (!empty($errorMessage)): ?>
                <div class="auth-alert error"><?php echo htmlspecialchars($errorMessage, ENT_QUOTES, 'UTF-8'); ?></div>
            <?php endif; ?>

            <form class="login-form" method="POST" action="">
                <input type="text" name="nom" placeholder="Nom" required autocomplete="family-name">
                <input type="text" name="prenom" placeholder="Prénom" required autocomplete="given-name">
                <input type="email" name="email" placeholder="Email" required autocomplete="email">
                <input type="password" name="password" placeholder="Mot de passe" required autocomplete="new-password">
                <button class="login-btn" type="submit">S'inscrire</button>
            </form>

            <div class="login-footer">
                <p>Déjà un compte ? <a class="register-link" href="login.php">Se connecter</a></p>
            </div>
        </div>
    </div>
</body>
</html>