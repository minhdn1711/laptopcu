<?php
/**
 * WordPress Config – Docker Environment
 * Đọc credentials từ environment variables do docker-compose inject
 */

// DB từ environment (Docker inject tự động)
define( 'DB_NAME',     getenv('WORDPRESS_DB_NAME')     ?: 'weblaptop_db' );
define( 'DB_USER',     getenv('WORDPRESS_DB_USER')     ?: 'wl_user' );
define( 'DB_PASSWORD', getenv('WORDPRESS_DB_PASSWORD') ?: 'wl_pass_2024' );
define( 'DB_HOST',     getenv('WORDPRESS_DB_HOST')     ?: 'db:3306' );
define( 'DB_CHARSET',  'utf8mb4' );
define( 'DB_COLLATE',  '' );

/* Security Keys */
define('AUTH_KEY',         'wl-docker-auth-key-CHANGE-IN-PROD-a1b2c3d4e5' );
define('SECURE_AUTH_KEY',  'wl-docker-secure-CHANGE-IN-PROD-f6g7h8i9j0' );
define('LOGGED_IN_KEY',    'wl-docker-logged-CHANGE-IN-PROD-k1l2m3n4o5' );
define('NONCE_KEY',        'wl-docker-nonce-CHANGE-IN-PROD-p6q7r8s9t0' );
define('AUTH_SALT',        'wl-docker-auth-salt-CHANGE-IN-PROD-u1v2w3x4' );
define('SECURE_AUTH_SALT', 'wl-docker-secure-salt-CHANGE-IN-PROD-y5z6a7' );
define('LOGGED_IN_SALT',   'wl-docker-logged-salt-CHANGE-IN-PROD-b8c9d0' );
define('NONCE_SALT',       'wl-docker-nonce-salt-CHANGE-IN-PROD-e1f2g3' );

$table_prefix = getenv('WORDPRESS_TABLE_PREFIX') ?: 'wl_';

/* Debug – tắt trên production */
$debug = (bool) getenv('WORDPRESS_DEBUG');
define( 'WP_DEBUG',         $debug );
define( 'WP_DEBUG_LOG',     $debug );
define( 'WP_DEBUG_DISPLAY', false );
define( 'SCRIPT_DEBUG',     false );

/* Performance */
define( 'WP_MEMORY_LIMIT',     '256M' );
define( 'WP_MAX_MEMORY_LIMIT', '512M' );
define( 'WP_POST_REVISIONS',   3 );
define( 'AUTOSAVE_INTERVAL',   120 );

/* Docker: force HTTP scheme nếu cần */
if ( isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https' ) {
    $_SERVER['HTTPS'] = 'on';
}

/* Filesystem – dùng direct (container có quyền write) */
define( 'FS_METHOD', 'direct' );
define( 'DISALLOW_FILE_EDIT', false );

if ( ! defined( 'ABSPATH' ) ) {
    define( 'ABSPATH', __DIR__ . '/' );
}
require_once ABSPATH . 'wp-settings.php';
