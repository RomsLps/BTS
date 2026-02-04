<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Bienvenue, <?php echo htmlspecialchars($_SESSION['username']); ?> !</h1>

        <div class="success">
            Vous etes connecte avec succes.
        </div>

        <p>Votre ID utilisateur : <?php echo htmlspecialchars($_SESSION['user_id']); ?></p>

        <a href="logout.php" class="logout-btn">Se deconnecter</a>
    </div>
</body>
</html>
