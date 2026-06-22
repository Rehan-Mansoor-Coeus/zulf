<?php
/**
 * Instagram-style gallery — images from zulferaaz.shop
 *
 * @package Zulf_e_Raaz
 */

$instagram = zer_get_option( 'social_instagram', 'https://www.instagram.com/zulferaaz.shop' );

$images = array(
	array( 'file' => 'insta-1.png', 'alt' => 'Hair Repair Shampoo' ),
	array( 'file' => 'insta-2.png', 'alt' => 'Herbal Hair Growth Oil' ),
	array( 'file' => 'insta-3.jpg', 'alt' => 'Silicone Scalp Massager' ),
	array( 'file' => 'insta-4.jpg', 'alt' => 'Sandalwood Hair Combs' ),
	array( 'file' => 'insta-5.jpg', 'alt' => 'Mini Hair Straightener' ),
	array( 'file' => 'insta-6.jpg', 'alt' => 'Laser Therapy Hair Comb' ),
	array( 'file' => 'insta-7.jpg', 'alt' => 'Silk Hair Protection Cap' ),
	array( 'file' => 'insta-8.png', 'alt' => 'Derma Roller for Hair' ),
);

$base_uri = ZER_URI . '/assets/images/scraped/';
?>
<section class="sh-instagram" id="zer-instagram">
	<div class="zer-container">
		<div class="sh-section-head sh-section-head--center">
			<span class="sh-section-label">@zulferaaz.shop</span>
			<h2><?php esc_html_e( 'Follow Our Journey', 'zulf-e-raaz' ); ?></h2>
			<p><?php esc_html_e( 'Daily hair care tips, customer results, and behind-the-scenes from Zulf e Raaz.', 'zulf-e-raaz' ); ?></p>
		</div>
	</div>
	<div class="sh-instagram-track-wrap">
		<div class="sh-instagram-track" aria-label="<?php esc_attr_e( 'Instagram photo gallery', 'zulf-e-raaz' ); ?>">
			<?php foreach ( array_merge( $images, $images ) as $i => $img ) : ?>
				<a
					href="<?php echo esc_url( $instagram ); ?>"
					class="sh-instagram-card"
					target="_blank"
					rel="noopener noreferrer"
					aria-label="<?php echo esc_attr( sprintf( __( 'View on Instagram — %s', 'zulf-e-raaz' ), $img['alt'] ) ); ?>"
				>
					<img
						src="<?php echo esc_url( $base_uri . $img['file'] ); ?>"
						alt="<?php echo esc_attr( $img['alt'] ); ?>"
						class="sh-instagram-img"
						loading="<?php echo 0 === $i ? 'eager' : 'lazy'; ?>"
						width="600"
						height="600"
					>
					<span class="sh-instagram-hover">
						<svg width="28" height="28" viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="2" y="2" width="20" height="20" rx="5" stroke="currentColor" stroke-width="2"/><circle cx="12" cy="12" r="4" stroke="currentColor" stroke-width="2"/><circle cx="17.5" cy="6.5" r="1.5" fill="currentColor"/></svg>
					</span>
				</a>
			<?php endforeach; ?>
		</div>
	</div>
	<div class="zer-container sh-instagram-cta">
		<a href="<?php echo esc_url( $instagram ); ?>" class="sh-btn sh-btn-outline-dark" target="_blank" rel="noopener noreferrer">
			<?php esc_html_e( 'Follow on Instagram', 'zulf-e-raaz' ); ?>
		</a>
	</div>
</section>
