<?php
class Database
{
    private static ?PDO $connection = null;
    private static bool $connectionFailed = false;

    public static function getConnection(): ?PDO
    {
        if (self::$connection !== null) {
            return self::$connection;
        }

        if (self::$connectionFailed) {
            return null;
        }

        $host = defined('DB_HOST') ? DB_HOST : (getenv('DB_HOST') ?: '127.0.0.1');
        $port = defined('DB_PORT') ? DB_PORT : (getenv('DB_PORT') ?: '3306');
        $dbname = defined('DB_NAME') ? DB_NAME : (getenv('DB_NAME') ?: 'furniture');
        $user = defined('DB_USER') ? DB_USER : (getenv('DB_USER') ?: 'root');
        $pass = defined('DB_PASS') ? DB_PASS : (getenv('DB_PASS') !== false ? (string) getenv('DB_PASS') : '');

        $dsn = "mysql:host={$host};port={$port};dbname={$dbname};charset=utf8mb4";

        try {
            self::$connection = new PDO($dsn, $user, $pass, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
            return self::$connection;
        } catch (PDOException $e) {
            self::$connectionFailed = true;
            return null;
        }
    }

    public static function requireConnection(): PDO
    {
        $pdo = self::getConnection();
        if ($pdo === null) {
            throw new RuntimeException('Không thể kết nối cơ sở dữ liệu MySQL. Vui lòng kiểm tra config/database.php và import file database/furniture.sql.');
        }

        return $pdo;
    }
}
