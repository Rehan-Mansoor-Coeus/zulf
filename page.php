<?php
/**
 * Page Template
 *
 * @package Zulf_e_Raaz
 */

get_header();
?>

<main id="main" class="zer-main<?php echo ( function_exists( 'is_cart' ) && ( is_cart() || is_checkout() ) ) ? ' zer-checkout-flow' : ''; ?>">
	<div class="zer-container zer-page-content">
		<?php while ( have_posts() ) : the_post(); ?>
			<article <?php post_class(); ?>>
				<h1 class="zer-page-title"><?php the_title(); ?></h1>
				<div class="zer-entry-content">
					<?php the_content(); ?>
				</div>
			</article>
		<?php endwhile; ?>
	</div>
</main>

<?php get_footer(); ?>
