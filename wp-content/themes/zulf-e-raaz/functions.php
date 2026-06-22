<?php
/**
 * Zulf e Raaz Theme Functions
 *
 * @package Zulf_e_Raaz
 */

defined( 'ABSPATH' ) || exit;

define( 'ZER_VERSION', '2.1.9' );
define( 'ZER_DIR', get_template_directory() );
define( 'ZER_URI', get_template_directory_uri() );

require_once ZER_DIR . '/inc/theme-setup.php';
require_once ZER_DIR . '/inc/enqueue.php';
require_once ZER_DIR . '/inc/theme-options.php';
require_once ZER_DIR . '/inc/customizer.php';
require_once ZER_DIR . '/inc/ajax-handlers.php';
require_once ZER_DIR . '/inc/seo-schema.php';
require_once ZER_DIR . '/inc/marketing.php';
require_once ZER_DIR . '/inc/contact-form.php';

if ( class_exists( 'WooCommerce' ) ) {
	require_once ZER_DIR . '/inc/woocommerce.php';
	require_once ZER_DIR . '/inc/pakistani-payments.php';
}

require_once ZER_DIR . '/inc/demo-import.php';
