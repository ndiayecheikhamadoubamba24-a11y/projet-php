<?php
require_once __DIR__ . '/../config.php';

/** Connexion unique (PDO) à la base MariaDB. */
function db(): PDO
{
    static $pdo = null;
    if ($pdo === null) {
        try {
            $pdo = new PDO(
                'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
                DB_USER,
                DB_PASS,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                ]
            );
        } catch (PDOException $e) {
            http_response_code(500);
            exit('<h1>Erreur de connexion à MariaDB</h1>'
                . '<p>Vérifiez que MariaDB est démarré (<code>sudo systemctl start mariadb</code>), '
                . 'que la base a été importée (<code>sudo mariadb &lt; sql/database.sql</code>) '
                . 'et les identifiants dans <code>config.php</code>.</p>'
                . '<p><small>' . htmlspecialchars($e->getMessage()) . '</small></p>');
        }
    }
    return $pdo;
}
