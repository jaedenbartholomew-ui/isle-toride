<?php
/**
 * init_db.php - runs from the command line when the Render container starts.
 * Creates the tables if missing, seeds the rides, and creates the admin account.
 * Safe to run many times (it never overwrites existing data).
 */
if (PHP_SAPI !== 'cli') { exit('CLI only.'); }
require_once __DIR__ . '/../includes/db.php';

$sql = file_get_contents(__DIR__ . '/../sql/schema.pgsql.sql');
[$tables, $seed] = explode('-- SEED', $sql, 2);
$pdo = db();
$pdo->exec($tables);

if ((int)$pdo->query('SELECT COUNT(*) FROM rides')->fetchColumn() === 0) {
    $pdo->exec(substr($seed, strpos($seed, 'INSERT')));
    echo "Seeded rides.\n";
}
if ((int)$pdo->query('SELECT COUNT(*) FROM users')->fetchColumn() === 0) {
    // Set ADMIN_PASSWORD in Render's environment tab; the fallback is for demos only.
    $pass = getenv('ADMIN_PASSWORD') ?: 'Admin123!';
    $pdo->prepare("INSERT INTO users (full_name, email, password_hash, role) VALUES (?, ?, ?, 'admin')")
        ->execute(['Site Admin', getenv('ADMIN_EMAIL') ?: 'admin@isleride.test', password_hash($pass, PASSWORD_DEFAULT)]);
    echo "Created admin account.\n";
}
echo "Database ready.\n";
