<?php
$isLocal = (isset($_SERVER['SERVER_NAME']) && 
           ($_SERVER['SERVER_NAME'] === 'localhost' || 
            $_SERVER['SERVER_NAME'] === '127.0.0.1'));

if ($isLocal) {
    // Local XAMPP
    $host = '127.0.0.1';
    $dbname = 'bd site xyz';
    $username = 'root';
    $password = '';
} else {
    // InfinityFree en ligne
    $host = 'sql301.infinityfree.com';
    $dbname = 'if0_41556601_XXX';
    $username = 'if0_41556601';
    $password = 'Achraf171105';
}

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Connexion echouee : ' . $e->getMessage()]);
    exit;
}
?>