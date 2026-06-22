<?php
/**
 * Theme Setup
 *
 * @package Zulf_e_Raaz
 */

defined( 'ABSPATH' ) || exit;

function zer_theme_setup() {
	load_theme_textdomain( 'zulf-e-raaz', ZER_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'custom-logo', array(
		'height'      => 80,
		'width'       => 240,
		'flex-height' => true,
		'flex-width'  => true,
	) );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'editor-styles' );

	add_image_size( 'zer-hero', 1920, 1080, true );
	add_image_size( 'zer-product', 600, 750, true );
	add_image_size( 'zer-product-thumb', 120, 150, true );
	add_image_size( 'zer-ingredient', 400, 400, true );
	add_image_size( 'zer-before-after', 800, 600, true );
	add_image_size( 'zer-instagram', 400, 400, true );

	register_nav_menus( array(
		'primary'   => __( 'Primary Menu', 'zulf-e-raaz' ),
		'footer'    => __( 'Footer Menu', 'zulf-e-raaz' ),
		'mobile'    => __( 'Mobile Menu', 'zulf-e-raaz' ),
	) );
}
add_action( 'after_setup_theme', 'zer_theme_setup' );

function zer_widgets_init() {
	register_sidebar( array(
		'name'          => __( 'Shop Sidebar', 'zulf-e-raaz' ),
		'id'            => 'shop-sidebar',
		'before_widget' => '<div id="%1$s" class="widget %2$s">',
		'after_widget'  => '</div>',
		'before_title'  => '<h3 class="widget-title">',
		'after_title'   => '</h3>',
	) );

	register_sidebar( array(
		'name'          => __( 'Footer Column 1', 'zulf-e-raaz' ),
		'id'            => 'footer-1',
		'before_widget' => '<div id="%1$s" class="footer-widget %2$s">',
		'after_widget'  => '</div>',
		'before_title'  => '<h4 class="footer-widget-title">',
		'after_title'   => '</h4>',
	) );

	register_sidebar( array(
		'name'          => __( 'Footer Column 2', 'zulf-e-raaz' ),
		'id'            => 'footer-2',
		'before_widget' => '<div id="%1$s" class="footer-widget %2$s">',
		'after_widget'  => '</div>',
		'before_title'  => '<h4 class="footer-widget-title">',
		'after_title'   => '</h4>',
	) );

	register_sidebar( array(
		'name'          => __( 'Footer Column 3', 'zulf-e-raaz' ),
		'id'            => 'footer-3',
		'before_widget' => '<div id="%1$s" class="footer-widget %2$s">',
		'after_widget'  => '</div>',
		'before_title'  => '<h4 class="footer-widget-title">',
		'after_title'   => '</h4>',
	) );
}
add_action( 'widgets_init', 'zer_widgets_init' );

function zer_body_classes( $classes ) {
	if ( is_front_page() ) {
		$classes[] = 'zer-front-page';
	}
	if ( is_page( 'contact' ) ) {
		$classes[] = 'zer-light-page';
	}
	if ( is_cart() || is_checkout() ) {
		$classes[] = 'zer-light-page';
		$classes[] = 'zer-checkout-flow';
	}
	if ( function_exists( 'is_woocommerce' ) && is_woocommerce() ) {
		$classes[] = 'zer-woocommerce';
	}
	return $classes;
}
add_filter( 'body_class', 'zer_body_classes' );

/**
 * Remove broken About Us page (one-time).
 */
function zer_remove_about_page() {
	if ( get_option( 'zer_about_removed' ) === ZER_VERSION ) {
		return;
	}
	$page = get_page_by_path( 'about-us' );
	if ( $page ) {
		wp_trash_post( $page->ID );
	}
	update_option( 'zer_about_removed', ZER_VERSION );
}
add_action( 'init', 'zer_remove_about_page', 5 );

function zer_excerpt_length( $length ) {
	return 25;
}
add_filter( 'excerpt_length', 'zer_excerpt_length' );

function zer_get_option( $key, $default = '' ) {
	$options = get_option( 'zer_theme_options', array() );
	return isset( $options[ $key ] ) && $options[ $key ] !== '' ? $options[ $key ] : $default;
}

function zer_brand_name_en() {
	return zer_get_option( 'brand_name_en', 'Zulf e Raaz' );
}

function zer_brand_name_ur() {
	return zer_get_option( 'brand_name_ur', 'ذلفِ راز' );
}

function zer_brand_tagline_en() {
	return zer_get_option( 'brand_tagline', 'Premium Ayurvedic Hair Care' );
}

function zer_brand_tagline_ur() {
	return zer_get_option( 'brand_tagline_ur', 'پریمیم Ayurvedic بالوں کی دیکھ بھال' );
}

function zer_whatsapp_url() {
	$number  = zer_get_option( 'whatsapp_number', '923286764928' );
	$message = zer_get_option( 'whatsapp_message', 'Hi! I need help with my order.' );
	return 'https://wa.me/' . preg_replace( '/[^0-9]/', '', $number ) . '?text=' . rawurlencode( $message );
}

function zer_get_social_links() {
	return array_filter( array(
		'whatsapp'  => array(
			'url'   => zer_whatsapp_url(),
			'label' => 'WhatsApp',
		),
		'instagram' => array(
			'url'   => zer_get_option( 'social_instagram' ),
			'label' => 'Instagram',
		),
		'tiktok'    => array(
			'url'   => zer_get_option( 'social_tiktok' ),
			'label' => 'TikTok',
		),
		'facebook'  => array(
			'url'   => zer_get_option( 'social_facebook' ),
			'label' => 'Facebook',
		),
		'youtube'   => array(
			'url'   => zer_get_option( 'social_youtube' ),
			'label' => 'YouTube',
		),
	) , function( $item ) {
		return ! empty( $item['url'] );
	} );
}

function zer_wishlist_page_url() {
	$page = get_page_by_path( 'wishlist' );
	return $page ? get_permalink( $page ) : home_url( '/wishlist/' );
}

function zer_wishlist_count() {
	if ( function_exists( 'zer_get_wishlist' ) ) {
		return count( zer_get_wishlist() );
	}
	return 0;
}

function zer_svg_icon( $name, $class = '' ) {
	$icons = array(
		'search'    => '<svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>',
		'heart'     => '<svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/></svg>',
		'user'      => '<svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>',
		'cart'      => '<svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>',
		'check'     => '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>',
		'star'      => '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>',
		'menu'      => '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><line x1="4" x2="20" y1="12" y2="12"/><line x1="4" x2="20" y1="6" y2="6"/><line x1="4" x2="20" y1="18" y2="18"/></svg>',
		'close'     => '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>',
		'whatsapp'  => '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.435 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>',
		'play'      => '<svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="currentColor"><polygon points="5 3 19 12 5 21 5 3"/></svg>',
		'leaf'      => '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/><path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/></svg>',
		'shield'    => '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/><path d="m9 12 2 2 4-4"/></svg>',
		'truck'     => '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M14 18V6a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2v11a1 1 0 0 0 1 1h2"/><path d="M15 18H9"/><path d="M19 18h2a1 1 0 0 0 1-1v-3.65a1 1 0 0 0-.22-.624l-3.48-4.35A1 1 0 0 0 17.52 8H14"/><circle cx="17" cy="18" r="2"/><circle cx="7" cy="18" r="2"/></svg>',
		'compare'   => '<svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="m16 3 4 4-4 4"/><path d="M20 7H4"/><path d="m8 21-4-4 4-4"/><path d="M4 17h16"/></svg>',
		'eye'       => '<svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0"/><circle cx="12" cy="12" r="3"/></svg>',
	);

	if ( ! isset( $icons[ $name ] ) ) {
		return '';
	}

	return '<span class="zer-icon zer-icon-' . esc_attr( $name ) . ( $class ? ' ' . esc_attr( $class ) : '' ) . '" aria-hidden="true">' . $icons[ $name ] . '</span>';
}

function zer_fallback_menu() {
	$shop_url = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/shop/' );
	?>
	<ul class="zer-menu">
		<li class="zer-menu-item zer-has-mega">
			<a href="<?php echo esc_url( $shop_url ); ?>"><?php esc_html_e( 'Shop', 'zulf-e-raaz' ); ?></a>
			<div class="zer-mega-menu">
				<div class="zer-mega-col">
					<h4><?php esc_html_e( 'Hair Care', 'zulf-e-raaz' ); ?></h4>
					<ul>
						<li><a href="<?php echo esc_url( add_query_arg( 'product_cat', 'hair-oils', $shop_url ) ); ?>"><?php esc_html_e( 'Hair Oils', 'zulf-e-raaz' ); ?></a></li>
						<li><a href="<?php echo esc_url( add_query_arg( 'product_cat', 'shampoos', $shop_url ) ); ?>"><?php esc_html_e( 'Shampoos', 'zulf-e-raaz' ); ?></a></li>
						<li><a href="<?php echo esc_url( add_query_arg( 'product_cat', 'serums', $shop_url ) ); ?>"><?php esc_html_e( 'Serums', 'zulf-e-raaz' ); ?></a></li>
						<li><a href="<?php echo esc_url( add_query_arg( 'product_cat', 'conditioners', $shop_url ) ); ?>"><?php esc_html_e( 'Conditioners', 'zulf-e-raaz' ); ?></a></li>
					</ul>
				</div>
				<div class="zer-mega-col">
					<h4><?php esc_html_e( 'Accessories', 'zulf-e-raaz' ); ?></h4>
					<ul>
						<li><a href="<?php echo esc_url( add_query_arg( 'product_cat', 'combs', $shop_url ) ); ?>"><?php esc_html_e( 'Hair Combs', 'zulf-e-raaz' ); ?></a></li>
						<li><a href="<?php echo esc_url( add_query_arg( 'product_cat', 'accessories', $shop_url ) ); ?>"><?php esc_html_e( 'Scalp Massagers', 'zulf-e-raaz' ); ?></a></li>
					</ul>
				</div>
			</div>
		</li>
		<li><a href="<?php echo esc_url( add_query_arg( 'product_cat', 'hair-oils', $shop_url ) ); ?>"><?php esc_html_e( 'Hair Oil', 'zulf-e-raaz' ); ?></a></li>
		<li><a href="<?php echo esc_url( add_query_arg( 'product_cat', 'shampoos', $shop_url ) ); ?>"><?php esc_html_e( 'Shampoo', 'zulf-e-raaz' ); ?></a></li>
		<li><a href="<?php echo esc_url( add_query_arg( 'product_cat', 'accessories', $shop_url ) ); ?>"><?php esc_html_e( 'Accessories', 'zulf-e-raaz' ); ?></a></li>
		<li><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Contact', 'zulf-e-raaz' ); ?></a></li>
	</ul>
	<?php
}

function zer_footer_fallback() {
	$shop = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/shop/' );
	?>
	<ul class="zer-footer-menu">
		<li><a href="<?php echo esc_url( $shop ); ?>"><?php esc_html_e( 'All Products', 'zulf-e-raaz' ); ?></a></li>
		<li><a href="<?php echo esc_url( add_query_arg( 'product_cat', 'hair-oils', $shop ) ); ?>"><?php esc_html_e( 'Hair Oils', 'zulf-e-raaz' ); ?></a></li>
		<li><a href="<?php echo esc_url( add_query_arg( 'product_cat', 'shampoos', $shop ) ); ?>"><?php esc_html_e( 'Shampoos', 'zulf-e-raaz' ); ?></a></li>
		<li><a href="<?php echo esc_url( add_query_arg( 'product_cat', 'accessories', $shop ) ); ?>"><?php esc_html_e( 'Accessories', 'zulf-e-raaz' ); ?></a></li>
	</ul>
	<?php
}
