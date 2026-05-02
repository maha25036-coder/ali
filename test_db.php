<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
define('DB_HOST', 'do-lap.online');
define('DB_NAME', 'portfolio_platform');
define('DB_USER', 'alimahmoud');
define('DB_PASS', '153171200');


function db(): PDO
{
    static $pdo = null;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $dsn = sprintf('mysql:host=%s;dbname=%s;charset=utf8mb4', DB_HOST, DB_NAME);

    try {
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ];

        if (defined('PDO::MYSQL_ATTR_INIT_COMMAND')) {
            $options[PDO::MYSQL_ATTR_INIT_COMMAND] = 'SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci';
        }

        $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);

        return $pdo;
    } catch (PDOException $exception) {
        throw new RuntimeException('Database connection failed: ' . $exception->getMessage());
    }
}

try {
    $pdo = db();
    echo "Database connection successful!\n";

    // Check tables
    $tables = ['admins', 'settings', 'projects', 'pricing_packages', 'result_items', 'leads', 'site_visits', 'project_budgets'];
    foreach ($tables as $table) {
        $stmt = $pdo->query("SHOW TABLES LIKE '$table'");
        if ($stmt->rowCount() > 0) {
            echo "$table table exists.\n";
        } else {
            echo "$table table does not exist.\n";
        }
    }

    // Check settings
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM settings");
    $count = $stmt->fetch()['count'];
    echo "Number of settings: $count\n";

} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>