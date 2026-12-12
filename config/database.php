<?php
/**
 * Fournit une instance PDO unique (singleton).
 * Adapter les constantes à votre installation (ou définir les variables
 * d'environnement DB_HOST, DB_NAME, DB_USER, DB_PASS).
 */
declare(strict_types=1);

final class Database
{
    private const HOST = '127.0.0.1';
    private const NAME = 'todolist';
    private const USER = 'root';
    private const PASS = '';

    private static ?PDO $instance = null;

    private function __construct()
    {
    }

    public static function getConnection(): PDO
    {
        if (self::$instance === null) {
            $dsn = sprintf(
                'mysql:host=%s;dbname=%s;charset=utf8mb4',
                getenv('DB_HOST') ?: self::HOST,
                getenv('DB_NAME') ?: self::NAME
            );
            $pass = getenv('DB_PASS');

            // Une PDOException est levée en cas d'échec (traitée dans index.php).
            self::$instance = new PDO(
                $dsn,
                getenv('DB_USER') ?: self::USER,
                $pass === false ? self::PASS : $pass,
                [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ]
            );
        }

        return self::$instance;
    }
}
