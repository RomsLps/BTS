<?php
$host = 'mysql';
$dbname = 'Datas';
$username = 'mon_user';
$password = 'mon_password';

echo "<pre style='background:#0d0d0d;color:#00f2ea;padding:2rem;font-family:monospace;'>";
echo "=== DATABASE CONNECTION TEST ===\n\n";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "[OK] Connexion MySQL reussie\n";
    echo "[OK] Base de donnees: $dbname\n\n";

    echo "=== TABLES ===\n";
    $tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
    foreach ($tables as $table) {
        echo "- $table\n";
    }

} catch(PDOException $e) {
    echo "[ERREUR] " . $e->getMessage();
}

echo "\n\n<a href='/' style='color:#00f2ea;'>>> RETOUR</a>";
echo "</pre>";
