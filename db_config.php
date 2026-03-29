<?php
/**
 * db_config.php
 * PitchIntel database configuration
 *
 * SETUP INSTRUCTIONS:
 * 1. Log into Hostinger hPanel
 * 2. Go to Databases → MySQL Databases
 * 3. Create a database and user (or use an existing one)
 * 4. Fill in the four values below
 * 5. Visit setup_db.php ONCE in your browser to create the tables
 * 6. Delete or rename setup_db.php after setup is complete
 */

define('DB_HOST', 'localhost');
define('DB_NAME', 'u461579463_pitchintel');   // e.g. u123456789_pitchintel
define('DB_USER', 'u461579463_pitchintel_use');   // e.g. u123456789_piuser
define('DB_PASS', 'ZMg#Em6;');

/**
 * Returns a PDO connection or throws on failure
 */
function db_connect(): PDO {
    static $pdo = null;
    if ($pdo) return $pdo;
    try {
        $pdo = new PDO(
            'mysql:host='.DB_HOST.';dbname='.DB_NAME.';charset=utf8mb4',
            DB_USER,
            DB_PASS,
            [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]
        );
    } catch (PDOException $e) {
        throw new Exception('Database connection failed: ' . $e->getMessage());
    }
    return $pdo;
}
