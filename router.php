<?php
/**
 * Router for PHP built-in server (WordPress pretty permalinks + homepage cache).
 */
$root  = __DIR__;
$uri   = urldecode( parse_url( $_SERVER['REQUEST_URI'], PHP_URL_PATH ) );
$query = ( isset( $_SERVER['QUERY_STRING'] ) && $_SERVER['QUERY_STRING'] !== '' )
	? '?' . $_SERVER['QUERY_STRING']
	: '';

// wp-admin PHP files are sometimes linked without the /wp-admin/ prefix — redirect them.
$admin_scripts = array(
	'post-new.php',
	'post.php',
	'edit.php',
	'edit-tags.php',
	'upload.php',
	'media-new.php',
	'admin.php',
	'options-general.php',
	'plugins.php',
	'themes.php',
	'users.php',
	'profile.php',
	'import.php',
	'export.php',
	'tools.php',
	'update-core.php',
	'customize.php',
	'nav-menus.php',
);
$basename = ltrim( $uri, '/' );
if ( in_array( $basename, $admin_scripts, true ) && strpos( $uri, '/wp-admin/' ) !== 0 ) {
	header( 'Location: /wp-admin/' . $basename . $query, true, 302 );
	exit;
}

// Let the built-in server serve existing static files directly.
if ( $uri !== '/' && $uri !== '' && file_exists( $root . $uri ) ) {
	return false;
}

// Cached homepage for speed (regenerate by deleting .cache-home.html).
// Never cache POST/AJAX — WooCommerce wc-ajax hits /?wc-ajax=add_to_cart.
$is_home_uri = ( $uri === '/' || $uri === '' );
$is_get      = ( isset( $_SERVER['REQUEST_METHOD'] ) && $_SERVER['REQUEST_METHOD'] === 'GET' );
$has_query   = ( $query !== '' );
if ( $is_home_uri && $is_get && ! $has_query ) {
	$cache = $root . '/.cache-home.html';
	if ( is_readable( $cache ) ) {
		header( 'Content-Type: text/html; charset=UTF-8' );
		header( 'Cache-Control: no-cache' );
		echo file_get_contents( $cache );
		return true;
	}
	ob_start();
	require $root . '/index.php';
	$html = ob_get_clean();
	if ( $html ) {
		file_put_contents( $cache, $html );
	}
	echo $html;
	return true;
}

require $root . '/index.php';
