<?php
$headline    = zer_get_option( 'hero_headline', 'Transform Weak Hair Into Strong, Healthy Hair Naturally' );
$description = zer_get_option( 'hero_description', 'Premium Ayurvedic hair oils crafted with natural ingredients for visible results in weeks.' );
$cta_primary = zer_get_option( 'hero_cta_primary', 'Shop Now' );
$cta_link    = zer_get_option( 'hero_cta_primary_link', '/shop/' );
$cta_secondary = zer_get_option( 'hero_cta_secondary', 'Learn More' );
$hero_image  = zer_get_option( 'hero_image' );
$shop_url    = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/shop/' );
?>
<section class="zer-hero" id="zer-hero">
	<div class="zer-container zer-hero-inner">
		<div class="zer-hero-content">
			<span class="zer-hero-badge"><?php esc_html_e( 'Premium Ayurvedic Hair Care', 'zulf-e-raaz' ); ?></span>
			<h1 class="zer-hero-title"><?php echo esc_html( $headline ); ?></h1>
			<p class="zer-hero-desc"><?php echo esc_html( $description ); ?></p>
			<div class="zer-hero-actions">
				<a href="<?php echo esc_url( $cta_link ?: $shop_url ); ?>" class="zer-btn zer-btn-primary zer-btn-lg"><?php echo esc_html( $cta_primary ); ?></a>
				<a href="#zer-ingredients" class="zer-btn zer-btn-outline zer-btn-lg"><?php echo esc_html( $cta_secondary ); ?></a>
			</div>
			<div class="zer-hero-stats">
				<div class="zer-hero-stat">
					<strong>10,000+</strong>
					<span><?php esc_html_e( 'Happy Customers', 'zulf-e-raaz' ); ?></span>
				</div>
				<div class="zer-hero-stat">
					<strong>4.9★</strong>
					<span><?php esc_html_e( 'Average Rating', 'zulf-e-raaz' ); ?></span>
				</div>
				<div class="zer-hero-stat">
					<strong>100%</strong>
					<span><?php esc_html_e( 'Natural Ingredients', 'zulf-e-raaz' ); ?></span>
				</div>
			</div>
		</div>
		<div class="zer-hero-visual">
			<?php if ( $hero_image ) : ?>
				<img src="<?php echo esc_url( $hero_image ); ?>" alt="<?php echo esc_attr( $headline ); ?>" class="zer-hero-image" width="600" height="700" loading="eager">
			<?php else : ?>
				<div class="zer-hero-placeholder">
					<div class="zer-hero-product-card">
						<div class="zer-hero-product-bottle"></div>
						<span class="zer-hero-product-label"><?php esc_html_e( 'Herbal Hair Growth Oil', 'zulf-e-raaz' ); ?></span>
					</div>
				</div>
			<?php endif; ?>
			<div class="zer-hero-float zer-hero-float-1">
				<?php echo zer_svg_icon( 'leaf' ); ?>
				<span><?php esc_html_e( '100% Natural', 'zulf-e-raaz' ); ?></span>
			</div>
			<div class="zer-hero-float zer-hero-float-2">
				<?php echo zer_svg_icon( 'shield' ); ?>
				<span><?php esc_html_e( 'Dermatologically Tested', 'zulf-e-raaz' ); ?></span>
			</div>
		</div>
	</div>
</section>
