<?php if ( ! class_exists( 'WooCommerce' ) ) return; ?>
<section class="zer-product-collection" id="zer-shop">
	<div class="zer-container">
		<div class="zer-section-header zer-text-center">
			<span class="zer-section-label"><?php esc_html_e( 'Shop Collection', 'zulf-e-raaz' ); ?></span>
			<h2><?php esc_html_e( 'Discover Our Products', 'zulf-e-raaz' ); ?></h2>
		</div>
		<div class="zer-collection-filters" id="zer-collection-filters">
			<button class="zer-filter-btn active" data-category="all"><?php esc_html_e( 'All', 'zulf-e-raaz' ); ?></button>
			<button class="zer-filter-btn" data-category="hair-oils"><?php esc_html_e( 'Hair Oils', 'zulf-e-raaz' ); ?></button>
			<button class="zer-filter-btn" data-category="shampoos"><?php esc_html_e( 'Shampoos', 'zulf-e-raaz' ); ?></button>
			<button class="zer-filter-btn" data-category="serums"><?php esc_html_e( 'Serums', 'zulf-e-raaz' ); ?></button>
			<button class="zer-filter-btn" data-category="combs"><?php esc_html_e( 'Combs', 'zulf-e-raaz' ); ?></button>
			<button class="zer-filter-btn" data-category="accessories"><?php esc_html_e( 'Accessories', 'zulf-e-raaz' ); ?></button>
		</div>
		<ul class="zer-collection-grid products zer-products-grid" id="zer-collection-grid">
			<?php
			$products = wc_get_products( array( 'limit' => 8, 'status' => 'publish', 'orderby' => 'popularity' ) );
			foreach ( $products as $product ) {
				$post = get_post( $product->get_id() );
				setup_postdata( $post );
				wc_get_template_part( 'content', 'product' );
			}
			wp_reset_postdata();
			?>
		</ul>
		<div class="zer-collection-loading" id="zer-collection-loading" hidden>
			<span class="zer-spinner"></span>
		</div>
		<div class="zer-text-center zer-mt-lg">
			<a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>" class="zer-btn zer-btn-outline zer-btn-lg"><?php esc_html_e( 'View All Products', 'zulf-e-raaz' ); ?></a>
		</div>
	</div>
</section>
