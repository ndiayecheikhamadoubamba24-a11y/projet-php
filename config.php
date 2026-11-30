<?php
// ============================================================
//  Configuration de la base de données
//  - 'sqlite' : aucun serveur requis, fichier créé automatiquement (data/boutique.db)
//  - 'mysql'  : utiliser MySQL/MariaDB (voir README.md)
// ============================================================
define('DB_DRIVER', getenv('DB_DRIVER') ?: 'sqlite');

define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
define('DB_NAME', getenv('DB_NAME') ?: 'techparts');
define('DB_USER', getenv('DB_USER') ?: 'techparts');
define('DB_PASS', getenv('DB_PASS') ?: 'techparts');

define('SQLITE_PATH', __DIR__ . '/data/boutique.db');

define('SITE_NAME', 'TechParts');
