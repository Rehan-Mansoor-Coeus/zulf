<?php
$headline = zer_get_option( 'hero_headline', 'Natural Hair Care That Actually Works' );
$desc     = zer_get_option( 'hero_description', 'Premium Ayurvedic formulas trusted by 10,000+ customers across Pakistan.' );
$shop_url = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/shop/' );
$hero_img = zer_get_option( 'hero_image', ZER_URI . '/assets/images/demo/hero.jpg' );
?>
<section class="sh-hero" id="zer-hero">
	<div class="sh-hero-media">
		<img src="<?php echo esc_url( $hero_img ); ?>" alt="<?php echo esc_attr( $headline ); ?>" class="sh-hero-img" loading="eager" fetchpriority="high">
	</div>
	<div class="sh-hero-content">
		<p class="sh-hero-eyebrow" lang="ur" dir="rtl"><?php echo esc_html( zer_brand_name_ur() ); ?></p>
		<h1 class="sh-hero-title"><?php echo esc_html( $headline ); ?></h1>
		<p class="sh-hero-desc"><?php echo esc_html( $desc ); ?></p>
		<div class="sh-hero-actions">
			<a href="<?php echo esc_url( $shop_url ); ?>" class="sh-btn sh-btn-primary"><?php esc_html_e( 'Shop All Products', 'zulf-e-raaz' ); ?></a>
			<a href="#sh-videos" class="sh-btn sh-btn-secondary"><?php esc_html_e( 'Watch Results', 'zulf-e-raaz' ); ?></a>
		</div>
	</div>
</section>
