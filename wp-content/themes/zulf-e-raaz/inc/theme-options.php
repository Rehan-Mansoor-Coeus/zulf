<?php
/**
 * Theme Options Admin Panel
 *
 * @package Zulf_e_Raaz
 */

defined( 'ABSPATH' ) || exit;

function zer_add_admin_menu() {
	add_menu_page(
		__( 'Zulf e Raaz Settings', 'zulf-e-raaz' ),
		__( 'Zulf e Raaz', 'zulf-e-raaz' ),
		'manage_options',
		'zer-theme-options',
		'zer_render_options_page',
		'dashicons-admin-customizer',
		59
	);
}
add_action( 'admin_menu', 'zer_add_admin_menu' );

function zer_register_settings() {
	register_setting( 'zer_theme_options_group', 'zer_theme_options', 'zer_sanitize_options' );

	$sections = array(
		'general'      => __( 'General', 'zulf-e-raaz' ),
		'announcement' => __( 'Announcement Bar', 'zulf-e-raaz' ),
		'hero'         => __( 'Hero Banner', 'zulf-e-raaz' ),
		'ingredients'  => __( 'Ingredients', 'zulf-e-raaz' ),
		'testimonials' => __( 'Testimonials', 'zulf-e-raaz' ),
		'social'       => __( 'Social Links', 'zulf-e-raaz' ),
		'whatsapp'     => __( 'WhatsApp', 'zulf-e-raaz' ),
		'footer'       => __( 'Footer', 'zulf-e-raaz' ),
		'marketing'    => __( 'Marketing', 'zulf-e-raaz' ),
		'colors'       => __( 'Brand Colors', 'zulf-e-raaz' ),
	);

	foreach ( $sections as $id => $title ) {
		add_settings_section( 'zer_' . $id, $title, '__return_false', 'zer-theme-options' );
	}
}
add_action( 'admin_init', 'zer_register_settings' );

function zer_sanitize_options( $input ) {
	$output = array();
	if ( ! is_array( $input ) ) {
		return $output;
	}
	foreach ( $input as $key => $value ) {
		if ( strpos( $key, 'color' ) !== false ) {
			$output[ $key ] = sanitize_hex_color( $value );
		} elseif ( in_array( $key, array( 'hero_description', 'footer_text', 'exit_popup_content', 'newsletter_text' ), true ) ) {
			$output[ $key ] = wp_kses_post( $value );
		} elseif ( strpos( $key, 'url' ) !== false || strpos( $key, 'link' ) !== false ) {
			$output[ $key ] = esc_url_raw( $value );
		} else {
			$output[ $key ] = sanitize_text_field( $value );
		}
	}
	return $output;
}

function zer_render_options_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$options = get_option( 'zer_theme_options', array() );
	$get     = function( $key, $default = '' ) use ( $options ) {
		return isset( $options[ $key ] ) ? $options[ $key ] : $default;
	};
	?>
	<div class="wrap zer-admin-wrap">
		<h1><?php esc_html_e( 'Zulf e Raaz Theme Settings', 'zulf-e-raaz' ); ?></h1>
		<form method="post" action="options.php">
			<?php settings_fields( 'zer_theme_options_group' ); ?>

			<div class="zer-admin-tabs">
				<nav class="zer-admin-nav">
					<a href="#general" class="active"><?php esc_html_e( 'General', 'zulf-e-raaz' ); ?></a>
					<a href="#announcement"><?php esc_html_e( 'Announcement', 'zulf-e-raaz' ); ?></a>
					<a href="#hero"><?php esc_html_e( 'Hero', 'zulf-e-raaz' ); ?></a>
					<a href="#ingredients"><?php esc_html_e( 'Ingredients', 'zulf-e-raaz' ); ?></a>
					<a href="#social"><?php esc_html_e( 'Social', 'zulf-e-raaz' ); ?></a>
					<a href="#whatsapp"><?php esc_html_e( 'WhatsApp', 'zulf-e-raaz' ); ?></a>
					<a href="#footer"><?php esc_html_e( 'Footer', 'zulf-e-raaz' ); ?></a>
					<a href="#marketing"><?php esc_html_e( 'Marketing', 'zulf-e-raaz' ); ?></a>
					<a href="#colors"><?php esc_html_e( 'Colors', 'zulf-e-raaz' ); ?></a>
				</nav>

				<div id="general" class="zer-admin-panel active">
					<h2><?php esc_html_e( 'General Settings', 'zulf-e-raaz' ); ?></h2>
					<table class="form-table">
						<tr>
							<th><?php esc_html_e( 'Brand Name (English)', 'zulf-e-raaz' ); ?></th>
							<td><input type="text" name="zer_theme_options[brand_name_en]" value="<?php echo esc_attr( $get( 'brand_name_en', 'Zulf e Raaz' ) ); ?>" class="regular-text"></td>
						</tr>
						<tr>
							<th><?php esc_html_e( 'Brand Name (Urdu)', 'zulf-e-raaz' ); ?></th>
							<td><input type="text" name="zer_theme_options[brand_name_ur]" value="<?php echo esc_attr( $get( 'brand_name_ur', 'ذلفِ راز' ) ); ?>" class="regular-text" dir="rtl"></td>
						</tr>
						<tr>
							<th><?php esc_html_e( 'Tagline (English)', 'zulf-e-raaz' ); ?></th>
							<td><input type="text" name="zer_theme_options[brand_tagline]" value="<?php echo esc_attr( $get( 'brand_tagline', 'Premium Ayurvedic Hair Care' ) ); ?>" class="regular-text"></td>
						</tr>
						<tr>
							<th><?php esc_html_e( 'Tagline (Urdu)', 'zulf-e-raaz' ); ?></th>
							<td><input type="text" name="zer_theme_options[brand_tagline_ur]" value="<?php echo esc_attr( $get( 'brand_tagline_ur', 'پریمیم Ayurvedic بالوں کی دیکھ بھال' ) ); ?>" class="regular-text" dir="rtl"></td>
						</tr>
						<tr>
							<th><?php esc_html_e( 'Featured Product ID', 'zulf-e-raaz' ); ?></th>
							<td><input type="number" name="zer_theme_options[featured_product_id]" value="<?php echo esc_attr( $get( 'featured_product_id' ) ); ?>" class="small-text">
							<p class="description"><?php esc_html_e( 'WooCommerce product ID for homepage bestseller section.', 'zulf-e-raaz' ); ?></p></td>
						</tr>
					</table>
				</div>

				<div id="announcement" class="zer-admin-panel">
					<h2><?php esc_html_e( 'Announcement Bar', 'zulf-e-raaz' ); ?></h2>
					<table class="form-table">
						<tr>
							<th><?php esc_html_e( 'Enable', 'zulf-e-raaz' ); ?></th>
							<td><label><input type="checkbox" name="zer_theme_options[announcement_enable]" value="1" <?php checked( $get( 'announcement_enable', '1' ), '1' ); ?>> <?php esc_html_e( 'Show announcement bar', 'zulf-e-raaz' ); ?></label></td>
						</tr>
						<tr>
							<th><?php esc_html_e( 'Message 1', 'zulf-e-raaz' ); ?></th>
							<td><input type="text" name="zer_theme_options[announcement_1]" value="<?php echo esc_attr( $get( 'announcement_1', 'Nationwide Delivery — Rs. 250' ) ); ?>" class="large-text"></td>
						</tr>
						<tr>
							<th><?php esc_html_e( 'Message 2', 'zulf-e-raaz' ); ?></th>
							<td><input type="text" name="zer_theme_options[announcement_2]" value="<?php echo esc_attr( $get( 'announcement_2', 'Cash On Delivery Available' ) ); ?>" class="large-text"></td>
						</tr>
						<tr>
							<th><?php esc_html_e( 'Message 3', 'zulf-e-raaz' ); ?></th>
							<td><input type="text" name="zer_theme_options[announcement_3]" value="<?php echo esc_attr( $get( 'announcement_3', '30-Day Satisfaction Guarantee' ) ); ?>" class="large-text"></td>
						</tr>
					</table>
				</div>

				<div id="hero" class="zer-admin-panel">
					<h2><?php esc_html_e( 'Hero Banner', 'zulf-e-raaz' ); ?></h2>
					<table class="form-table">
						<tr>
							<th><?php esc_html_e( 'Headline', 'zulf-e-raaz' ); ?></th>
							<td><input type="text" name="zer_theme_options[hero_headline]" value="<?php echo esc_attr( $get( 'hero_headline', 'Everyday' ) ); ?>" class="large-text"></td>
						</tr>
						<tr>
							<th><?php esc_html_e( 'Hero Line 2', 'zulf-e-raaz' ); ?></th>
							<td><input type="text" name="zer_theme_options[hero_tagline]" value="<?php echo esc_attr( $get( 'hero_tagline', 'Care' ) ); ?>" class="regular-text"></td>
						</tr>
						<tr>
							<th><?php esc_html_e( 'Subheadline', 'zulf-e-raaz' ); ?></th>
							<td><textarea name="zer_theme_options[hero_description]" rows="3" class="large-text"><?php echo esc_textarea( $get( 'hero_description', 'Premium Ayurvedic hair oils crafted with natural ingredients for visible results in weeks.' ) ); ?></textarea></td>
						</tr>
						<tr>
							<th><?php esc_html_e( 'Primary CTA', 'zulf-e-raaz' ); ?></th>
							<td><input type="text" name="zer_theme_options[hero_cta_primary]" value="<?php echo esc_attr( $get( 'hero_cta_primary', 'Shop Now' ) ); ?>" class="regular-text"></td>
						</tr>
						<tr>
							<th><?php esc_html_e( 'Primary CTA Link', 'zulf-e-raaz' ); ?></th>
							<td><input type="url" name="zer_theme_options[hero_cta_primary_link]" value="<?php echo esc_url( $get( 'hero_cta_primary_link', '/shop/' ) ); ?>" class="large-text"></td>
						</tr>
						<tr>
							<th><?php esc_html_e( 'Secondary CTA', 'zulf-e-raaz' ); ?></th>
							<td><input type="text" name="zer_theme_options[hero_cta_secondary]" value="<?php echo esc_attr( $get( 'hero_cta_secondary', 'Learn More' ) ); ?>" class="regular-text"></td>
						</tr>
						<tr>
							<th><?php esc_html_e( 'Hero Image URL', 'zulf-e-raaz' ); ?></th>
							<td><input type="url" name="zer_theme_options[hero_image]" value="<?php echo esc_url( $get( 'hero_image' ) ); ?>" class="large-text"></td>
						</tr>
					</table>
				</div>

				<div id="ingredients" class="zer-admin-panel">
					<h2><?php esc_html_e( 'Ingredients Section', 'zulf-e-raaz' ); ?></h2>
					<p><?php esc_html_e( 'Configure ingredient cards (JSON format). Default ingredients are used if empty.', 'zulf-e-raaz' ); ?></p>
					<textarea name="zer_theme_options[ingredients_json]" rows="10" class="large-text code"><?php echo esc_textarea( $get( 'ingredients_json' ) ); ?></textarea>
				</div>

				<div id="social" class="zer-admin-panel">
					<h2><?php esc_html_e( 'Social Links', 'zulf-e-raaz' ); ?></h2>
					<table class="form-table">
						<tr><th>Instagram</th><td><input type="url" name="zer_theme_options[social_instagram]" value="<?php echo esc_url( $get( 'social_instagram' ) ); ?>" class="large-text"></td></tr>
						<tr><th>Facebook</th><td><input type="url" name="zer_theme_options[social_facebook]" value="<?php echo esc_url( $get( 'social_facebook' ) ); ?>" class="large-text"></td></tr>
						<tr><th>YouTube</th><td><input type="url" name="zer_theme_options[social_youtube]" value="<?php echo esc_url( $get( 'social_youtube' ) ); ?>" class="large-text"></td></tr>
						<tr><th>TikTok</th><td><input type="url" name="zer_theme_options[social_tiktok]" value="<?php echo esc_url( $get( 'social_tiktok' ) ); ?>" class="large-text"></td></tr>
					</table>
				</div>

				<div id="whatsapp" class="zer-admin-panel">
					<h2><?php esc_html_e( 'WhatsApp Support', 'zulf-e-raaz' ); ?></h2>
					<table class="form-table">
						<tr>
							<th><?php esc_html_e( 'WhatsApp Number', 'zulf-e-raaz' ); ?></th>
							<td><input type="text" name="zer_theme_options[whatsapp_number]" value="<?php echo esc_attr( $get( 'whatsapp_number', '923286764928' ) ); ?>" class="regular-text">
							<p class="description"><?php esc_html_e( 'Include country code without + (e.g. 923001234567)', 'zulf-e-raaz' ); ?></p></td>
						</tr>
						<tr>
							<th><?php esc_html_e( 'Default Message', 'zulf-e-raaz' ); ?></th>
							<td><input type="text" name="zer_theme_options[whatsapp_message]" value="<?php echo esc_attr( $get( 'whatsapp_message', 'Hi! I need help with my order.' ) ); ?>" class="large-text"></td>
						</tr>
					</table>
				</div>

				<div id="footer" class="zer-admin-panel">
					<h2><?php esc_html_e( 'Footer Settings', 'zulf-e-raaz' ); ?></h2>
					<table class="form-table">
						<tr>
							<th><?php esc_html_e( 'Footer Text', 'zulf-e-raaz' ); ?></th>
							<td><textarea name="zer_theme_options[footer_text]" rows="3" class="large-text"><?php echo esc_textarea( $get( 'footer_text', 'Premium Ayurvedic hair care for stronger, healthier hair.' ) ); ?></textarea></td>
						</tr>
						<tr>
							<th><?php esc_html_e( 'Copyright', 'zulf-e-raaz' ); ?></th>
							<td><input type="text" name="zer_theme_options[footer_copyright]" value="<?php echo esc_attr( $get( 'footer_copyright', '© ' . date( 'Y' ) . ' Zulf e Raaz. All rights reserved.' ) ); ?>" class="large-text"></td>
						</tr>
						<tr>
							<th><?php esc_html_e( 'Newsletter Text', 'zulf-e-raaz' ); ?></th>
							<td><textarea name="zer_theme_options[newsletter_text]" rows="2" class="large-text"><?php echo esc_textarea( $get( 'newsletter_text', 'Subscribe for beauty tips, exclusive offers, and hair care secrets.' ) ); ?></textarea></td>
						</tr>
						<tr>
							<th><?php esc_html_e( 'Mailchimp Form Action URL', 'zulf-e-raaz' ); ?></th>
							<td><input type="url" name="zer_theme_options[mailchimp_url]" value="<?php echo esc_url( $get( 'mailchimp_url' ) ); ?>" class="large-text"></td>
						</tr>
					</table>
				</div>

				<div id="marketing" class="zer-admin-panel">
					<h2><?php esc_html_e( 'Marketing Features', 'zulf-e-raaz' ); ?></h2>
					<table class="form-table">
						<tr>
							<th><?php esc_html_e( 'Exit Intent Popup', 'zulf-e-raaz' ); ?></th>
							<td><label><input type="checkbox" name="zer_theme_options[exit_popup_enable]" value="1" <?php checked( $get( 'exit_popup_enable', '0' ), '1' ); ?>> <?php esc_html_e( 'Enable exit intent popup', 'zulf-e-raaz' ); ?></label></td>
						</tr>
						<tr>
							<th><?php esc_html_e( 'Popup Title', 'zulf-e-raaz' ); ?></th>
							<td><input type="text" name="zer_theme_options[exit_popup_title]" value="<?php echo esc_attr( $get( 'exit_popup_title', 'Wait! Get 10% Off Your First Order' ) ); ?>" class="large-text"></td>
						</tr>
						<tr>
							<th><?php esc_html_e( 'Popup Content', 'zulf-e-raaz' ); ?></th>
							<td><textarea name="zer_theme_options[exit_popup_content]" rows="3" class="large-text"><?php echo esc_textarea( $get( 'exit_popup_content', 'Subscribe now and receive an exclusive discount code for your first purchase.' ) ); ?></textarea></td>
						</tr>
						<tr>
							<th><?php esc_html_e( 'Discount Code', 'zulf-e-raaz' ); ?></th>
							<td><input type="text" name="zer_theme_options[exit_popup_code]" value="<?php echo esc_attr( $get( 'exit_popup_code', 'WELCOME10' ) ); ?>" class="regular-text"></td>
						</tr>
						<tr>
							<th><?php esc_html_e( 'Countdown Timer', 'zulf-e-raaz' ); ?></th>
							<td><label><input type="checkbox" name="zer_theme_options[countdown_enable]" value="1" <?php checked( $get( 'countdown_enable' ), '1' ); ?>> <?php esc_html_e( 'Enable promotion countdown', 'zulf-e-raaz' ); ?></label></td>
						</tr>
						<tr>
							<th><?php esc_html_e( 'Countdown End Date', 'zulf-e-raaz' ); ?></th>
							<td><input type="datetime-local" name="zer_theme_options[countdown_end]" value="<?php echo esc_attr( $get( 'countdown_end' ) ); ?>"></td>
						</tr>
						<tr>
							<th><?php esc_html_e( 'Email Capture Popup', 'zulf-e-raaz' ); ?></th>
							<td><label><input type="checkbox" name="zer_theme_options[email_popup_enable]" value="1" <?php checked( $get( 'email_popup_enable' ), '1' ); ?>> <?php esc_html_e( 'Enable timed email capture popup', 'zulf-e-raaz' ); ?></label></td>
						</tr>
						<tr>
							<th><?php esc_html_e( 'Popup Delay (seconds)', 'zulf-e-raaz' ); ?></th>
							<td><input type="number" name="zer_theme_options[email_popup_delay]" value="<?php echo esc_attr( $get( 'email_popup_delay', '30' ) ); ?>" class="small-text"></td>
						</tr>
					</table>
				</div>

				<div id="colors" class="zer-admin-panel">
					<h2><?php esc_html_e( 'Brand Colors', 'zulf-e-raaz' ); ?></h2>
					<table class="form-table">
						<tr><th><?php esc_html_e( 'Primary Dark', 'zulf-e-raaz' ); ?></th><td><input type="color" name="zer_theme_options[color_primary]" value="<?php echo esc_attr( $get( 'color_primary', '#1E1E1E' ) ); ?>"></td></tr>
						<tr><th><?php esc_html_e( 'Accent Gold', 'zulf-e-raaz' ); ?></th><td><input type="color" name="zer_theme_options[color_accent]" value="<?php echo esc_attr( $get( 'color_accent', '#B8860B' ) ); ?>"></td></tr>
						<tr><th><?php esc_html_e( 'Accent Light Gold', 'zulf-e-raaz' ); ?></th><td><input type="color" name="zer_theme_options[color_accent_light]" value="<?php echo esc_attr( $get( 'color_accent_light', '#D4AF37' ) ); ?>"></td></tr>
						<tr><th><?php esc_html_e( 'Background', 'zulf-e-raaz' ); ?></th><td><input type="color" name="zer_theme_options[color_bg]" value="<?php echo esc_attr( $get( 'color_bg', '#F7F5F2' ) ); ?>"></td></tr>
					</table>
				</div>
			</div>

			<?php submit_button(); ?>
		</form>
	</div>
	<style>
	.zer-admin-wrap { max-width: 900px; }
	.zer-admin-nav { display: flex; flex-wrap: wrap; gap: 8px; margin: 20px 0; border-bottom: 1px solid #ccc; padding-bottom: 12px; }
	.zer-admin-nav a { padding: 8px 16px; text-decoration: none; color: #1E1E1E; border-radius: 4px; }
	.zer-admin-nav a.active, .zer-admin-nav a:hover { background: #B8860B; color: #fff; }
	.zer-admin-panel { display: none; padding: 20px 0; }
	.zer-admin-panel.active { display: block; }
	</style>
	<script>
	document.querySelectorAll('.zer-admin-nav a').forEach(function(link) {
		link.addEventListener('click', function(e) {
			e.preventDefault();
			document.querySelectorAll('.zer-admin-nav a').forEach(function(l) { l.classList.remove('active'); });
			document.querySelectorAll('.zer-admin-panel').forEach(function(p) { p.classList.remove('active'); });
			link.classList.add('active');
			document.querySelector(link.getAttribute('href')).classList.add('active');
		});
	});
	</script>
	<?php
}

function zer_output_custom_colors() {
	$primary = zer_get_option( 'color_primary', '#1E1E1E' );
	$accent  = zer_get_option( 'color_accent', '#B8860B' );
	$accent_light = zer_get_option( 'color_accent_light', '#D4AF37' );
	$bg      = zer_get_option( 'color_bg', '#F7F5F2' );
	?>
	<style id="zer-custom-colors">
	:root {
		--zer-primary: <?php echo esc_attr( $primary ); ?>;
		--zer-accent: <?php echo esc_attr( $accent ); ?>;
		--zer-accent-light: <?php echo esc_attr( $accent_light ); ?>;
		--zer-bg: <?php echo esc_attr( $bg ); ?>;
	}
	</style>
	<?php
}
add_action( 'wp_head', 'zer_output_custom_colors', 5 );

function zer_marketing_config() {
	return array(
		'exitPopup'     => zer_get_option( 'exit_popup_enable', '0' ) === '1',
		'exitTitle'     => zer_get_option( 'exit_popup_title', 'Wait! Get 10% Off Your First Order' ),
		'exitContent'   => zer_get_option( 'exit_popup_content' ),
		'exitCode'      => zer_get_option( 'exit_popup_code', 'WELCOME10' ),
		'countdown'     => zer_get_option( 'countdown_enable' ) === '1',
		'countdownEnd'  => zer_get_option( 'countdown_end' ),
		'emailPopup'    => zer_get_option( 'email_popup_enable' ) === '1',
		'emailDelay'    => (int) zer_get_option( 'email_popup_delay', 30 ),
		'whatsapp'      => zer_get_option( 'whatsapp_number', '923286764928' ),
		'whatsappMsg'   => zer_get_option( 'whatsapp_message', 'Hi! I need help with my order.' ),
	);
}
add_action( 'wp_enqueue_scripts', function() {
	wp_localize_script( 'zer-marketing', 'zerMarketing', zer_marketing_config() );
}, 20 );
