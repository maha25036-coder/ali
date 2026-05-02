<?php
declare(strict_types=1);

const APP_ENV = 'development';

if (session_status() === PHP_SESSION_NONE) {
    $https = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'domain' => '',
        'secure' => $https,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

date_default_timezone_set('Africa/Cairo');
ini_set('display_errors', APP_ENV === 'development' ? '1' : '0');
error_reporting(E_ALL);

if (!headers_sent()) {
    header('Content-Type: text/html; charset=UTF-8');
    header('X-Frame-Options: SAMEORIGIN');
    header('X-Content-Type-Options: nosniff');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('X-XSS-Protection: 1; mode=block');
    header('Permissions-Policy: geolocation=(), camera=(), microphone=(), payment=(), usb=()');
    header('Strict-Transport-Security: max-age=31536000; includeSubDomains');
    header("Content-Security-Policy: default-src 'self'; script-src 'self' 'unsafe-inline'; style-src 'self' 'unsafe-inline' https://fonts.googleapis.com; font-src 'self' https://fonts.gstatic.com; img-src 'self' data: https://images.unsplash.com https://*.unsplash.com; connect-src 'self'; frame-ancestors 'self'");
    header('Cross-Origin-Opener-Policy: same-origin');
    header('Cross-Origin-Resource-Policy: same-origin');
}

define('BASE_PATH', dirname(__DIR__));

$scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '/index.php');
$appPath = dirname($scriptName);

if (str_contains($scriptName, '/admin/')) {
    $appPath = dirname($appPath);
}

if ($appPath === '/' || $appPath === '\\' || $appPath === '.') {
    $appPath = '';
}

define('APP_PATH', rtrim($appPath, '/'));

// XAMPP Default Credentials
define('DB_HOST', 'localhost');
define('DB_NAME', 'portfolio_platform');
define('DB_USER', 'root');
define('DB_PASS', '');
