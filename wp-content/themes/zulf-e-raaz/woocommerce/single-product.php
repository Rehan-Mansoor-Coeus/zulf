<?php
/**
 * Single Product Template
 *
 * @package Zulf_e_Raaz
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<main id="main" class="zer-main zer-product-page">
	<div class="zer-container zer-product-page-inner">
		<?php while ( have_posts() ) : the_post(); ?>
			<?php wc_get_template_part( 'content', 'single-product' ); ?>
		<?php endwhile; ?>
	</div>

	<?php get_template_part( 'template-parts/sections/reviews' ); ?>
	<?php get_template_part( 'template-parts/sections/instagram' ); ?>
</main>

<?php get_footer(); ?>
