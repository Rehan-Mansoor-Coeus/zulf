<?php
/**
 * WooCommerce Integration
 *
 * @package Zulf_e_Raaz
 */

defined( 'ABSPATH' ) || exit;

function zer_woocommerce_setup() {
	add_theme_support( 'woocommerce', array(
		'thumbnail_image_width' => 600,
		'single_image_width'    => 800,
		'product_grid'          => array(
			'default_rows'    => 3,
			'min_rows'        => 1,
			'max_rows'        => 8,
			'default_columns' => 4,
			'min_columns'     => 2,
			'max_columns'     => 4,
		),
	) );
	// Static product gallery — no zoom/slider/lightbox (avoids heavy JS hang on dev server).
}
add_action( 'after_setup_theme', 'zer_woocommerce_setup' );

function zer_woocommerce_scripts() {
	if ( is_front_page() ) {
		wp_dequeue_style( 'woocommerce-general' );
	}
}
add_action( 'wp_enqueue_scripts', 'zer_woocommerce_scripts', 99 );

remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );
remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );

remove_action( 'woocommerce_before_shop_loop_item', 'woocommerce_template_loop_product_link_open', 10 );
remove_action( 'woocommerce_after_shop_loop_item', 'woocommerce_template_loop_product_link_close', 5 );
remove_action( 'woocommerce_before_shop_loop_item_title', 'woocommerce_show_product_loop_sale_flash', 10 );
remove_action( 'woocommerce_before_shop_loop_item_title', 'woocommerce_template_loop_product_thumbnail', 10 );
remove_action( 'woocommerce_shop_loop_item_title', 'woocommerce_template_loop_product_title', 10 );
remove_action( 'woocommerce_after_shop_loop_item_title', 'woocommerce_template_loop_price', 10 );
remove_action( 'woocommerce_after_shop_loop_item', 'woocommerce_template_loop_add_to_cart', 10 );
remove_action( 'woocommerce_before_shop_loop_item_title', 'zer_product_loop_actions', 15 );

add_action( 'woocommerce_before_main_content', 'zer_wc_wrapper_start', 10 );
add_action( 'woocommerce_after_main_content', 'zer_wc_wrapper_end', 10 );

function zer_wc_wrapper_start() {
	echo '<main id="main" class="zer-main zer-shop-main"><div class="zer-container">';
}

function zer_wc_wrapper_end() {
	echo '</div></main>';
}

remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_title', 5 );
remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_rating', 10 );
remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_price', 10 );
remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_excerpt', 20 );
remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_add_to_cart', 30 );
remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_meta', 40 );

add_action( 'woocommerce_single_product_summary', 'zer_single_product_summary', 5 );

function zer_single_product_summary() {
	global $product;
	?>
	<div class="zer-product-summary">
		<?php woocommerce_template_single_title(); ?>
		<?php woocommerce_template_single_rating(); ?>
		<div class="zer-product-badges">
			<span class="zer-badge zer-badge-cod"><?php esc_html_e( 'Cash on Delivery', 'zulf-e-raaz' ); ?></span>
			<span class="zer-badge zer-badge-shipping"><?php esc_html_e( 'Rs. 250 Delivery', 'zulf-e-raaz' ); ?></span>
		</div>
		<?php woocommerce_template_single_price(); ?>
		<?php if ( $product->is_on_sale() ) : ?>
			<?php
			$regular = (float) $product->get_regular_price();
			$sale    = (float) $product->get_sale_price();
			if ( $regular > 0 ) {
				$percent = round( ( ( $regular - $sale ) / $regular ) * 100 );
				echo '<span class="zer-discount-badge">-' . esc_html( $percent ) . '%</span>';
			}
			?>
		<?php endif; ?>
		<div class="zer-stock-status">
			<?php if ( $product->is_in_stock() ) : ?>
				<span class="zer-in-stock"><?php esc_html_e( 'In Stock', 'zulf-e-raaz' ); ?></span>
			<?php else : ?>
				<span class="zer-out-of-stock"><?php esc_html_e( 'Out of Stock', 'zulf-e-raaz' ); ?></span>
			<?php endif; ?>
		</div>
		<?php woocommerce_template_single_excerpt(); ?>
		<div class="zer-product-actions">
			<?php woocommerce_template_single_add_to_cart(); ?>
			<button type="button" class="zer-btn zer-btn-secondary zer-buy-now" data-product-id="<?php echo esc_attr( $product->get_id() ); ?>">
				<?php esc_html_e( 'Buy Now', 'zulf-e-raaz' ); ?>
			</button>
			<button type="button" class="zer-wishlist-btn zer-btn-icon" data-product-id="<?php echo esc_attr( $product->get_id() ); ?>" aria-label="<?php esc_attr_e( 'Add to wishlist', 'zulf-e-raaz' ); ?>">
				<?php echo zer_svg_icon( 'heart' ); ?>
			</button>
		</div>
	</div>
	<?php
}

add_filter( 'woocommerce_product_tabs', 'zer_custom_product_tabs' );

function zer_custom_product_tabs( $tabs ) {
	$tabs['ingredients'] = array(
		'title'    => __( 'Ingredients', 'zulf-e-raaz' ),
		'priority' => 15,
		'callback' => 'zer_ingredients_tab_content',
	);
	$tabs['benefits'] = array(
		'title'    => __( 'Benefits', 'zulf-e-raaz' ),
		'priority' => 20,
		'callback' => 'zer_benefits_tab_content',
	);
	$tabs['faq'] = array(
		'title'    => __( 'FAQ', 'zulf-e-raaz' ),
		'priority' => 50,
		'callback' => 'zer_faq_tab_content',
	);
	return $tabs;
}

function zer_ingredients_tab_content() {
	global $product;
	$ingredients = get_post_meta( $product->get_id(), '_zer_ingredients', true );
	if ( $ingredients ) {
		echo wp_kses_post( wpautop( $ingredients ) );
	} else {
		echo '<p>' . esc_html__( 'Amla, Coconut Oil, Rosemary, Castor Oil, Black Seed Oil, Argan Oil, Aloe Vera — carefully blended for maximum hair nourishment.', 'zulf-e-raaz' ) . '</p>';
	}
}

function zer_benefits_tab_content() {
	$benefits = array(
		__( 'Reduces hair fall and breakage', 'zulf-e-raaz' ),
		__( 'Promotes new hair growth', 'zulf-e-raaz' ),
		__( 'Adds natural shine and softness', 'zulf-e-raaz' ),
		__( 'Repairs damaged hair strands', 'zulf-e-raaz' ),
		__( 'Controls dandruff and dry scalp', 'zulf-e-raaz' ),
		__( 'Nourishes scalp with essential nutrients', 'zulf-e-raaz' ),
	);
	echo '<ul class="zer-benefits-list">';
	foreach ( $benefits as $benefit ) {
		echo '<li>' . esc_html( $benefit ) . '</li>';
	}
	echo '</ul>';
}

function zer_faq_tab_content() {
	$faqs = zer_get_default_faqs();
	echo '<div class="zer-faq-accordion">';
	foreach ( $faqs as $i => $faq ) {
		printf(
			'<div class="zer-faq-item"><button class="zer-faq-question" aria-expanded="false" data-faq="%1$d"><span>%2$s</span><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m6 9 6 6 6-6"/></svg></button><div class="zer-faq-answer" hidden><p>%3$s</p></div></div>',
			$i,
			esc_html( $faq['question'] ),
			esc_html( $faq['answer'] )
		);
	}
	echo '</div>';
}

add_action( 'woocommerce_after_single_product_summary', 'zer_frequently_bought_together', 15 );

function zer_frequently_bought_together() {
	global $product;
	$upsell_ids = $product->get_upsell_ids();
	if ( empty( $upsell_ids ) ) {
		return;
	}
	?>
	<section class="zer-fbt-section">
		<h2><?php esc_html_e( 'Frequently Bought Together', 'zulf-e-raaz' ); ?></h2>
		<div class="zer-fbt-grid">
			<?php
			foreach ( array_slice( $upsell_ids, 0, 3 ) as $id ) {
				$p = wc_get_product( $id );
				if ( ! $p ) {
					continue;
				}
				?>
				<div class="zer-fbt-item">
					<a href="<?php echo esc_url( $p->get_permalink() ); ?>">
						<?php echo wp_kses_post( $p->get_image( 'zer-product-thumb' ) ); ?>
						<h4><?php echo esc_html( $p->get_name() ); ?></h4>
						<span class="price"><?php echo wp_kses_post( $p->get_price_html() ); ?></span>
					</a>
				</div>
				<?php
			}
			?>
		</div>
	</section>
	<?php
}

add_action( 'woocommerce_after_single_product_summary', 'zer_sticky_add_to_cart', 99 );

function zer_sticky_add_to_cart() {
	global $product;
	if ( ! $product || ! $product->is_in_stock() ) {
		return;
	}
	?>
	<div class="zer-sticky-atc" id="zer-sticky-atc" hidden>
		<div class="zer-container zer-sticky-atc-inner">
			<div class="zer-sticky-product">
				<?php echo wp_kses_post( $product->get_image( 'thumbnail' ) ); ?>
				<div>
					<strong><?php echo esc_html( $product->get_name() ); ?></strong>
					<span class="price"><?php echo wp_kses_post( $product->get_price_html() ); ?></span>
				</div>
			</div>
			<button type="button" class="zer-btn zer-btn-primary zer-sticky-add-btn" data-product-id="<?php echo esc_attr( $product->get_id() ); ?>">
				<?php esc_html_e( 'Add to Cart', 'zulf-e-raaz' ); ?>
			</button>
		</div>
	</div>
	<?php
}

function zer_product_loop_actions() {
	global $product;
	?>
	<div class="zer-product-loop-actions">
		<button type="button" class="zer-quick-view-btn" data-product-id="<?php echo esc_attr( $product->get_id() ); ?>" aria-label="<?php esc_attr_e( 'Quick view', 'zulf-e-raaz' ); ?>">
			<?php echo zer_svg_icon( 'eye' ); ?>
		</button>
		<button type="button" class="zer-wishlist-btn" data-product-id="<?php echo esc_attr( $product->get_id() ); ?>" aria-label="<?php esc_attr_e( 'Add to wishlist', 'zulf-e-raaz' ); ?>">
			<?php echo zer_svg_icon( 'heart' ); ?>
		</button>
		<button type="button" class="zer-compare-btn" data-product-id="<?php echo esc_attr( $product->get_id() ); ?>" aria-label="<?php esc_attr_e( 'Compare', 'zulf-e-raaz' ); ?>">
			<?php echo zer_svg_icon( 'compare' ); ?>
		</button>
	</div>
	<?php
}
// Loop actions are called directly from content-product.php on shop pages.

function zer_sale_flash( $html, $post, $product ) {
	if ( ! $product->is_on_sale() ) {
		return $html;
	}
	$regular = (float) $product->get_regular_price();
	$sale    = (float) $product->get_sale_price();
	if ( $regular > 0 ) {
		$percent = round( ( ( $regular - $sale ) / $regular ) * 100 );
		return '<span class="onsale zer-sale-badge">-' . esc_html( $percent ) . '%</span>';
	}
	return $html;
}
add_filter( 'woocommerce_sale_flash', 'zer_sale_flash', 10, 3 );

function zer_cod_gateway( $gateways ) {
	if ( ! class_exists( 'WC_Gateway_COD' ) ) {
		return $gateways;
	}
	return $gateways;
}
add_filter( 'woocommerce_payment_gateways', 'zer_cod_gateway' );

/**
 * Checkout: Cash on Delivery only.
 */
function zer_cod_only_gateways( $gateways ) {
	if ( is_admin() && ! wp_doing_ajax() ) {
		return $gateways;
	}
	if ( isset( $gateways['cod'] ) ) {
		return array( 'cod' => $gateways['cod'] );
	}
	return array();
}
add_filter( 'woocommerce_available_payment_gateways', 'zer_cod_only_gateways' );

/**
 * Ensure Pakistan flat-rate delivery and COD are configured.
 */
function zer_ensure_pakistan_shipping( $cost = 250 ) {
	if ( ! class_exists( 'WC_Shipping_Zone' ) ) {
		return;
	}

	$zone_id = null;
	foreach ( WC_Shipping_Zones::get_zones() as $zone_data ) {
		if ( 'Pakistan' === $zone_data['zone_name'] ) {
			$zone_id = (int) $zone_data['zone_id'];
			break;
		}
	}

	if ( ! $zone_id ) {
		$zone = new WC_Shipping_Zone();
		$zone->set_zone_name( 'Pakistan' );
		$zone->add_location( 'PK', 'country' );
		$zone_id = $zone->save();
	}

	$zone         = new WC_Shipping_Zone( $zone_id );
	$methods      = $zone->get_shipping_methods();
	$flat_settings = array(
		'title'      => __( 'Delivery Charges', 'zulf-e-raaz' ),
		'tax_status' => 'none',
		'cost'       => (string) $cost,
	);

	$updated = false;
	foreach ( $methods as $method ) {
		if ( 'flat_rate' === $method->id ) {
			update_option( 'woocommerce_flat_rate_' . $method->get_instance_id() . '_settings', $flat_settings );
			$updated = true;
			break;
		}
	}

	if ( ! $updated ) {
		$instance_id = $zone->add_shipping_method( 'flat_rate' );
		update_option( 'woocommerce_flat_rate_' . $instance_id . '_settings', $flat_settings );
	}
}

function zer_configure_checkout() {
	if ( get_option( 'zer_checkout_configured' ) === ZER_VERSION ) {
		return;
	}

	zer_ensure_pakistan_shipping( 250 );

	$cod = get_option( 'woocommerce_cod_settings', array() );
	$cod['enabled']            = 'yes';
	$cod['title']              = __( 'Cash on Delivery', 'zulf-e-raaz' );
	$cod['description']        = __( 'Pay with cash when your order is delivered to your doorstep.', 'zulf-e-raaz' );
	$cod['instructions']       = __( 'Please keep exact cash ready. Delivery charge Rs. 250 applies nationwide.', 'zulf-e-raaz' );
	$cod['enable_for_virtual'] = 'yes';
	$cod['enable_for_methods'] = array();
	update_option( 'woocommerce_cod_settings', $cod );

	foreach ( array( 'bacs', 'cheque', 'jazzcash', 'easypaisa' ) as $gateway ) {
		$settings = get_option( 'woocommerce_' . $gateway . '_settings', array() );
		if ( is_array( $settings ) ) {
			$settings['enabled'] = 'no';
			update_option( 'woocommerce_' . $gateway . '_settings', $settings );
		}
	}

	update_option( 'woocommerce_default_country', 'PK' );
	update_option( 'woocommerce_allowed_countries', 'specific' );
	update_option( 'woocommerce_specific_allowed_countries', array( 'PK' ) );
	update_option( 'woocommerce_ship_to_countries', 'specific' );
	update_option( 'woocommerce_specific_ship_to_countries', array( 'PK' ) );

	update_option( 'zer_checkout_configured', ZER_VERSION );
}
add_action( 'init', 'zer_configure_checkout', 20 );

/**
 * Use classic cart/checkout shortcodes — block checkout hangs on PHP dev server.
 */
function zer_use_classic_cart_checkout() {
	if ( get_option( 'zer_classic_checkout' ) === ZER_VERSION ) {
		return;
	}

	$cart_id     = wc_get_page_id( 'cart' );
	$checkout_id = wc_get_page_id( 'checkout' );

	if ( $cart_id > 0 ) {
		wp_update_post(
			array(
				'ID'           => $cart_id,
				'post_content' => '[woocommerce_cart]',
			)
		);
	}

	if ( $checkout_id > 0 ) {
		wp_update_post(
			array(
				'ID'           => $checkout_id,
				'post_content' => '[woocommerce_checkout]',
			)
		);
	}

	update_option( 'zer_classic_checkout', ZER_VERSION );
}
add_action( 'init', 'zer_use_classic_cart_checkout', 21 );

function zer_disable_checkout_blocks() {
	return false;
}
add_filter( 'woocommerce_should_load_cart_checkout_blocks', 'zer_disable_checkout_blocks' );

function zer_setup_shipping_zones() {
	if ( get_option( 'zer_shipping_zones_created' ) ) {
		return;
	}

	if ( ! class_exists( 'WC_Shipping_Zone' ) ) {
		return;
	}

	$zones = array(
		'Pakistan'      => array( 'PK' ),
		'UAE'           => array( 'AE' ),
		'Saudi Arabia'  => array( 'SA' ),
	);

	foreach ( $zones as $name => $countries ) {
		$zone = new WC_Shipping_Zone();
		$zone->set_zone_name( $name );
		foreach ( $countries as $country ) {
			$zone->add_location( $country, 'country' );
		}
		$zone->save();
	}

	update_option( 'zer_shipping_zones_created', true );
}
add_action( 'after_switch_theme', 'zer_setup_shipping_zones' );

function zer_products_per_page() {
	return 12;
}
add_filter( 'loop_shop_per_page', 'zer_products_per_page' );

function zer_related_products_args( $args ) {
	$args['posts_per_page'] = 4;
	$args['columns']        = 4;
	return $args;
}
add_filter( 'woocommerce_output_related_products_args', 'zer_related_products_args' );

/**
 * Suggested products heading on product detail page.
 */
function zer_related_products_heading() {
	return __( 'Suggested For You', 'zulf-e-raaz' );
}
add_filter( 'woocommerce_product_related_products_heading', 'zer_related_products_heading' );

/**
 * Fill suggested products from same category when few related items exist.
 *
 * @param array $related_posts Related product IDs.
 * @param int   $product_id    Current product ID.
 * @return array
 */
function zer_suggested_product_ids( $related_posts, $product_id ) {
	$related_posts = array_map( 'absint', (array) $related_posts );
	$related_posts = array_diff( $related_posts, array( $product_id ) );

	if ( count( $related_posts ) >= 4 ) {
		return array_slice( $related_posts, 0, 4 );
	}

	$product = wc_get_product( $product_id );
	if ( ! $product ) {
		return $related_posts;
	}

	$query_args = array(
		'post_type'      => 'product',
		'posts_per_page' => 4,
		'post__not_in'   => array_merge( array( $product_id ), $related_posts ),
		'fields'         => 'ids',
		'orderby'        => 'rand',
		'post_status'    => 'publish',
	);

	$cat_ids = $product->get_category_ids();
	if ( ! empty( $cat_ids ) ) {
		$query_args['tax_query'] = array(
			array(
				'taxonomy' => 'product_cat',
				'field'    => 'term_id',
				'terms'    => $cat_ids,
			),
		);
	}

	$extra = get_posts( $query_args );
	if ( empty( $extra ) ) {
		unset( $query_args['tax_query'] );
		$extra = get_posts( $query_args );
	}

	return array_slice( array_unique( array_merge( $related_posts, $extra ) ), 0, 4 );
}
add_filter( 'woocommerce_related_products', 'zer_suggested_product_ids', 10, 2 );

function zer_get_product_categories() {
	return get_terms( array(
		'taxonomy'   => 'product_cat',
		'hide_empty' => false,
		'slug'       => array( 'hair-oils', 'shampoos', 'serums', 'combs', 'accessories' ),
	) );
}

function zer_compare_page_url() {
	$page = get_page_by_path( 'compare' );
	return $page ? get_permalink( $page ) : home_url( '/compare/' );
}

function zer_cart_count_fragment( $fragments ) {
	ob_start();
	?>
	<span class="zer-cart-count"><?php echo esc_html( WC()->cart->get_cart_contents_count() ); ?></span>
	<?php
	$fragments['.zer-cart-count'] = ob_get_clean();
	return $fragments;
}
add_filter( 'woocommerce_add_to_cart_fragments', 'zer_cart_count_fragment' );
