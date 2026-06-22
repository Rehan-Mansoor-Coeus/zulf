<?php
/**
 * Enqueue Scripts and Styles
 *
 * @package Zulf_e_Raaz
 */

defined( 'ABSPATH' ) || exit;

function zer_is_light_page() {
	return is_front_page() || is_page( 'contact' ) || is_cart() || is_checkout();
}

function zer_enqueue_assets() {
	$skip_fonts = zer_is_light_page() || ( function_exists( 'is_woocommerce' ) && is_woocommerce() );

	if ( is_front_page() ) {
		wp_enqueue_style( 'zer-critical', ZER_URI . '/assets/css/critical.css', array(), ZER_VERSION );
		wp_enqueue_style( 'zer-main', ZER_URI . '/assets/css/main.css', array( 'zer-critical' ), ZER_VERSION );
		wp_enqueue_style( 'zer-shopify-home', ZER_URI . '/assets/css/shopify-home.css', array( 'zer-main' ), ZER_VERSION );
	} elseif ( is_page( 'contact' ) || is_cart() || is_checkout() ) {
		wp_enqueue_style( 'zer-critical', ZER_URI . '/assets/css/critical.css', array(), ZER_VERSION );
		wp_enqueue_style( 'zer-main', ZER_URI . '/assets/css/main.css', array( 'zer-critical' ), ZER_VERSION );
		if ( is_page( 'contact' ) ) {
			wp_enqueue_style( 'zer-shopify-home', ZER_URI . '/assets/css/shopify-home.css', array( 'zer-main' ), ZER_VERSION );
		}
	} elseif ( function_exists( 'is_woocommerce' ) && is_woocommerce() ) {
		wp_enqueue_style( 'zer-critical', ZER_URI . '/assets/css/critical.css', array(), ZER_VERSION );
		wp_enqueue_style( 'zer-main', ZER_URI . '/assets/css/main.css', array( 'zer-critical' ), ZER_VERSION );
	} else {
		wp_enqueue_style(
			'zer-fonts',
			'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Noto+Nastaliq+Urdu:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;1,400&display=swap',
			array(),
			null
		);
		wp_enqueue_style( 'zer-critical', ZER_URI . '/assets/css/critical.css', array( 'zer-fonts' ), ZER_VERSION );
		wp_enqueue_style( 'zer-main', ZER_URI . '/assets/css/main.css', array( 'zer-critical' ), ZER_VERSION );
	}


	if ( function_exists( 'is_woocommerce' ) && ( is_woocommerce() || is_cart() || is_checkout() || is_account_page() ) ) {
		wp_enqueue_style( 'zer-woocommerce', ZER_URI . '/assets/css/woocommerce.css', array( 'zer-main' ), ZER_VERSION );
	}

	if ( function_exists( 'is_product' ) && is_product() ) {
		wp_enqueue_style( 'zer-shopify-home', ZER_URI . '/assets/css/shopify-home.css', array( 'zer-main' ), ZER_VERSION );
	}

	// Homepage + contact use minimal inline JS to prevent browser freeze.
	if ( ! zer_is_light_page() ) {
		wp_enqueue_script( 'zer-main', ZER_URI . '/assets/js/main.js', array(), ZER_VERSION, true );

		if ( function_exists( 'is_product' ) && is_product() ) {
			wp_enqueue_script( 'zer-product', ZER_URI . '/assets/js/product.js', array( 'jquery', 'zer-main' ), ZER_VERSION, true );
		}

		if ( function_exists( 'is_shop' ) && ( is_shop() || is_product_category() || is_product_tag() ) ) {
			wp_enqueue_script( 'zer-shop', ZER_URI . '/assets/js/shop.js', array( 'zer-main' ), ZER_VERSION, true );
		}

		$load_marketing = ! ( function_exists( 'is_woocommerce' ) && is_woocommerce() ) && ! is_page( 'contact' );
		if ( $load_marketing ) {
			wp_enqueue_script( 'zer-marketing', ZER_URI . '/assets/js/marketing.js', array( 'zer-main' ), ZER_VERSION, true );
		}

		wp_localize_script( 'zer-main', 'zerData', array(
			'ajaxUrl'     => admin_url( 'admin-ajax.php' ),
			'nonce'       => wp_create_nonce( 'zer_nonce' ),
			'cartUrl'     => function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : '',
			'checkoutUrl' => function_exists( 'wc_get_checkout_url' ) ? wc_get_checkout_url() : '',
			'currency'    => function_exists( 'get_woocommerce_currency_symbol' ) ? get_woocommerce_currency_symbol() : 'Rs.',
			'i18n'        => array(
				'addedToCart'     => __( 'Added to cart!', 'zulf-e-raaz' ),
				'addedWishlist'   => __( 'Added to wishlist!', 'zulf-e-raaz' ),
				'removedWishlist' => __( 'Removed from wishlist', 'zulf-e-raaz' ),
				'error'           => __( 'Something went wrong. Please try again.', 'zulf-e-raaz' ),
			),
		) );
	}
}
add_action( 'wp_enqueue_scripts', 'zer_enqueue_assets' );

function zer_optimize_assets() {
	if ( ! function_exists( 'is_cart' ) ) {
		return;
	}
	if ( function_exists( 'is_woocommerce' ) && is_woocommerce() && ! is_cart() && ! is_checkout() ) {
		wp_dequeue_style( 'wc-blocks-style' );
		wp_dequeue_style( 'wc-blocks-vendors-style' );
		wp_deregister_style( 'wc-blocks-style' );
		wp_deregister_style( 'wc-blocks-vendors-style' );
		wp_dequeue_style( 'photoswipe' );
		wp_dequeue_style( 'photoswipe-default-skin' );
		wp_dequeue_script( 'photoswipe' );
		wp_dequeue_script( 'photoswipe-ui-default' );
		wp_dequeue_script( 'flexslider' );
		wp_dequeue_script( 'zoom' );
		wp_dequeue_script( 'sourcebuster-js' );
		wp_dequeue_script( 'wc-order-attribution' );
	}

	if ( is_cart() || is_checkout() ) {
		wp_dequeue_script( 'zer-main' );
		wp_dequeue_script( 'zer-marketing' );
		wp_dequeue_script( 'zer-shop' );
		wp_dequeue_script( 'zer-product' );
		wp_dequeue_script( 'sourcebuster-js' );
		wp_dequeue_script( 'wc-order-attribution' );
		wp_dequeue_style( 'wc-blocks-style' );
		wp_dequeue_style( 'wc-blocks-vendors-style' );
		wp_dequeue_style( 'wc-blocks-packages-style' );
		wp_dequeue_style( 'wc-blocks-style-cart' );
		wp_dequeue_style( 'wc-blocks-style-checkout' );
		wp_deregister_style( 'wc-blocks-style' );
		wp_deregister_style( 'wc-blocks-vendors-style' );
	}

	if ( is_front_page() ) {
		wp_dequeue_style( 'wc-blocks-style' );
		wp_dequeue_style( 'wc-blocks-vendors-style' );
		wp_deregister_style( 'wc-blocks-style' );
		wp_deregister_style( 'wc-blocks-vendors-style' );
		wp_dequeue_style( 'woocommerce-layout' );
		wp_dequeue_style( 'woocommerce-smallscreen' );
		wp_dequeue_style( 'woocommerce-inline' );
		wp_deregister_style( 'woocommerce-inline' );
		wp_dequeue_style( 'woocommerce-general' );
		wp_dequeue_script( 'sourcebuster-js' );
		wp_dequeue_script( 'wc-order-attribution' );
		wp_dequeue_script( 'jquery-blockui' );
		wp_dequeue_script( 'js-cookie' );
		wp_dequeue_script( 'woocommerce' );
		wp_dequeue_script( 'wc-add-to-cart' );
		wp_dequeue_script( 'jquery' );
	}
}
add_action( 'wp_enqueue_scripts', 'zer_optimize_assets', 999 );

function zer_disable_cart_fragments( $enqueue ) {
	if ( ! function_exists( 'is_woocommerce' ) ) {
		return $enqueue;
	}
	if ( is_cart() || is_checkout() || is_shop() || is_product() || is_product_category() || is_product_tag() ) {
		return $enqueue;
	}
	return false;
}
add_filter( 'woocommerce_cart_fragments_enabled', 'zer_disable_cart_fragments' );

function zer_defer_scripts( $tag, $handle, $src ) {
	$defer_handles = array( 'zer-main', 'zer-home', 'zer-product', 'zer-shop', 'zer-marketing' );
	if ( in_array( $handle, $defer_handles, true ) ) {
		return str_replace( ' src', ' defer src', $tag );
	}
	return $tag;
}
add_filter( 'script_loader_tag', 'zer_defer_scripts', 10, 3 );

function zer_preload_fonts() {
	if ( zer_is_light_page() || ( function_exists( 'is_woocommerce' ) && is_woocommerce() ) ) {
		return;
	}
	echo '<link rel="preconnect" href="https://fonts.googleapis.com">' . "\n";
	echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>' . "\n";
}
add_action( 'wp_head', 'zer_preload_fonts', 1 );

function zer_strip_srcset_on_home( $sources ) {
	if ( is_front_page() ) {
		return false;
	}
	return $sources;
}
add_filter( 'wp_calculate_image_srcset', 'zer_strip_srcset_on_home' );

function zer_add_lazy_loading( $attr, $attachment, $size ) {
	if ( ! is_admin() && ! is_front_page() ) {
		$attr['loading'] = 'lazy';
		$attr['decoding'] = 'async';
	}
	return $attr;
}
add_filter( 'wp_get_attachment_image_attributes', 'zer_add_lazy_loading', 10, 3 );

function zer_disable_wp_bloat() {
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
	remove_action( 'admin_print_styles', 'print_emoji_styles' );
	remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
	remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
	remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
	add_filter( 'emoji_svg_url', '__return_false' );

	wp_deregister_script( 'wp-embed' );

	if ( ! is_admin() ) {
		add_filter( 'wp_speculation_rules_configuration', '__return_null' );
	}
}
add_action( 'init', 'zer_disable_wp_bloat' );

function zer_disable_front_bloat() {
	if ( ! is_front_page() ) {
		return;
	}
	wp_dequeue_style( 'wp-block-library' );
	wp_dequeue_style( 'classic-theme-styles' );
	wp_dequeue_style( 'global-styles' );
}
add_action( 'wp_enqueue_scripts', 'zer_disable_front_bloat', 999 );

function zer_light_footer_script() {
	if ( ! zer_is_light_page() ) {
		return;
	}
	?>
	<script>
	(function () {
		document.body.style.overflow = '';
		document.body.style.pointerEvents = '';
		var toggle = document.getElementById('zer-mobile-toggle');
		var nav = document.getElementById('zer-nav');
		if (toggle && nav) {
			nav.classList.remove('is-open');
			toggle.setAttribute('aria-expanded', 'false');
			toggle.addEventListener('click', function () {
				var open = nav.classList.toggle('is-open');
				toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
				document.body.style.overflow = open ? 'hidden' : '';
			});
			nav.querySelectorAll('a').forEach(function (link) {
				link.addEventListener('click', function () {
					nav.classList.remove('is-open');
					toggle.setAttribute('aria-expanded', 'false');
					document.body.style.overflow = '';
				});
			});
		}
		var searchToggle = document.querySelector('.zer-search-toggle');
		var searchBar = document.getElementById('zer-search-bar');
		if (searchToggle && searchBar) {
			searchToggle.addEventListener('click', function () {
				if (searchBar.hasAttribute('hidden')) {
					searchBar.removeAttribute('hidden');
					var input = searchBar.querySelector('input');
					if (input) input.focus();
				} else {
					searchBar.setAttribute('hidden', '');
				}
			});
		}
		document.querySelectorAll('.zer-faq-question').forEach(function (btn) {
			btn.addEventListener('click', function () {
				var expanded = btn.getAttribute('aria-expanded') === 'true';
				var answer = btn.nextElementSibling;
				btn.setAttribute('aria-expanded', expanded ? 'false' : 'true');
				if (answer) answer.hidden = expanded;
			});
		});
		document.querySelectorAll('.zer-popup-overlay').forEach(function (overlay) {
			overlay.hidden = true;
			overlay.classList.remove('is-active');
		});
		var ytTrack = document.getElementById('sh-youtube-track');
		if (ytTrack) {
			document.querySelectorAll('[data-sh-video-scroll]').forEach(function (btn) {
				btn.addEventListener('click', function () {
					var dir = btn.getAttribute('data-sh-video-scroll');
					var slide = ytTrack.querySelector('.sh-youtube-slide');
					var amount = slide ? slide.offsetWidth + 20 : 360;
					ytTrack.scrollBy({ left: dir === 'next' ? amount : -amount, behavior: 'smooth' });
				});
			});
		}
	})();
	</script>
	<?php
}
add_action( 'wp_footer', 'zer_light_footer_script', 99 );

function zer_clear_home_cache() {
	$cache = ABSPATH . '.cache-home.html';
	if ( file_exists( $cache ) ) {
		unlink( $cache );
	}
}
add_action( 'customize_save_after', 'zer_clear_home_cache' );
add_action( 'switch_theme', 'zer_clear_home_cache' );
add_action( 'save_post_product', 'zer_clear_home_cache' );
add_action( 'woocommerce_update_product', 'zer_clear_home_cache' );
add_action( 'deleted_post', 'zer_clear_home_cache' );
