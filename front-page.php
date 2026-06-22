<?php
/**
 * Front Page — Shopify-style layout
 *
 * @package Zulf_e_Raaz
 */

get_header();
?>

<main id="main" class="zer-main sh-home">

	<?php get_template_part( 'template-parts/sections/shopify-hero' ); ?>

	<section class="sh-trust-strip">
		<div class="zer-container sh-trust-inner">
			<span><?php esc_html_e( 'Free Shipping Nationwide', 'zulf-e-raaz' ); ?></span>
			<span><?php esc_html_e( 'Cash On Delivery', 'zulf-e-raaz' ); ?></span>
			<span><?php esc_html_e( '100% Natural Ingredients', 'zulf-e-raaz' ); ?></span>
			<span><?php esc_html_e( '10,000+ Happy Customers', 'zulf-e-raaz' ); ?></span>
		</div>
	</section>

	<?php get_template_part( 'template-parts/sections/shopify-collection' ); ?>
	<?php get_template_part( 'template-parts/sections/video-showcase' ); ?>
	<?php get_template_part( 'template-parts/sections/instagram' ); ?>
	<?php get_template_part( 'template-parts/sections/bestseller' ); ?>
	<?php get_template_part( 'template-parts/sections/reviews' ); ?>
	<?php get_template_part( 'template-parts/sections/faq' ); ?>

</main>

<?php get_footer(); ?>
