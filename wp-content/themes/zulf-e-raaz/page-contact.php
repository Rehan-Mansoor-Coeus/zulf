<?php
/**
 * Contact Page Template
 *
 * @package Zulf_e_Raaz
 */

get_header();

$status = isset( $_GET['contact'] ) ? sanitize_key( wp_unslash( $_GET['contact'] ) ) : '';
$messages = array(
	'sent'    => __( 'Thank you! Your message has been sent. We will reply soon.', 'zulf-e-raaz' ),
	'saved'   => __( 'Thank you! Your message was received. If email delivery is delayed, we will still follow up.', 'zulf-e-raaz' ),
	'invalid' => __( 'Please fill in all required fields with a valid email.', 'zulf-e-raaz' ),
	'error'   => __( 'Something went wrong. Please try again or WhatsApp us directly.', 'zulf-e-raaz' ),
);
?>

<main id="main" class="zer-main zer-contact-page">
	<div class="zer-container">
		<div class="zer-contact-grid">
			<div class="zer-contact-info">
				<h1 class="zer-page-title"><?php esc_html_e( 'Contact Us', 'zulf-e-raaz' ); ?></h1>
				<p><?php esc_html_e( 'Have a question about our products, orders, or delivery? Send us a message and our team will get back to you within 24 hours.', 'zulf-e-raaz' ); ?></p>
				<ul class="zer-contact-details">
					<li><strong><?php esc_html_e( 'Email', 'zulf-e-raaz' ); ?>:</strong> <a href="mailto:zulferaaznaturals@gmail.com">zulferaaznaturals@gmail.com</a></li>
					<li><strong><?php esc_html_e( 'WhatsApp', 'zulf-e-raaz' ); ?>:</strong> <a href="<?php echo esc_url( zer_whatsapp_url() ); ?>" target="_blank" rel="noopener">03286764928</a></li>
					<li><strong><?php esc_html_e( 'Delivery', 'zulf-e-raaz' ); ?>:</strong> <?php esc_html_e( 'Nationwide COD across Pakistan', 'zulf-e-raaz' ); ?></li>
				</ul>
			</div>

			<div class="zer-contact-form-wrap">
				<?php if ( $status && isset( $messages[ $status ] ) ) : ?>
					<div class="zer-contact-notice zer-contact-notice--<?php echo esc_attr( in_array( $status, array( 'sent', 'saved' ), true ) ? 'success' : 'error' ); ?>">
						<?php echo esc_html( $messages[ $status ] ); ?>
					</div>
				<?php endif; ?>

				<form class="zer-contact-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
					<input type="hidden" name="action" value="zer_contact">
					<?php wp_nonce_field( 'zer_contact', 'zer_contact_nonce' ); ?>

					<label class="zer-field">
						<span><?php esc_html_e( 'Your Name', 'zulf-e-raaz' ); ?> *</span>
						<input type="text" name="zer_name" required autocomplete="name">
					</label>
					<label class="zer-field">
						<span><?php esc_html_e( 'Email Address', 'zulf-e-raaz' ); ?> *</span>
						<input type="email" name="zer_email" required autocomplete="email">
					</label>
					<label class="zer-field">
						<span><?php esc_html_e( 'Phone / WhatsApp', 'zulf-e-raaz' ); ?></span>
						<input type="tel" name="zer_phone" autocomplete="tel">
					</label>
					<label class="zer-field">
						<span><?php esc_html_e( 'Message', 'zulf-e-raaz' ); ?> *</span>
						<textarea name="zer_message" rows="5" required></textarea>
					</label>
					<button type="submit" class="zer-btn zer-btn-primary zer-btn-lg zer-btn-block"><?php esc_html_e( 'Send Message', 'zulf-e-raaz' ); ?></button>
				</form>
			</div>
		</div>
	</div>
</main>

<?php get_footer(); ?>
