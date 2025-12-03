<?php
/**
 * Database Configuration File - DEPRECATED
 * This file is kept for backward compatibility only.
 * Use config/config.php instead for all new code.
 */

// Load the new centralized configuration
require_once __DIR__ . '/config/config.php';

// Legacy definitions for backward compatibility
define('DB_SERVER', DB_HOST);
define('DB_USERNAME', DB_USER);
define('DB_PASSWORD', DB_PASS);
define('DB_DATABASE', DB_NAME);

// Legacy mail definitions (already defined in config.php)
// Mapped to new names for compatibility
if (!defined('MAIL_FROM')) {
    define('MAIL_FROM', MAIL_FROM_ADDRESS);
}

?>