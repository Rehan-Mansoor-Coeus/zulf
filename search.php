<?php
/**
 * Search Results Template
 *
 * @package Zulf_e_Raaz
 */

get_header();
?>

<main id="main" class="zer-main">
	<div class="zer-container">
		<h1 class="zer-page-title">
			<?php printf( esc_html__( 'Search Results for: %s', 'zulf-e-raaz' ), get_search_query() ); ?>
		</h1>
		<?php if ( have_posts() ) : ?>
			<ul class="zer-products-grid products">
				<?php while ( have_posts() ) : the_post(); ?>
					<?php wc_get_template_part( 'content', 'product' ); ?>
				<?php endwhile; ?>
			</ul>
			<?php the_posts_pagination(); ?>
		<?php else : ?>
			<p><?php esc_html_e( 'No products found. Try a different search term.', 'zulf-e-raaz' ); ?></p>
		<?php endif; ?>
	</div>
</main>

<?php get_footer(); ?>
