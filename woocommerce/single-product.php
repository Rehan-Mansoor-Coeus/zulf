<?php
/**
 * Single Product Template
 *
 * @package Zulf_e_Raaz
 */

defined( 'ABSPATH' ) || exit;

get_header( 'shop' );
?>

<main id="main" class="zer-main zer-product-page">
	<div class="zer-container">
		<?php while ( have_posts() ) : the_post(); ?>
			<?php wc_get_template_part( 'content', 'single-product' ); ?>
		<?php endwhile; ?>
	</div>
</main>

<?php get_footer( 'shop' ); ?>
