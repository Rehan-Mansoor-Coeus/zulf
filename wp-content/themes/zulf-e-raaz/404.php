<?php
/**
 * 404 Template
 *
 * @package Zulf_e_Raaz
 */

get_header();
?>

<main id="main" class="zer-main">
	<div class="zer-container zer-404">
		<h1>404</h1>
		<p><?php esc_html_e( 'The page you are looking for cannot be found.', 'zulf-e-raaz' ); ?></p>
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="zer-btn zer-btn-primary"><?php esc_html_e( 'Back to Home', 'zulf-e-raaz' ); ?></a>
	</div>
</main>

<?php get_footer(); ?>
