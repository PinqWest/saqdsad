<?php
// Инициализируем сессию с настройками
session_set_cookie_params([
    'lifetime' => 86400,
    'path' => '/',
    'domain' => $_SERVER['HTTP_HOST'],
    'secure' => isset($_SERVER['HTTPS']),
    'httponly' => true,
    'samesite' => 'Strict'
]);
session_start();

/**
 * Подключение к базе данных
 * @return PDO
 * @throws PDOException
 */
function pdo(): PDO
{
    static $pdo;

    if (!$pdo) {
        $configPath = __DIR__.'/config.php';
        if (!file_exists($configPath)) {
            throw new RuntimeException('Config file not found');
        }

        $config = include $configPath;
        
        $dsn = sprintf(
            'mysql:host=%s;dbname=%s;charset=utf8mb4',
            $config['db_host'],
            $config['db_name']
        );
        
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ];
        
        $pdo = new PDO($dsn, $config['db_user'], $config['db_pass'], $options);
    }

    return $pdo;
}