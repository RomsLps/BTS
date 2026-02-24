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
                    'password_weak' => 'Le mot de passe doit contenir au moins 8 caracteres, une majuscule, une minuscule, un chiffre et un caractere special.',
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
                <ul id="password-rules" style="list-style:none;padding:6px 0;margin:6px 0;font-size:0.85em;">
                    <li id="rule-length" style="color:#c0392b;">&#10007; 8 caracteres minimum</li>
                    <li id="rule-upper"  style="color:#c0392b;">&#10007; Une lettre majuscule</li>
                    <li id="rule-lower"  style="color:#c0392b;">&#10007; Une lettre minuscule</li>
                    <li id="rule-digit"  style="color:#c0392b;">&#10007; Un chiffre</li>
                    <li id="rule-special" style="color:#c0392b;">&#10007; Un caractere special (!@#$...)</li>
                </ul>
            </div>

            <div class="form-group">
                <label for="password_confirm">Confirmer le mot de passe</label>
                <input type="password" id="password_confirm" name="password_confirm" required>
            </div>

            <button type="submit">S'inscrire</button>
        </form>

        <p class="link">Deja un compte ? <a href="login.php">Se connecter</a></p>
    </div>
    <script>
        const input = document.getElementById('password');
        const rules = {
            'rule-length':  p => p.length >= 8,
            'rule-upper':   p => /[A-Z]/.test(p),
            'rule-lower':   p => /[a-z]/.test(p),
            'rule-digit':   p => /[0-9]/.test(p),
            'rule-special': p => /[^a-zA-Z0-9]/.test(p)
        };

        input.addEventListener('input', function () {
            const p = this.value;
            for (const [id, check] of Object.entries(rules)) {
                const el = document.getElementById(id);
                if (check(p)) {
                    el.style.color = '#27ae60';
                    el.textContent = '\u2713 ' + el.textContent.slice(2);
                } else {
                    el.style.color = '#c0392b';
                    el.textContent = '\u2717 ' + el.textContent.slice(2);
                }
            }
        });
    </script>
</body>
</html>
