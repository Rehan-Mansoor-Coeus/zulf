<?php
/**
 * Front Page Template
 *
 * @package Zulf_e_Raaz
 */

get_header();
?>

<main id="main" class="zer-main">

	<?php get_template_part( 'template-parts/sections/hero' ); ?>
	<?php get_template_part( 'template-parts/sections/trust-badges' ); ?>
	<?php get_template_part( 'template-parts/sections/bestseller' ); ?>
	<?php get_template_part( 'template-parts/sections/benefits' ); ?>
	<?php get_template_part( 'template-parts/sections/ingredients' ); ?>
	<?php get_template_part( 'template-parts/sections/before-after' ); ?>
	<?php get_template_part( 'template-parts/sections/how-it-works' ); ?>
	<?php get_template_part( 'template-parts/sections/product-collection' ); ?>
	<?php get_template_part( 'template-parts/sections/video-testimonials' ); ?>
	<?php get_template_part( 'template-parts/sections/reviews' ); ?>
	<?php get_template_part( 'template-parts/sections/faq' ); ?>
	<?php get_template_part( 'template-parts/sections/instagram' ); ?>
	<?php // get_template_part( 'template-parts/sections/newsletter' ); ?>

</main>

<?php get_footer(); ?>
