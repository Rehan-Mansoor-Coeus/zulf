<?php
/**
 * WordPress configuration — Zulf e Raaz standalone site.
 *
 * Edit DB_* and WP_HOME / WP_SITEURL when deploying to live hosting.
 *
 * @package Zulf_e_Raaz
 */

define( 'DB_NAME', 'zulf_e_raaz' );
define( 'DB_USER', 'root' );
define( 'DB_PASSWORD', 'root' );
define( 'DB_HOST', 'localhost' );

/** Local dev URL — change to https://yourdomain.com on live server */
define( 'WP_HOME', 'http://192.168.10.13:8080' );
define( 'WP_SITEURL', 'http://192.168.10.13:8080' );

define( 'DB_CHARSET', 'utf8mb4' );
define( 'DB_COLLATE', '' );

define( 'AUTH_KEY',         'zulf-er-aaz-auth-key-change-on-live-2026' );
define( 'SECURE_AUTH_KEY',  'zulf-er-aaz-secure-auth-key-change-on-live' );
define( 'LOGGED_IN_KEY',    'zulf-er-aaz-logged-in-key-change-on-live' );
define( 'NONCE_KEY',        'zulf-er-aaz-nonce-key-change-on-live-2026' );
define( 'AUTH_SALT',        'zulf-er-aaz-auth-salt-change-on-live-2026' );
define( 'SECURE_AUTH_SALT', 'zulf-er-aaz-secure-salt-change-on-live' );
define( 'LOGGED_IN_SALT',   'zulf-er-aaz-logged-salt-change-on-live' );
define( 'NONCE_SALT',       'zulf-er-aaz-nonce-salt-change-on-live' );

$table_prefix = 'wp_';

define( 'WP_DEBUG', false );
define( 'DISABLE_WP_CRON', true );

if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

require_once ABSPATH . 'wp-settings.php';
