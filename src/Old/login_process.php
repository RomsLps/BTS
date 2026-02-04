<?php
session_start();

if (empty($_POST['username']) || empty($_POST['password'])) {
    header('Location: login.php?error=empty');
    exit;
}

$username = $_POST['username'];
$password = $_POST['password'];

try {
    // Connexion bdd
    require_once 'config.php';

    // Rechercher l'utilisateur par son nom
    $stmt = $pdo->prepare('SELECT id, username, password FROM users WHERE username = :username');
    $stmt->execute(['username' => $username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {
        // Connexion reussie - stocker les infos en sess
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];

        header('Location: dashboard.php');
        exit;
    } else {
        // Echec co
        header('Location: login.php?error=invalid');
        exit;
    }

} catch (PDOException $e) {
    // Erreur bdd
    header('Location: login.php?error=invalid');
    exit;
}
