<?php
/**
 * AJAX Handlers
 *
 * @package Zulf_e_Raaz
 */

defined( 'ABSPATH' ) || exit;

function zer_verify_ajax() {
	check_ajax_referer( 'zer_nonce', 'nonce' );
}

function zer_ajax_filter_products() {
	zer_verify_ajax();

	if ( ! class_exists( 'WooCommerce' ) ) {
		wp_send_json_error( array( 'message' => 'WooCommerce not active' ) );
	}

	$category = isset( $_POST['category'] ) ? sanitize_text_field( wp_unslash( $_POST['category'] ) ) : '';
	$page     = isset( $_POST['page'] ) ? absint( $_POST['page'] ) : 1;
	$orderby  = isset( $_POST['orderby'] ) ? sanitize_text_field( wp_unslash( $_POST['orderby'] ) ) : 'popularity';

	$args = array(
		'post_type'      => 'product',
		'posts_per_page' => 8,
		'paged'          => $page,
		'post_status'    => 'publish',
	);

	if ( $category && $category !== 'all' ) {
		$args['tax_query'] = array(
			array(
				'taxonomy' => 'product_cat',
				'field'    => 'slug',
				'terms'    => $category,
			),
		);
	}

	switch ( $orderby ) {
		case 'price':
			$args['orderby']  = 'meta_value_num';
			$args['meta_key'] = '_price';
			$args['order']    = 'ASC';
			break;
		case 'price-desc':
			$args['orderby']  = 'meta_value_num';
			$args['meta_key'] = '_price';
			$args['order']    = 'DESC';
			break;
		case 'date':
			$args['orderby'] = 'date';
			$args['order']   = 'DESC';
			break;
		default:
			$args['meta_key'] = 'total_sales';
			$args['orderby']  = 'meta_value_num';
			$args['order']    = 'DESC';
	}

	$query = new WP_Query( $args );
	ob_start();

	if ( $query->have_posts() ) {
		while ( $query->have_posts() ) {
			$query->the_post();
			wc_get_template_part( 'content', 'product' );
		}
		wp_reset_postdata();
	} else {
		echo '<p class="zer-no-products">' . esc_html__( 'No products found.', 'zulf-e-raaz' ) . '</p>';
	}

	$html = ob_get_clean();

	wp_send_json_success( array(
		'html'  => $html,
		'count' => $query->found_posts,
	) );
}
add_action( 'wp_ajax_zer_filter_products', 'zer_ajax_filter_products' );
add_action( 'wp_ajax_nopriv_zer_filter_products', 'zer_ajax_filter_products' );

function zer_ajax_wishlist_toggle() {
	zer_verify_ajax();

	$product_id = isset( $_POST['product_id'] ) ? absint( $_POST['product_id'] ) : 0;
	if ( ! $product_id ) {
		wp_send_json_error();
	}

	$wishlist = zer_get_wishlist();
	$action   = 'added';

	if ( in_array( $product_id, $wishlist, true ) ) {
		$wishlist = array_diff( $wishlist, array( $product_id ) );
		$action   = 'removed';
	} else {
		$wishlist[] = $product_id;
	}

	zer_save_wishlist( $wishlist );

	wp_send_json_success( array(
		'action' => $action,
		'count'  => count( $wishlist ),
		'cookie' => wp_json_encode( array_values( $wishlist ) ),
	) );
}
add_action( 'wp_ajax_zer_wishlist_toggle', 'zer_ajax_wishlist_toggle' );
add_action( 'wp_ajax_nopriv_zer_wishlist_toggle', 'zer_ajax_wishlist_toggle' );

function zer_get_wishlist() {
	if ( is_user_logged_in() ) {
		$list = get_user_meta( get_current_user_id(), '_zer_wishlist', true );
		return is_array( $list ) ? $list : array();
	}
	if ( isset( $_COOKIE['zer_wishlist'] ) ) {
		$list = json_decode( wp_unslash( $_COOKIE['zer_wishlist'] ), true );
		return is_array( $list ) ? array_map( 'absint', $list ) : array();
	}
	return array();
}

function zer_save_wishlist( $list ) {
	$list = array_map( 'absint', array_unique( $list ) );
	if ( is_user_logged_in() ) {
		update_user_meta( get_current_user_id(), '_zer_wishlist', $list );
	}
}

function zer_ajax_quick_view() {
	zer_verify_ajax();

	$product_id = isset( $_POST['product_id'] ) ? absint( $_POST['product_id'] ) : 0;
	$product    = wc_get_product( $product_id );

	if ( ! $product ) {
		wp_send_json_error();
	}

	ob_start();
	?>
	<div class="zer-quick-view" data-product-id="<?php echo esc_attr( $product_id ); ?>">
		<div class="zer-quick-view-image">
			<?php echo wp_kses_post( $product->get_image( 'zer-product' ) ); ?>
		</div>
		<div class="zer-quick-view-content">
			<h2><?php echo esc_html( $product->get_name() ); ?></h2>
			<div class="zer-quick-view-price"><?php echo wp_kses_post( $product->get_price_html() ); ?></div>
			<div class="zer-quick-view-desc"><?php echo wp_kses_post( wp_trim_words( $product->get_short_description(), 30 ) ); ?></div>
			<?php if ( $product->is_in_stock() ) : ?>
				<form class="cart zer-quick-add-form" action="<?php echo esc_url( $product->add_to_cart_url() ); ?>" method="post">
					<button type="submit" class="zer-btn zer-btn-primary"><?php esc_html_e( 'Add to Cart', 'zulf-e-raaz' ); ?></button>
					<a href="<?php echo esc_url( $product->get_permalink() ); ?>" class="zer-btn zer-btn-outline"><?php esc_html_e( 'View Details', 'zulf-e-raaz' ); ?></a>
				</form>
			<?php endif; ?>
		</div>
	</div>
	<?php
	wp_send_json_success( array( 'html' => ob_get_clean() ) );
}
add_action( 'wp_ajax_zer_quick_view', 'zer_ajax_quick_view' );
add_action( 'wp_ajax_nopriv_zer_quick_view', 'zer_ajax_quick_view' );

function zer_ajax_compare_toggle() {
	zer_verify_ajax();

	$product_id = isset( $_POST['product_id'] ) ? absint( $_POST['product_id'] ) : 0;
	$compare    = isset( $_COOKIE['zer_compare'] ) ? json_decode( wp_unslash( $_COOKIE['zer_compare'] ), true ) : array();
	$compare    = is_array( $compare ) ? array_map( 'absint', $compare ) : array();

	if ( in_array( $product_id, $compare, true ) ) {
		$compare = array_diff( $compare, array( $product_id ) );
		$action  = 'removed';
	} else {
		if ( count( $compare ) >= 4 ) {
			array_shift( $compare );
		}
		$compare[] = $product_id;
		$action    = 'added';
	}

	wp_send_json_success( array(
		'action' => $action,
		'count'  => count( $compare ),
		'cookie' => wp_json_encode( array_values( $compare ) ),
	) );
}
add_action( 'wp_ajax_zer_compare_toggle', 'zer_ajax_compare_toggle' );
add_action( 'wp_ajax_nopriv_zer_compare_toggle', 'zer_ajax_compare_toggle' );

function zer_ajax_buy_now() {
	zer_verify_ajax();

	if ( ! class_exists( 'WooCommerce' ) ) {
		wp_send_json_error();
	}

	$product_id = isset( $_POST['product_id'] ) ? absint( $_POST['product_id'] ) : 0;
	$quantity   = isset( $_POST['quantity'] ) ? absint( $_POST['quantity'] ) : 1;

	WC()->cart->empty_cart();
	$result = WC()->cart->add_to_cart( $product_id, $quantity );

	if ( $result ) {
		wp_send_json_success( array(
			'redirect' => wc_get_checkout_url(),
		) );
	}

	wp_send_json_error();
}
add_action( 'wp_ajax_zer_buy_now', 'zer_ajax_buy_now' );
add_action( 'wp_ajax_nopriv_zer_buy_now', 'zer_ajax_buy_now' );

function zer_ajax_capture_email() {
	zer_verify_ajax();

	$email = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	if ( ! is_email( $email ) ) {
		wp_send_json_error( array( 'message' => __( 'Invalid email address.', 'zulf-e-raaz' ) ) );
	}

	$leads = get_option( 'zer_email_leads', array() );
	$leads[] = array(
		'email' => $email,
		'date'  => current_time( 'mysql' ),
		'source' => isset( $_POST['source'] ) ? sanitize_text_field( wp_unslash( $_POST['source'] ) ) : 'popup',
	);
	update_option( 'zer_email_leads', $leads );

	wp_send_json_success( array(
		'message' => __( 'Thank you! Check your inbox for your discount code.', 'zulf-e-raaz' ),
		'code'    => zer_get_option( 'exit_popup_code', 'WELCOME10' ),
	) );
}
add_action( 'wp_ajax_zer_capture_email', 'zer_ajax_capture_email' );
add_action( 'wp_ajax_nopriv_zer_capture_email', 'zer_ajax_capture_email' );
