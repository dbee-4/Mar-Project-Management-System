<?php

class Database
{
    private static ?PDO $connection = null;

    /**
     * Create and return the database connection.
     */
    public static function getConnection(): PDO
    {
        if (self::$connection === null) {

            $config = require CONFIG_PATH . '/database.php';

            $dsn = $config['driver'] . ':host='
                . $config['host']
                . ';port=' . $config['port']
                . ';dbname=' . $config['database']
                . ';charset=' . $config['charset'];

            self::$connection = new PDO(
                $dsn,
                $config['username'],
                $config['password'],
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                ]
            );
        }

        return self::$connection;
    }
}