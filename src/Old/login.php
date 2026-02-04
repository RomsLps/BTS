<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Connexion</h1>

        <?php if (isset($_GET['error'])): ?>
            <div class="error">
                <?php
                $errors = [
                    'invalid' => 'Nom d\'utilisateur ou mot de passe incorrect.',
                    'empty' => 'Veuillez remplir tous les champs.'
                ];
                echo htmlspecialchars($errors[$_GET['error']] ?? 'Erreur inconnue.');
                ?>
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['success'])): ?>
            <div class="success">
                <?php
                $messages = [
                    'registered' => 'Compte cree avec succes ! Vous pouvez vous connecter.'
                ];
                echo htmlspecialchars($messages[$_GET['success']] ?? 'Operation reussie.');
                ?>
            </div>
        <?php endif; ?>

        <form action="login_process.php" method="POST">
            <div class="form-group">
                <label for="username">Nom d'utilisateur</label>
                <input type="text" id="username" name="username" required>
            </div>

            <div class="form-group">
                <label for="password">Mot de passe</label>
                <input type="password" id="password" name="password" required>
            </div>

            <button type="submit">Se connecter</button>
        </form>

        <p class="link">Pas encore de compte ? <a href="register.php">S'inscrire</a></p>
    </div>
</body>
</html>
