<?php
// ============================================================
//  NEXUS HUB — Connexion PDO
//  Développeur : BDD & PDO
// ============================================================

define('DB_HOST', 'localhost');
define('DB_NAME', 'nexus_hub');
define('DB_USER', 'root');         // ← à adapter
define('DB_PASS', '');             // ← à adapter
define('DB_CHARSET', 'utf8mb4');

function getPDO(): PDO
{
    static $pdo = null;

    if ($pdo === null) {
        $dsn = sprintf(
            'mysql:host=%s;dbname=%s;charset=%s',
            DB_HOST, DB_NAME, DB_CHARSET
        );

        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];

        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            // En production : logger l'erreur et afficher un message générique
            die('<p style="color:red;font-family:sans-serif;">
                ❌ Erreur de connexion à la base de données.<br>
                <small>' . htmlspecialchars($e->getMessage()) . '</small>
            </p>');
        }
    }

    return $pdo;
}
