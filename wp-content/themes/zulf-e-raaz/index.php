<?php
/**
 * Main Index Template
 *
 * @package Zulf_e_Raaz
 */

get_header();
?>

<main id="main" class="zer-main">
	<div class="zer-container">
		<?php if ( have_posts() ) : ?>
			<div class="zer-posts-grid">
				<?php while ( have_posts() ) : the_post(); ?>
					<article <?php post_class( 'zer-post-card' ); ?>>
						<?php if ( has_post_thumbnail() ) : ?>
							<a href="<?php the_permalink(); ?>" class="zer-post-thumb">
								<?php the_post_thumbnail( 'medium_large' ); ?>
							</a>
						<?php endif; ?>
						<div class="zer-post-content">
							<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
							<?php the_excerpt(); ?>
							<a href="<?php the_permalink(); ?>" class="zer-btn zer-btn-outline zer-btn-sm"><?php esc_html_e( 'Read More', 'zulf-e-raaz' ); ?></a>
						</div>
					</article>
				<?php endwhile; ?>
			</div>
			<?php the_posts_pagination(); ?>
		<?php else : ?>
			<p><?php esc_html_e( 'No posts found.', 'zulf-e-raaz' ); ?></p>
		<?php endif; ?>
	</div>
</main>

<?php get_footer(); ?>
