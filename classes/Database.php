<?php
declare(strict_types=1);

class Database
{
    private static ?PDO $instance = null;

    private function __construct() {}

    public static function getInstance(): PDO
    {
        if (self::$instance === null) {
            $cfg = require __DIR__ . '/../config/database.php';

            $dsn = sprintf(
                'mysql:host=%s;port=%s;dbname=%s;charset=%s',
                $cfg['host'],
                $cfg['port'],
                $cfg['dbname'],
                $cfg['charset']
            );

            $initCommandAttr = defined('Pdo\\Mysql::ATTR_INIT_COMMAND')
                ? \Pdo\Mysql::ATTR_INIT_COMMAND
                : PDO::MYSQL_ATTR_INIT_COMMAND;

            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
                $initCommandAttr             => "SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci",
            ];

            try {
                self::$instance = new PDO($dsn, $cfg['username'], $cfg['password'], $options);
            } catch (PDOException $e) {
                self::handleConnectionError($e);
            }
        }

        return self::$instance;
    }

    private static function handleConnectionError(PDOException $e): void
    {
        $app = require __DIR__ . '/../config/app.php';
        $isProduction = ($app['env'] ?? 'development') === 'production';

        if (!$isProduction) {
            // Show details only in development
            throw $e;
        }

        // Log the real error; show a safe message to visitors
        error_log('Database connection failed: ' . $e->getMessage());
        http_response_code(503);
        echo '<!DOCTYPE html><html><head><title>Service Unavailable</title></head>'
           . '<body><h1>Service Temporarily Unavailable</h1>'
           . '<p>Please try again later.</p></body></html>';
        exit;
    }

    // Prevent cloning and unserialization
    private function __clone() {}
    public function __wakeup(): void
    {
        throw new \RuntimeException('Cannot unserialize Database singleton.');
    }
}
