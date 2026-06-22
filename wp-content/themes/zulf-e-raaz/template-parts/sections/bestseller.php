<?php
if ( ! class_exists( 'WooCommerce' ) ) {
	return;
}

$product_id = zer_get_option( 'featured_product_id' );
$product    = $product_id ? wc_get_product( $product_id ) : null;

if ( ! $product ) {
	$products = wc_get_products( array( 'limit' => 1, 'orderby' => 'popularity' ) );
	$product  = ! empty( $products ) ? $products[0] : null;
}

if ( ! $product ) {
	return;
}
?>
<section class="zer-bestseller" id="zer-bestseller">
	<div class="zer-container">
		<div class="zer-section-header">
			<span class="zer-section-label"><?php esc_html_e( 'Best Seller', 'zulf-e-raaz' ); ?></span>
			<h2><?php esc_html_e( 'Our Most Loved Product', 'zulf-e-raaz' ); ?></h2>
		</div>
		<div class="zer-bestseller-grid">
			<div class="zer-bestseller-gallery">
				<?php
				$image_id = $product->get_image_id();
				if ( $image_id ) {
					echo wp_get_attachment_image( $image_id, 'zer-product', false, array( 'class' => 'zer-bestseller-main-img' ) );
				} else {
					echo wc_placeholder_img( 'zer-product' );
				}
				?>
				<?php if ( $product->is_on_sale() ) :
					$regular = (float) $product->get_regular_price();
					$sale    = (float) $product->get_sale_price();
					if ( $regular > 0 ) :
						$percent = round( ( ( $regular - $sale ) / $regular ) * 100 );
				?>
					<span class="zer-discount-badge">-<?php echo esc_html( $percent ); ?>%</span>
				<?php endif; endif; ?>
			</div>
			<div class="zer-bestseller-info">
				<h3><?php echo esc_html( $product->get_name() ); ?></h3>
				<?php if ( $product->get_average_rating() > 0 ) : ?>
					<div class="zer-product-rating">
						<?php echo wc_get_rating_html( $product->get_average_rating() ); ?>
						<span>(<?php echo esc_html( $product->get_review_count() ); ?> <?php esc_html_e( 'reviews', 'zulf-e-raaz' ); ?>)</span>
					</div>
				<?php endif; ?>
				<div class="zer-bestseller-price">
					<?php echo wp_kses_post( $product->get_price_html() ); ?>
				</div>
				<p><?php echo esc_html( wp_trim_words( $product->get_short_description(), 30 ) ); ?></p>
				<ul class="zer-bestseller-features">
					<li><?php esc_html_e( 'Reduces hair fall in 4 weeks', 'zulf-e-raaz' ); ?></li>
					<li><?php esc_html_e( '100% natural Ayurvedic formula', 'zulf-e-raaz' ); ?></li>
					<li><?php esc_html_e( 'Rs. 250 delivery nationwide', 'zulf-e-raaz' ); ?></li>
				</ul>
				<div class="zer-bestseller-actions">
					<?php if ( $product->is_in_stock() ) : ?>
						<a href="<?php echo esc_url( $product->add_to_cart_url() ); ?>" class="zer-btn zer-btn-primary zer-add-to-cart" data-product-id="<?php echo esc_attr( $product->get_id() ); ?>">
							<?php esc_html_e( 'Add to Cart', 'zulf-e-raaz' ); ?>
						</a>
						<button type="button" class="zer-btn zer-btn-secondary zer-buy-now" data-product-id="<?php echo esc_attr( $product->get_id() ); ?>">
							<?php esc_html_e( 'Buy Now', 'zulf-e-raaz' ); ?>
						</button>
					<?php endif; ?>
					<a href="<?php echo esc_url( $product->get_permalink() ); ?>" class="zer-btn zer-btn-outline"><?php esc_html_e( 'View Details', 'zulf-e-raaz' ); ?></a>
				</div>
			</div>
		</div>
	</div>
</section>
