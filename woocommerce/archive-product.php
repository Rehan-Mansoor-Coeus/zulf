<?php
/**
 * Shop Archive Template
 *
 * @package Zulf_e_Raaz
 */

defined( 'ABSPATH' ) || exit;

get_header( 'shop' );
?>

<main id="main" class="zer-main zer-shop-page">
	<div class="zer-container">
		<header class="zer-shop-header">
			<?php if ( apply_filters( 'woocommerce_show_page_title', true ) ) : ?>
				<h1 class="zer-shop-title"><?php woocommerce_page_title(); ?></h1>
			<?php endif; ?>
			<?php do_action( 'woocommerce_archive_description' ); ?>
		</header>

		<div class="zer-shop-toolbar">
			<div class="zer-shop-filters" id="zer-shop-filters">
				<button class="zer-filter-btn active" data-category="all"><?php esc_html_e( 'All', 'zulf-e-raaz' ); ?></button>
				<button class="zer-filter-btn" data-category="hair-oils"><?php esc_html_e( 'Hair Oils', 'zulf-e-raaz' ); ?></button>
				<button class="zer-filter-btn" data-category="shampoos"><?php esc_html_e( 'Shampoos', 'zulf-e-raaz' ); ?></button>
				<button class="zer-filter-btn" data-category="serums"><?php esc_html_e( 'Serums', 'zulf-e-raaz' ); ?></button>
				<button class="zer-filter-btn" data-category="combs"><?php esc_html_e( 'Combs', 'zulf-e-raaz' ); ?></button>
				<button class="zer-filter-btn" data-category="accessories"><?php esc_html_e( 'Accessories', 'zulf-e-raaz' ); ?></button>
			</div>
			<?php woocommerce_catalog_ordering(); ?>
		</div>

		<?php if ( woocommerce_product_loop() ) : ?>
			<?php woocommerce_product_loop_start(); ?>
			<?php while ( have_posts() ) : the_post(); ?>
				<?php wc_get_template_part( 'content', 'product' ); ?>
			<?php endwhile; ?>
			<?php woocommerce_product_loop_end(); ?>
			<?php woocommerce_pagination(); ?>
		<?php else : ?>
			<?php do_action( 'woocommerce_no_products_found' ); ?>
		<?php endif; ?>
	</div>
</main>

<?php get_footer( 'shop' ); ?>
