<?php
$instagram = zer_get_option( 'social_instagram', 'https://www.instagram.com/zulferaaz.shop' );
?>
<section class="zer-instagram" id="zer-instagram">
	<div class="zer-container">
		<div class="zer-section-header zer-text-center">
			<span class="zer-section-label">@zulferaaz.shop</span>
			<h2><?php esc_html_e( 'Follow Our Journey', 'zulf-e-raaz' ); ?></h2>
		</div>
		<div class="zer-instagram-grid">
			<?php for ( $i = 1; $i <= 6; $i++ ) : ?>
				<a href="<?php echo esc_url( $instagram ); ?>" class="zer-instagram-item" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr( sprintf( __( 'Instagram photo %d', 'zulf-e-raaz' ), $i ) ); ?>">
					<div class="zer-instagram-placeholder" style="--hue: <?php echo esc_attr( $i * 30 ); ?>"></div>
					<span class="zer-instagram-overlay">Instagram</span>
				</a>
			<?php endfor; ?>
		</div>
		<div class="zer-text-center zer-mt-md">
			<a href="<?php echo esc_url( $instagram ); ?>" class="zer-btn zer-btn-outline" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Follow on Instagram', 'zulf-e-raaz' ); ?></a>
		</div>
	</div>
</section>
