<?php
/**
 * YouTube video carousel — portrait style like zulferaaz.shop
 *
 * @package Zulf_e_Raaz
 */

$videos = array(
	array( 'id' => 'FzahiGLp8d0', 'title' => __( 'Real Customer Results', 'zulf-e-raaz' ) ),
	array( 'id' => 'U0lRUMxCw9g', 'title' => __( 'Hair Growth Journey', 'zulf-e-raaz' ) ),
	array( 'id' => 'iSOctS_1qyg', 'title' => __( 'How To Use Our Products', 'zulf-e-raaz' ) ),
	array( 'id' => '7PBOipHAwNw', 'title' => __( 'Complete Hair Routine', 'zulf-e-raaz' ) ),
);

$embed_params = 'autoplay=1&mute=1&controls=1&rel=0&modestbranding=1&playsinline=1';
?>
<section class="sh-videos" id="sh-videos">
	<div class="zer-container">
		<div class="sh-section-head sh-section-head--center">
			<p class="sh-videos-eyebrow"><?php esc_html_e( 'With 20,000+ Customers using our Products', 'zulf-e-raaz' ); ?></p>
			<h2><?php esc_html_e( 'See Zulf e Raaz In Action', 'zulf-e-raaz' ); ?></h2>
		</div>
	</div>

	<div class="sh-youtube-carousel">
		<button type="button" class="sh-youtube-arrow sh-youtube-arrow--prev" data-sh-video-scroll="prev" aria-label="<?php esc_attr_e( 'Previous videos', 'zulf-e-raaz' ); ?>">
			<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m15 18-6-6 6-6"/></svg>
		</button>

		<div class="sh-youtube-track-wrap">
			<div class="sh-youtube-track" id="sh-youtube-track">
				<?php foreach ( $videos as $i => $video ) : ?>
					<?php
					$vid_id = $video['id'];
					$loop   = $embed_params . '&loop=1&playlist=' . rawurlencode( $vid_id );
					$embed  = 'https://www.youtube.com/embed/' . rawurlencode( $vid_id ) . '?' . $loop;
					?>
					<div class="sh-youtube-slide">
						<div class="sh-youtube-frame">
							<iframe
								class="sh-youtube-player"
								src="<?php echo esc_url( $embed ); ?>"
								title="<?php echo esc_attr( $video['title'] ); ?>"
								allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
								allowfullscreen
								loading="<?php echo 0 === $i ? 'eager' : 'lazy'; ?>"
							></iframe>
						</div>
						<h3 class="sh-youtube-title"><?php echo esc_html( $video['title'] ); ?></h3>
					</div>
				<?php endforeach; ?>
			</div>
		</div>

		<button type="button" class="sh-youtube-arrow sh-youtube-arrow--next" data-sh-video-scroll="next" aria-label="<?php esc_attr_e( 'Next videos', 'zulf-e-raaz' ); ?>">
			<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m9 18 6-6-6-6"/></svg>
		</button>
	</div>

	<p class="sh-youtube-scroll-hint"><?php esc_html_e( 'Scroll to view more', 'zulf-e-raaz' ); ?> ›</p>
</section>
