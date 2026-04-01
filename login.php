<?php
require 'connexion.php';

if (isset($_GET['success'])) {
    $successMessage = "Inscription réussie. Vous pouvez maintenant vous connecter.";
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {
        header("Location: index.php");
        exit;
    } else {
        $errorMessage = "Email ou mot de passe incorrect";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Montserrat:wght@400;500;600&display=swap" rel="stylesheet">
</head>
<body class="login-page">
    <div class="login-container">
        <div class="login-box">
            <div class="login-header">
                <h1>Connexion</h1>
            </div>

            <?php if (!empty($successMessage)): ?>
                <div class="auth-alert success"><?php echo htmlspecialchars($successMessage, ENT_QUOTES, 'UTF-8'); ?></div>
            <?php endif; ?>

            <?php if (!empty($errorMessage)): ?>
                <div class="auth-alert error"><?php echo htmlspecialchars($errorMessage, ENT_QUOTES, 'UTF-8'); ?></div>
            <?php endif; ?>

            <form class="login-form" method="POST" action="">
                <input type="email" name="email" placeholder="Email" required autocomplete="email">
                <input type="password" name="password" placeholder="Mot de passe" required autocomplete="current-password">
                <button class="login-btn" type="submit">Se connecter</button>
            </form>

            <div class="login-footer">
                <p>Pas encore de compte ? <a class="register-link" href="register.php">S'inscrire</a></p>
            </div>
        </div>
    </div>
</body>
</html>