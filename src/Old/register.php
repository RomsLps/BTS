<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Inscription</h1>

        <?php if (isset($_GET['error'])): ?>
            <div class="error">
                <?php
                $errors = [
                    'empty' => 'Veuillez remplir tous les champs.',
                    'password_mismatch' => 'Les mots de passe ne correspondent pas.',
                    'username_exists' => 'Ce nom d\'utilisateur existe deja.',
                    'db_error' => 'Erreur lors de l\'inscription. Veuillez reessayer.'
                ];
                echo htmlspecialchars($errors[$_GET['error']] ?? 'Erreur inconnue.');
                ?>
            </div>
        <?php endif; ?>

        <form action="register_process.php" method="POST">
            <div class="form-group">
                <label for="username">Nom d'utilisateur</label>
                <input type="text" id="username" name="username" required>
            </div>

            <div class="form-group">
                <label for="password">Mot de passe</label>
                <input type="password" id="password" name="password" required>
            </div>

            <div class="form-group">
                <label for="password_confirm">Confirmer le mot de passe</label>
                <input type="password" id="password_confirm" name="password_confirm" required>
            </div>

            <button type="submit">S'inscrire</button>
        </form>

        <p class="link">Deja un compte ? <a href="login.php">Se connecter</a></p>
    </div>
</body>
</html>
