<?php
/**
 * WordPress Configuration – WebLaptop
 * OpenServer local: root / (no password)
 */

define( 'DB_NAME',     'weblaptop_db' );
define( 'DB_USER',     'root' );
define( 'DB_PASSWORD', '' );
define( 'DB_HOST',     'localhost' );
define( 'DB_CHARSET',  'utf8mb4' );
define( 'DB_COLLATE',  '' );

/* Security Keys – https://api.wordpress.org/secret-key/1.1/salt/ */
define('AUTH_KEY',         'wl-auth-key-change-this-to-random-string-1' );
define('SECURE_AUTH_KEY',  'wl-secure-auth-key-change-this-2' );
define('LOGGED_IN_KEY',    'wl-logged-in-key-change-this-3' );
define('NONCE_KEY',        'wl-nonce-key-change-this-4' );
define('AUTH_SALT',        'wl-auth-salt-change-this-5' );
define('SECURE_AUTH_SALT', 'wl-secure-auth-salt-change-this-6' );
define('LOGGED_IN_SALT',   'wl-logged-in-salt-change-this-7' );
define('NONCE_SALT',       'wl-nonce-salt-change-this-8' );

$table_prefix = 'wl_';

define( 'WP_DEBUG',         false );
define( 'WP_DEBUG_LOG',     false );
define( 'WP_DEBUG_DISPLAY', false );
define( 'SCRIPT_DEBUG',     false );

/* Performance */
define( 'WP_MEMORY_LIMIT', '256M' );
define( 'WP_MAX_MEMORY_LIMIT', '512M' );
define( 'WP_POST_REVISIONS', 3 );
define( 'AUTOSAVE_INTERVAL', 120 );

/* Disable file edit in admin (bảo mật) */
define( 'DISALLOW_FILE_EDIT', false ); // Đặt true sau khi cài xong

if ( ! defined( 'ABSPATH' ) ) {
    define( 'ABSPATH', __DIR__ . '/' );
}
require_once ABSPATH . 'wp-settings.php';
