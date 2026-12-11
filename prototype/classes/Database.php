<?php
/**
 * Database class.
 *
 * Opens one PDO connection to the MySQL database and shares it with the
 * rest of the application, so every page uses the same connection.
 */
class Database
{
    /** @var PDO|null The shared connection (created the first time it is needed) */
    private static ?PDO $connection = null;

    /**
     * Returns the database connection, creating it on the first call.
     *
     * @return PDO The connection to the database
     */
    public static function getConnection(): PDO
    {
        if (self::$connection === null) {
            $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';

            try {
                self::$connection = new PDO($dsn, DB_USER, DB_PASS, [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // throw an error if a query fails
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // rows as ['column' => value]
                ]);
            } catch (PDOException $exception) {
                exit('Could not connect to the database. Check that MySQL is running, that '
                    . 'database/cn5006_library.sql has been imported and the settings in '
                    . 'includes/config.php. Error: ' . e($exception->getMessage()));
            }
        }

        return self::$connection;
    }
}
