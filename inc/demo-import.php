<?php
/**
 * Demo Content Import
 *
 * @package Zulf_e_Raaz
 */

defined( 'ABSPATH' ) || exit;

function zer_demo_import_menu() {
	add_submenu_page(
		'zer-theme-options',
		__( 'Import Demo', 'zulf-e-raaz' ),
		__( 'Import Demo', 'zulf-e-raaz' ),
		'manage_options',
		'zer-demo-import',
		'zer_demo_import_page'
	);
}
add_action( 'admin_menu', 'zer_demo_import_menu' );

function zer_demo_import_page() {
	if ( isset( $_POST['zer_import_demo'] ) && check_admin_referer( 'zer_demo_import' ) ) {
		zer_run_demo_import();
		echo '<div class="notice notice-success"><p>' . esc_html__( 'Demo content imported successfully!', 'zulf-e-raaz' ) . '</p></div>';
	}
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Import Demo Content', 'zulf-e-raaz' ); ?></h1>
		<p><?php esc_html_e( 'This will create sample pages, product categories, and products for your hair care store.', 'zulf-e-raaz' ); ?></p>
		<form method="post">
			<?php wp_nonce_field( 'zer_demo_import' ); ?>
			<input type="hidden" name="zer_import_demo" value="1">
			<?php submit_button( __( 'Import Demo Content', 'zulf-e-raaz' ) ); ?>
		</form>
	</div>
	<?php
}

function zer_run_demo_import() {
	if ( ! class_exists( 'WooCommerce' ) ) {
		return;
	}

	$pages = array(
		'about-us'  => array( 'title' => 'About Us', 'content' => '<p>Zulf e Raaz is a premium Ayurvedic hair care brand dedicated to transforming weak, damaged hair into strong, healthy locks using natural ingredients.</p>' ),
		'contact'   => array( 'title' => 'Contact', 'content' => '<p>Email: support@zulferaaz.com<br>Phone: +92 300 1234567<br>WhatsApp: Available 24/7</p>' ),
		'wishlist'  => array( 'title' => 'Wishlist', 'content' => '[zer_wishlist]' ),
		'compare'   => array( 'title' => 'Compare Products', 'content' => '[zer_compare]' ),
	);

	foreach ( $pages as $slug => $page ) {
		if ( ! get_page_by_path( $slug ) ) {
			wp_insert_post( array(
				'post_title'   => $page['title'],
				'post_name'    => $slug,
				'post_content' => $page['content'],
				'post_status'  => 'publish',
				'post_type'    => 'page',
			) );
		}
	}

	$categories = array(
		'hair-oils'    => 'Hair Oils',
		'shampoos'     => 'Shampoos',
		'serums'       => 'Serums',
		'combs'        => 'Combs',
		'accessories'  => 'Accessories',
		'herbal-oils'  => 'Herbal Hair Oils',
		'conditioners' => 'Conditioners',
		'hair-masks'   => 'Hair Masks',
	);

	$cat_ids = array();
	foreach ( $categories as $slug => $name ) {
		$term = term_exists( $slug, 'product_cat' );
		if ( ! $term ) {
			$term = wp_insert_term( $name, 'product_cat', array( 'slug' => $slug ) );
		}
		$cat_ids[ $slug ] = is_array( $term ) ? $term['term_id'] : $term;
	}

	$products = array(
		array(
			'name'        => 'Herbal Hair Growth Oil',
			'price'       => '590',
			'sale'        => '490',
			'category'    => 'hair-oils',
			'description' => 'Premium Ayurvedic hair growth oil with Amla, Rosemary, and Black Seed Oil. Reduces hair fall and promotes new growth.',
			'featured'    => true,
		),
		array(
			'name'        => 'Hair Repair Shampoo',
			'price'       => '590',
			'category'    => 'shampoos',
			'description' => 'Sulfate-free shampoo that repairs damaged hair while gently cleansing the scalp.',
		),
		array(
			'name'        => 'Hair Growth Serum',
			'price'       => '790',
			'sale'        => '690',
			'category'    => 'serums',
			'description' => 'Concentrated serum with biotin and natural extracts for visible hair growth results.',
		),
		array(
			'name'        => 'Silicone Scalp Massager',
			'price'       => '290',
			'category'    => 'accessories',
			'description' => 'Ergonomic scalp massager that enhances oil absorption and stimulates blood flow.',
		),
		array(
			'name'        => 'Sandalwood Hair Comb',
			'price'       => '260',
			'category'    => 'combs',
			'description' => 'Handcrafted sandalwood comb that reduces static and distributes natural oils.',
		),
		array(
			'name'        => 'Deep Nourish Hair Mask',
			'price'       => '690',
			'category'    => 'hair-masks',
			'description' => 'Weekly treatment mask with Argan Oil and Aloe Vera for intense hydration.',
		),
		array(
			'name'        => 'Herbal Conditioner',
			'price'       => '550',
			'category'    => 'conditioners',
			'description' => 'Lightweight conditioner that detangles and adds shine without weighing hair down.',
		),
		array(
			'name'        => 'Bundle Deal - 20% Off',
			'price'       => '2400',
			'sale'        => '1180',
			'category'    => 'hair-oils',
			'description' => 'Complete hair care bundle: Hair Growth Oil + Repair Shampoo at 20% off.',
		),
	);

	foreach ( $products as $product_data ) {
		$existing = get_page_by_title( $product_data['name'], OBJECT, 'product' );
		if ( $existing ) {
			continue;
		}

		$product = new WC_Product_Simple();
		$product->set_name( $product_data['name'] );
		$product->set_regular_price( $product_data['price'] );
		if ( isset( $product_data['sale'] ) ) {
			$product->set_sale_price( $product_data['sale'] );
		}
		$product->set_description( $product_data['description'] );
		$product->set_short_description( wp_trim_words( $product_data['description'], 20 ) );
		$product->set_status( 'publish' );
		$product->set_catalog_visibility( 'visible' );
		$product->set_stock_status( 'instock' );

		$product_id = $product->save();

		if ( isset( $cat_ids[ $product_data['category'] ] ) ) {
			wp_set_object_terms( $product_id, array( (int) $cat_ids[ $product_data['category'] ] ), 'product_cat' );
		}

		if ( ! empty( $product_data['featured'] ) ) {
			update_option( 'zer_theme_options', array_merge(
				get_option( 'zer_theme_options', array() ),
				array( 'featured_product_id' => $product_id )
			) );
		}
	}

	$shop_page_id = wc_get_page_id( 'shop' );
	if ( $shop_page_id ) {
		update_option( 'show_on_front', 'page' );
		$front = get_page_by_path( 'home' );
		if ( ! $front ) {
			$front_id = wp_insert_post( array(
				'post_title'  => 'Home',
				'post_name'   => 'home',
				'post_status' => 'publish',
				'post_type'   => 'page',
			) );
			update_option( 'page_on_front', $front_id );
		}
	}

	update_option( 'zer_demo_imported', true );
}

function zer_wishlist_shortcode() {
	$wishlist = zer_get_wishlist();
	if ( empty( $wishlist ) ) {
		return '<p class="zer-empty-wishlist">' . esc_html__( 'Your wishlist is empty.', 'zulf-e-raaz' ) . '</p>';
	}

	ob_start();
	echo '<div class="zer-wishlist-grid products">';
	foreach ( $wishlist as $id ) {
		$post = get_post( $id );
		if ( $post ) {
			setup_postdata( $post );
			wc_get_template_part( 'content', 'product' );
		}
	}
	wp_reset_postdata();
	echo '</div>';
	return ob_get_clean();
}
add_shortcode( 'zer_wishlist', 'zer_wishlist_shortcode' );

function zer_compare_shortcode() {
	return '<div id="zer-compare-table" class="zer-compare-table"><p>' . esc_html__( 'Add products to compare from the shop.', 'zulf-e-raaz' ) . '</p></div>';
}
add_shortcode( 'zer_compare', 'zer_compare_shortcode' );

function zer_create_coupon() {
	if ( get_option( 'zer_welcome_coupon_created' ) ) {
		return;
	}

	$coupon = new WC_Coupon();
	$coupon->set_code( 'WELCOME10' );
	$coupon->set_discount_type( 'percent' );
	$coupon->set_amount( 10 );
	$coupon->set_individual_use( true );
	$coupon->set_usage_limit( 1000 );
	$coupon->save();

	update_option( 'zer_welcome_coupon_created', true );
}
add_action( 'after_switch_theme', 'zer_create_coupon' );
