<?php
declare(strict_types=1);

/**
 * Database Configuration
 * 
 * Singleton PDO connection for the application.
 */

class Database
{
    private static ?PDO $instance = null;

    // Database credentials - MODIFY THESE FOR YOUR ENVIRONMENT
    private const HOST = 'localhost';
    private const DB = 'link_in_bio';
    private const USER = 'root';
    private const PASS = '';  // Your MySQL password
    private const CHARSET = 'utf8mb4';

    /**
     * Private constructor to prevent direct instantiation
     */
    private function __construct() {}

    /**
     * Prevent cloning
     */
    private function __clone() {}

    /**
     * Get the singleton PDO instance
     */
    public static function getInstance(): PDO
    {
        if (self::$instance === null) {
            $dsn = sprintf(
                'mysql:host=%s;dbname=%s;charset=%s',
                self::HOST,
                self::DB,
                self::CHARSET
            );

            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];

            try {
                self::$instance = new PDO($dsn, self::USER, self::PASS, $options);
            } catch (PDOException $e) {
                // In production, log error and show generic message
                throw new Exception('Database connection failed: ' . $e->getMessage());
            }
        }

        return self::$instance;
    }
}
