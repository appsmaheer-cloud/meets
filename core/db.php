<?php
declare(strict_types=1);

/**
 * Koneksi database PDO PostgreSQL (Singleton).
 * Selalu memakai prepared statements asli (ATTR_EMULATE_PREPARES = false).
 */
function db(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $host = env_get('DB_HOST', 'meeting_db');
    $port = env_get('DB_PORT', '5432');
    $name = env_get('DB_NAME', 'maheer_meeting');
    $user = env_get('DB_USER', 'meeting_app');
    $pass = env_get('DB_PASS', '');

    $dsn = sprintf('pgsql:host=%s;port=%s;dbname=%s', $host, $port, $name);
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];

    $pdo = new PDO($dsn, $user, $pass, $options);
    $pdo->exec("SET TIME ZONE 'Asia/Jakarta'");
    return $pdo;
}
