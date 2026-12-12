<?php
declare(strict_types=1);
session_start();

$configFile = dirname(__DIR__) . '/config.php';
if (!file_exists($configFile)) {
    http_response_code(500);
    exit('Please copy config.example.php to config.php and add your database details. See README.txt.');
}
$config = require $configFile;
date_default_timezone_set($config['site']['timezone'] ?? 'Europe/London');

try {
    $db = $config['db'];
    $dsn = "mysql:host={$db['host']};dbname={$db['name']};charset=" . ($db['charset'] ?? 'utf8mb4');
    $pdo = new PDO($dsn, $db['user'], $db['pass'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
} catch (Throwable $e) {
    http_response_code(500);
    exit('Database connection failed. Check the database settings in config.php.');
}

require_once __DIR__ . '/functions.php';
