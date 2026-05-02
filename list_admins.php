<?php
define('DB_HOST', '81.10.42.50');
define('DB_NAME', 'portfolio_platform');
define('DB_USER', 'alimahmoud');
define('DB_PASS', '153171200');

function db(): PDO
{
    $dsn = sprintf('mysql:host=%s;dbname=%s;charset=utf8mb4', DB_HOST, DB_NAME);
    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ];
    if (defined('PDO::MYSQL_ATTR_INIT_COMMAND')) {
        $options[PDO::MYSQL_ATTR_INIT_COMMAND] = 'SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci';
    }
    return new PDO($dsn, DB_USER, DB_PASS, $options);
}

try {
    $pdo = db();
    $stmt = $pdo->query('SELECT id, name, email FROM admins');
    $admins = $stmt->fetchAll();
    echo "Current admins:\n";
    foreach ($admins as $admin) {
        echo "ID: {$admin['id']}, Name: {$admin['name']}, Email: {$admin['email']}\n";
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>