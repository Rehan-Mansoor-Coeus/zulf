<?php
$mailchimp = zer_get_option( 'mailchimp_url' );
$text      = zer_get_option( 'newsletter_text', 'Subscribe for beauty tips, exclusive offers, and hair care secrets.' );
?>
<section class="zer-newsletter" id="zer-newsletter">
	<div class="zer-container">
		<div class="zer-newsletter-inner">
			<div class="zer-newsletter-content">
				<span class="zer-section-label"><?php esc_html_e( 'Beauty Tips', 'zulf-e-raaz' ); ?></span>
				<h2><?php esc_html_e( 'Join Our Hair Care Community', 'zulf-e-raaz' ); ?></h2>
				<p><?php echo esc_html( $text ); ?></p>
			</div>
			<form class="zer-newsletter-form" action="<?php echo esc_url( $mailchimp ?: '#' ); ?>" method="post" target="_blank" id="zer-newsletter-form">
				<div class="zer-newsletter-input-group">
					<input type="email" name="EMAIL" placeholder="<?php esc_attr_e( 'Enter your email address', 'zulf-e-raaz' ); ?>" required aria-label="<?php esc_attr_e( 'Email address', 'zulf-e-raaz' ); ?>">
					<button type="submit" class="zer-btn zer-btn-primary"><?php esc_html_e( 'Subscribe', 'zulf-e-raaz' ); ?></button>
				</div>
				<p class="zer-newsletter-note"><?php esc_html_e( 'Get 10% off your first order. Unsubscribe anytime.', 'zulf-e-raaz' ); ?></p>
			</form>
		</div>
	</div>
</section>
