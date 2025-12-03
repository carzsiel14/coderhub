<?php
/**
 * CoderHub Configuration File
 * 
 * Main configuration for the entire application
 * All settings should be managed from this file
 */



// ============================================================================
// APPLICATION SETTINGS
// ============================================================================
define('APP_NAME', 'CoderHub');
define('APP_VERSION', '2.0.0');
// For local debugging enable 'development' to get detailed logs (turn off in production)
// Default to 'production' to avoid verbose logging unless APP_ENV is explicitly set.
define('APP_ENVIRONMENT', getenv('APP_ENV') ?: 'production');
define('DEBUG_MODE', APP_ENVIRONMENT === 'development');

// ============================================================================
// BRANDING & DESIGN
// ============================================================================
define('PRIMARY_COLOR', '#FFD700');      // Golden Yellow
define('PRIMARY_HOVER', '#e6c300');      // Darker Gold
define('SECONDARY_COLOR', '#ffffff');    // White
define('TEXT_COLOR', '#212529');         // Dark Text
define('LIGHT_BG', '#f8f9fa');          // Light Gray
define('BORDER_COLOR', '#dee2e6');      // Border Gray

// ============================================================================
// DATABASE CONFIGURATION
// ============================================================================
define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
define('DB_PORT', getenv('DB_PORT') ?: 3306);
define('DB_NAME', getenv('DB_NAME') ?: 'coderhub');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') ?: '');
define('DB_CHARSET', 'utf8mb4');

// ============================================================================
// EMAIL CONFIGURATION
// ============================================================================
define('MAIL_HOST', getenv('MAIL_HOST') ?: 'smtp.gmail.com');
define('MAIL_PORT', getenv('MAIL_PORT') ?: 587);
define('MAIL_ENCRYPTION', getenv('MAIL_ENCRYPTION') ?: 'tls');
// Default "from" address; used as fallback for MAIL_USERNAME when not set
define('MAIL_FROM_ADDRESS', getenv('MAIL_FROM_ADDRESS') ?: 'coderhub.agent@gmail.com');
define('MAIL_FROM_NAME', getenv('MAIL_FROM_NAME') ?: APP_NAME);
// Use the SMTP username from environment or fall back to the 'from' address
define('MAIL_USERNAME', getenv('MAIL_USERNAME') ?: MAIL_FROM_ADDRESS);
// IMPORTANT: Do NOT store production passwords in source control. The app will
// read MAIL_PASSWORD from the environment. If not set, the value will be an
// empty string and SMTP authentication will fail (which is preferable to
// committing secrets).
define('MAIL_PASSWORD', getenv('MAIL_PASSWORD') ?: '');
define('ADMIN_EMAIL', getenv('ADMIN_EMAIL') ?: 'jcrlelis@gmail.com');

// ============================================================================
// ADMIN CREDENTIALS
// ============================================================================
define('ADMIN_USERNAME', 'admin');
define('PASSWORD_FILE', __DIR__ . '/../data/password.txt');

// ============================================================================
// FILE & UPLOAD SETTINGS
// ============================================================================
define('UPLOAD_DIR', __DIR__ . '/../uploads/');
define('UPLOAD_URL', '/coderhub/uploads/');
define('MAX_UPLOAD_SIZE', 5 * 1024 * 1024); // 5MB
define('ALLOWED_IMAGE_TYPES', ['image/jpeg', 'image/png', 'image/gif', 'image/webp']);

// ============================================================================
// SESSION SETTINGS
// ============================================================================
define('SESSION_NAME', 'coderhub_session');
define('SESSION_TIMEOUT', 3600); // 1 hour

// ============================================================================
// API ENDPOINTS
// ============================================================================
define('API_BASE_URL', '/coderhub/api.php');

// ============================================================================
// SOCIAL MEDIA & LINKS
// ============================================================================
define('GITHUB_URL', getenv('GITHUB_URL') ?: '#');
define('LINKEDIN_URL', getenv('LINKEDIN_URL') ?: '#');
define('TWITTER_URL', getenv('TWITTER_URL') ?: '#');
define('PORTFOLIO_URL', getenv('PORTFOLIO_URL') ?: '#');

// ============================================================================
// DEVELOPER INFORMATION
// ============================================================================
define('DEVELOPER_NAME', 'John Carl Ray R. Lelis');
define('DEVELOPER_TITLE', 'Creative Web Developer');
define('DEVELOPER_EMAIL', 'jcrlelis@gmail.com');
define('DEVELOPER_EDUCATION', 'BS in Information Technologies - St. Mary\'s College of Bansalan Inc. (2024)');

// ============================================================================
// FEATURE FLAGS
// ============================================================================
define('ENABLE_EMAIL_NOTIFICATIONS', true);
define('ENABLE_CONTACT_FORM', true);
define('ENABLE_COMMISSION_REQUESTS', true);
define('ENABLE_PORTFOLIO', true);

// ============================================================================
// SECURITY SETTINGS
// ============================================================================
define('PASSWORD_MIN_LENGTH', 8);
define('PASSWORD_REQUIRE_SPECIAL_CHARS', true);

// ============================================================================
// PAGINATION
// ============================================================================
define('ITEMS_PER_PAGE', 20);

// ============================================================================
// TIMEZONE
// ============================================================================
define('APP_TIMEZONE', 'Asia/Manila');
date_default_timezone_set(APP_TIMEZONE);

?>
