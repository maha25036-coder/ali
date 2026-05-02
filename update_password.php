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

$email = 'admin@example.com'; // The correct email
$plainPassword = '153171200'; // The password

$hashedPassword = password_hash($plainPassword, PASSWORD_DEFAULT);

try {
    $pdo = db();
    $stmt = $pdo->prepare('UPDATE admins SET password_hash = ? WHERE email = ?');
    $result = $stmt->execute([$hashedPassword, $email]);
    $affected = $stmt->rowCount();
    echo "Updated $affected rows for $email\n";
    echo "Hashed password: $hashedPassword\n";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>