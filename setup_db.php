<?php
/**
 * setup_db.php
 * Run this ONCE in your browser to create the PitchIntel database tables.
 * Delete or rename this file after setup is complete.
 *
 * Visit: https://yourdomain.com/pitchintel/setup_db.php
 */

require_once 'db_config.php';

try {
    $db = db_connect();

    $db->exec("
        CREATE TABLE IF NOT EXISTS saved_searches (
            id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            business_name VARCHAR(255)  NOT NULL,
            city_state    VARCHAR(255)  NOT NULL,
            category      VARCHAR(255)  NOT NULL,
            media_product VARCHAR(255)  NOT NULL,
            interaction   VARCHAR(255)  NOT NULL,
            rep_notes     TEXT,
            dossier_raw   LONGTEXT,
            brief_raw     LONGTEXT,
            full_output   LONGTEXT      COMMENT 'JSON of full pi_output array',
            created_at    DATETIME      DEFAULT CURRENT_TIMESTAMP,
            updated_at    DATETIME      DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            INDEX idx_business (business_name),
            INDEX idx_created  (created_at)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");

    echo '<h2 style="font-family:sans-serif;color:green;">✓ Database setup complete.</h2>';
    echo '<p style="font-family:sans-serif;">The <code>saved_searches</code> table was created successfully.</p>';
    echo '<p style="font-family:sans-serif;color:red;margin-top:1rem;"><strong>Action required:</strong> Delete or rename this file (setup_db.php) now.</p>';

} catch (Exception $e) {
    echo '<h2 style="font-family:sans-serif;color:red;">✗ Setup failed</h2>';
    echo '<p style="font-family:sans-serif;">' . htmlspecialchars($e->getMessage()) . '</p>';
    echo '<p style="font-family:sans-serif;">Check your database credentials in db_config.php and try again.</p>';
}
