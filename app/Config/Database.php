<?php

namespace App\Config;

use PDO;
use PDOException;

class Database
{
    private static ?PDO $pdo = null;

    private const HOST = 'localhost';
    private const DB_NAME = 'photosphere';
    private const USERNAME = 'root';
    private const PASSWORD = 'Admin@1234';
    private const CHARSET = 'utf8mb4';

    public static function getInstance(): PDO
    {
        if (self::$pdo === null) {
            try {
                $dsn = "mysql:host=" . self::HOST . ";dbname=" . self::DB_NAME . ";charset=" . self::CHARSET;
                
                self::$pdo = new PDO($dsn, self::USERNAME, self::PASSWORD, [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                ]);
            } catch (PDOException $e) {
                die("Connection failed: " . $e->getMessage());
            }
        }

        return self::$pdo;
    }

    public static function closeConnection(): void
    {
        self::$pdo = null;
    }
}
Database::getInstance();