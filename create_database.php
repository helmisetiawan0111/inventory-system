<?php
// Simple script to create the MySQL database defined in .env
$dotenvPath = __DIR__ . '/.env';
$env = [];
if (file_exists($dotenvPath)) {
    $lines = file($dotenvPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '' || $line[0] === '#') continue;
        if (strpos($line, '=') === false) continue;
        list($k, $v) = explode('=', $line, 2);
        $env[trim($k)] = trim($v);
    }
}

$dbDriver = $env['DB_CONNECTION'] ?? 'mysql';
if ($dbDriver !== 'mysql') {
    echo "DB_CONNECTION in .env is not 'mysql' (found: $dbDriver). Update .env or create DB manually.\n";
    exit(1);
}

$host = $env['DB_HOST'] ?? '127.0.0.1';
$port = $env['DB_PORT'] ?? '3306';
$user = $env['DB_USERNAME'] ?? 'root';
$pass = $env['DB_PASSWORD'] ?? '';
$name = $env['DB_DATABASE'] ?? 'inventory_system';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;port=$port;charset=$charset";

try {
    $opts = [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION];
    $pdo = new PDO($dsn, $user, $pass, $opts);
    $sql = "CREATE DATABASE IF NOT EXISTS `$name` CHARACTER SET $charset COLLATE ${charset}_unicode_ci;";
    $pdo->exec($sql);
    echo "Database '$name' created or already exists.\n";
    exit(0);
} catch (PDOException $e) {
    echo "ERROR creating database: " . $e->getMessage() . "\n";
    exit(1);
}
