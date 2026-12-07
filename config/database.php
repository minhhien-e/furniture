<?php

class Database
{
    private static ?PDO $connection = null;
    private static bool $failed = false;

    public static function getConnection(): ?PDO
    {
        if (self::$connection !== null || self::$failed) {
            return self::$connection;
        }

        $dsn = sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4', DB_HOST, DB_PORT, DB_NAME);

        try {
            self::$connection = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
            return self::$connection;
        } catch (PDOException) {
            self::$failed = true;
            return null;
        }
    }

    public static function requireConnection(): PDO
    {
        return self::getConnection()
            ?? throw new RuntimeException('Không thể kết nối MySQL. Vui lòng kiểm tra config/config.php và import database/furniture.sql.');
    }
}
