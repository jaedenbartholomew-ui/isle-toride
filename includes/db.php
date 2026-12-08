<?php
/**
 * db.php - one shared PDO connection.
 * PDO + prepared statements = protection against SQL injection.
 *
 * Which database is used (first match wins):
 *   1. DATABASE_URL env var (postgres://...)  -> PostgreSQL  (Render.com)
 *   2. TAXI_SQLITE_FILE env var               -> SQLite      (quick local testing only)
 *   3. otherwise                              -> MySQL       (XAMPP / config.php values)
 */
require_once __DIR__ . '/config.php';

function db(): PDO
{
    static $pdo = null;           // reuse the same connection for the whole request
    if ($pdo !== null) {
        return $pdo;
    }
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,   // throw errors instead of hiding them
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,                     // real prepared statements
    ];
    try {
        $url = getenv('DATABASE_URL');
        if ($url) {
            // Render gives one URL: postgres://user:password@host:port/dbname
            $p = parse_url($url);
            $dsn = sprintf('pgsql:host=%s;port=%d;dbname=%s', $p['host'], $p['port'] ?? 5432, ltrim($p['path'], '/'));
            $pdo = new PDO($dsn, urldecode($p['user']), urldecode($p['pass'] ?? ''), $options);
        } elseif (getenv('TAXI_SQLITE_FILE')) {
            $pdo = new PDO('sqlite:' . getenv('TAXI_SQLITE_FILE'), null, null, $options);
            $pdo->exec('PRAGMA foreign_keys = ON');
        } else {
            $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        }
    } catch (PDOException $e) {
        http_response_code(500);
        error_log('DB connection failed: ' . $e->getMessage());   // detail goes to the log, not the visitor
        exit('Sorry, the service is temporarily unavailable.');
    }
    return $pdo;
}
