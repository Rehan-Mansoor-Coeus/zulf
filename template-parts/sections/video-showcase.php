<?php
/**
 * YouTube video gallery — scraped from zulferaaz.shop
 *
 * @package Zulf_e_Raaz
 */

$videos = array(
	array(
		'id'       => 'FzahiGLp8d0',
		'title'    => __( 'Real Customer Results', 'zulf-e-raaz' ),
		'featured' => true,
	),
	array(
		'id'       => 'U0lRUMxCw9g',
		'title'    => __( 'Hair Growth Journey', 'zulf-e-raaz' ),
		'featured' => false,
	),
	array(
		'id'       => 'iSOctS_1qyg',
		'title'    => __( 'How To Use Our Products', 'zulf-e-raaz' ),
		'featured' => false,
	),
	array(
		'id'       => '7PBOipHAwNw',
		'title'    => __( 'Complete Hair Routine', 'zulf-e-raaz' ),
		'featured' => false,
	),
);

$embed_params = 'autoplay=1&mute=1&controls=1&rel=0&modestbranding=1&playsinline=1';
?>
<section class="sh-videos" id="sh-videos">
	<div class="zer-container">
		<div class="sh-section-head">
			<span class="sh-section-label"><?php esc_html_e( 'Watch & Learn', 'zulf-e-raaz' ); ?></span>
			<h2><?php esc_html_e( 'See Zulf e Raaz In Action', 'zulf-e-raaz' ); ?></h2>
			<p><?php esc_html_e( 'Real reviews and tutorials from our customers across Pakistan.', 'zulf-e-raaz' ); ?></p>
		</div>
	</div>
	<div class="sh-youtube-grid">
		<?php foreach ( $videos as $video ) : ?>
			<?php
			$vid_id   = $video['id'];
			$loop     = $embed_params . '&loop=1&playlist=' . rawurlencode( $vid_id );
			$embed    = 'https://www.youtube.com/embed/' . rawurlencode( $vid_id ) . '?' . $loop;
			$featured = ! empty( $video['featured'] );
			?>
			<div class="sh-youtube-item<?php echo $featured ? ' sh-youtube-item--featured' : ''; ?>">
				<div class="sh-youtube-frame">
					<iframe
						class="sh-youtube-player"
						src="<?php echo esc_url( $embed ); ?>"
						title="<?php echo esc_attr( $video['title'] ); ?>"
						allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
						allowfullscreen
						loading="<?php echo $featured ? 'eager' : 'lazy'; ?>"
					></iframe>
				</div>
				<h3 class="sh-youtube-title"><?php echo esc_html( $video['title'] ); ?></h3>
			</div>
		<?php endforeach; ?>
	</div>
</section>
