<?php
if ( ! class_exists( 'WooCommerce' ) ) {
	return;
}
$shop_url = wc_get_page_permalink( 'shop' );
?>
<section class="sh-collection" id="zer-shop">
	<div class="zer-container">
		<div class="sh-section-head sh-section-head--center">
			<h2><?php esc_html_e( 'Shop By Collection', 'zulf-e-raaz' ); ?></h2>
			<p><?php esc_html_e( 'Handpicked bestsellers for your hair care routine', 'zulf-e-raaz' ); ?></p>
		</div>
		<ul class="sh-product-grid products" id="zer-collection-grid">
			<?php
			$products = wc_get_products( array(
				'limit'   => 8,
				'status'  => 'publish',
				'orderby' => 'popularity',
			) );
			foreach ( $products as $product ) {
				$post = get_post( $product->get_id() );
				setup_postdata( $post );
				wc_get_template_part( 'content', 'product' );
			}
			wp_reset_postdata();
			?>
		</ul>
		<div class="sh-collection-footer">
			<a href="<?php echo esc_url( $shop_url ); ?>" class="sh-btn sh-btn-outline"><?php esc_html_e( 'View All Products', 'zulf-e-raaz' ); ?></a>
		</div>
	</div>
</section>

<section class="sh-split-banner">
	<div class="sh-split-banner-media">
		<img src="<?php echo esc_url( ZER_URI . '/assets/images/demo/banner-collection.jpg' ); ?>" alt="<?php esc_attr_e( 'Hair care collection', 'zulf-e-raaz' ); ?>" loading="lazy">
	</div>
	<div class="sh-split-banner-content">
		<h2><?php esc_html_e( 'Ayurvedic Hair Care, Delivered to Your Door', 'zulf-e-raaz' ); ?></h2>
		<p><?php esc_html_e( 'Cash on delivery available. Rs. 250 delivery nationwide. 30-day satisfaction guarantee.', 'zulf-e-raaz' ); ?></p>
		<a href="<?php echo esc_url( $shop_url ); ?>" class="sh-btn sh-btn-primary"><?php esc_html_e( 'Shop Collection', 'zulf-e-raaz' ); ?></a>
	</div>
</section>
