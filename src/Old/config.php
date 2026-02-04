<?php
// Configuration de la base de donnees
try {
    $pdo = new PDO(
        'mysql:host=mysql;dbname=old_login;charset=utf8',
        'mon_user',
        'mon_password',
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
} catch (PDOException $e) {
    die('Erreur de connexion a la base de donnees.');
}