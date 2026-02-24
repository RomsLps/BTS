<?php
// Verifier que les champs sont remplis
if (empty($_POST['username']) || empty($_POST['password']) || empty($_POST['password_confirm'])) {
    header('Location: register.php?error=empty');
    exit;
}

$username = $_POST['username'];
$password = $_POST['password'];
$password_confirm = $_POST['password_confirm'];

// Verifier que les mots de passe correspondent
if ($password !== $password_confirm) {
    header('Location: register.php?error=password_mismatch');
    exit;
}

// Verifier la robustesse du mot de passe
if (strlen($password) < 8) {
    header('Location: register.php?error=password_weak');
    exit;
}
if (!preg_match('/[A-Z]/', $password)) {
    header('Location: register.php?error=password_weak');
    exit;
}
if (!preg_match('/[a-z]/', $password)) {
    header('Location: register.php?error=password_weak');
    exit;
}
if (!preg_match('/[0-9]/', $password)) {
    header('Location: register.php?error=password_weak');
    exit;
}
if (!preg_match('/[^a-zA-Z0-9]/', $password)) {
    header('Location: register.php?error=password_weak');
    exit;
}

try {
    // Connexion a la base de donnees
    require_once 'config.php';

    // Verifier si le nom d'utilisateur existe deja
    $stmt = $pdo->prepare('SELECT id FROM users WHERE username = :username');
    $stmt->execute(['username' => $username]);

    if ($stmt->fetch()) {
        header('Location: register.php?error=username_exists');
        exit;
    }

    // Hacher le mot de passe avec password_hash() (bcrypt par defaut)
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Inserer le nouvel utilisateur
    $stmt = $pdo->prepare('INSERT INTO users (username, password) VALUES (:username, :password)');
    $stmt->execute([
        'username' => $username,
        'password' => $hashed_password
    ]);

    // Rediriger vers la page de connexion avec un message de succes
    header('Location: login.php?success=registered');
    exit;

} catch (PDOException $e) {
    // dbg - affich l'erreur
    die("Erreur BDD: " . $e->getMessage());
    // header('Location: register.php?error=db_error');
    // exit;
}
