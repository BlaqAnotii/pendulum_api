<?php
/**
 * PENDULUM360 - Database Connection
 * PDO MySQL Connection Handler
 */

require_once __DIR__ . '/Config.php';

class Database
{
    private ?PDO $connection = null;

    public function connect(): PDO
    {
        if ($this->connection === null) {
            try {
                $dsn = sprintf(
                    "mysql:host=%s;port=%d;dbname=%s;charset=%s",
                    Config::$DB_HOST,
                    Config::$DB_PORT,
                    Config::$DB_NAME,
                    Config::$DB_CHARSET
                );

                $options = [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                ];

                $this->connection = new PDO(
                    $dsn,
                    Config::$DB_USER,
                    Config::$DB_PASSWORD,
                    $options
                );
            } catch (PDOException $e) {
                if (Config::$APP_DEBUG) {
                    throw new Exception("Database connection failed: " . $e->getMessage());
                }
                throw new Exception("Database connection failed. Please try again later.");
            }
        }

        return $this->connection;
    }
}