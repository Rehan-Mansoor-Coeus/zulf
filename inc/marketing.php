<?php
/**
 * Marketing Features
 *
 * @package Zulf_e_Raaz
 */

defined( 'ABSPATH' ) || exit;

function zer_render_marketing_elements() {
	zer_render_whatsapp_button();
	if ( ! is_front_page() && ! is_page( 'contact' ) && ! is_cart() && ! is_checkout() ) {
		zer_render_quick_view_modal();
	}
}
add_action( 'wp_footer', 'zer_render_marketing_elements', 5 );

function zer_render_countdown_bar() {
	if ( zer_get_option( 'countdown_enable' ) !== '1' ) {
		return;
	}
	$end = zer_get_option( 'countdown_end' );
	if ( ! $end ) {
		return;
	}
	?>
	<div class="zer-countdown-bar" id="zer-countdown-bar" data-end="<?php echo esc_attr( $end ); ?>">
		<div class="zer-container">
			<span class="zer-countdown-label"><?php esc_html_e( 'Limited Time Offer Ends In:', 'zulf-e-raaz' ); ?></span>
			<div class="zer-countdown-timer">
				<span class="zer-countdown-unit"><strong id="zer-cd-days">00</strong><small><?php esc_html_e( 'Days', 'zulf-e-raaz' ); ?></small></span>
				<span class="zer-countdown-unit"><strong id="zer-cd-hours">00</strong><small><?php esc_html_e( 'Hours', 'zulf-e-raaz' ); ?></small></span>
				<span class="zer-countdown-unit"><strong id="zer-cd-mins">00</strong><small><?php esc_html_e( 'Mins', 'zulf-e-raaz' ); ?></small></span>
				<span class="zer-countdown-unit"><strong id="zer-cd-secs">00</strong><small><?php esc_html_e( 'Secs', 'zulf-e-raaz' ); ?></small></span>
			</div>
			<a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>" class="zer-btn zer-btn-sm zer-btn-accent"><?php esc_html_e( 'Shop Now', 'zulf-e-raaz' ); ?></a>
		</div>
	</div>
	<?php
}

function zer_render_whatsapp_button() {
	$url = zer_whatsapp_url();
	?>
	<a href="<?php echo esc_url( $url ); ?>" class="zer-whatsapp-btn" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( 'Chat on WhatsApp', 'zulf-e-raaz' ); ?>">
		<?php echo zer_svg_icon( 'whatsapp' ); ?>
	</a>
	<?php
}

function zer_render_exit_popup() {
	if ( zer_get_option( 'exit_popup_enable', '0' ) !== '1' ) {
		return;
	}
	?>
	<div class="zer-popup-overlay" id="zer-exit-popup" hidden>
		<div class="zer-popup zer-popup-exit" role="dialog" aria-modal="true">
			<button class="zer-popup-close" aria-label="<?php esc_attr_e( 'Close', 'zulf-e-raaz' ); ?>"><?php echo zer_svg_icon( 'close' ); ?></button>
			<div class="zer-popup-icon">✨</div>
			<h3><?php echo esc_html( zer_get_option( 'exit_popup_title', 'Wait! Get 10% Off Your First Order' ) ); ?></h3>
			<p><?php echo esc_html( zer_get_option( 'exit_popup_content', 'Subscribe now and receive an exclusive discount code.' ) ); ?></p>
			<form class="zer-popup-form" id="zer-exit-form">
				<input type="email" name="email" placeholder="<?php esc_attr_e( 'Enter your email', 'zulf-e-raaz' ); ?>" required>
				<button type="submit" class="zer-btn zer-btn-primary"><?php esc_html_e( 'Get My Discount', 'zulf-e-raaz' ); ?></button>
			</form>
			<p class="zer-popup-code-hint"><?php esc_html_e( 'Use code:', 'zulf-e-raaz' ); ?> <strong><?php echo esc_html( zer_get_option( 'exit_popup_code', 'WELCOME10' ) ); ?></strong></p>
		</div>
	</div>
	<?php
}

function zer_render_email_popup() {
	if ( zer_get_option( 'email_popup_enable' ) !== '1' ) {
		return;
	}
	?>
	<div class="zer-popup-overlay" id="zer-email-popup" hidden>
		<div class="zer-popup zer-popup-email" role="dialog" aria-modal="true">
			<button class="zer-popup-close" aria-label="<?php esc_attr_e( 'Close', 'zulf-e-raaz' ); ?>"><?php echo zer_svg_icon( 'close' ); ?></button>
			<h3><?php esc_html_e( 'Join Our Beauty Community', 'zulf-e-raaz' ); ?></h3>
			<p><?php echo esc_html( zer_get_option( 'newsletter_text', 'Get exclusive hair care tips and offers.' ) ); ?></p>
			<form class="zer-popup-form" id="zer-email-form">
				<input type="email" name="email" placeholder="<?php esc_attr_e( 'Your email address', 'zulf-e-raaz' ); ?>" required>
				<button type="submit" class="zer-btn zer-btn-primary"><?php esc_html_e( 'Subscribe', 'zulf-e-raaz' ); ?></button>
			</form>
		</div>
	</div>
	<?php
}

function zer_render_quick_view_modal() {
	?>
	<div class="zer-popup-overlay" id="zer-quick-view-modal" hidden>
		<div class="zer-popup zer-popup-quick-view" role="dialog" aria-modal="true">
			<button class="zer-popup-close" aria-label="<?php esc_attr_e( 'Close', 'zulf-e-raaz' ); ?>"><?php echo zer_svg_icon( 'close' ); ?></button>
			<div id="zer-quick-view-content"></div>
		</div>
	</div>
	<div class="zer-popup-overlay" id="zer-ingredient-modal" hidden>
		<div class="zer-popup zer-popup-ingredient" role="dialog" aria-modal="true">
			<button class="zer-popup-close" aria-label="<?php esc_attr_e( 'Close', 'zulf-e-raaz' ); ?>"><?php echo zer_svg_icon( 'close' ); ?></button>
			<div id="zer-ingredient-modal-content"></div>
		</div>
	</div>
	<?php
}

function zer_get_default_ingredients() {
	return array(
		array( 'name' => 'Amla', 'desc' => 'Rich in Vitamin C, strengthens hair follicles and prevents premature greying.', 'icon' => '🌿' ),
		array( 'name' => 'Coconut Oil', 'desc' => 'Deeply penetrates hair shaft, reduces protein loss and adds natural shine.', 'icon' => '🥥' ),
		array( 'name' => 'Rosemary', 'desc' => 'Stimulates scalp circulation, promotes hair growth and reduces dandruff.', 'icon' => '🌱' ),
		array( 'name' => 'Castor Oil', 'desc' => 'High in ricinoleic acid, thickens hair and nourishes the scalp.', 'icon' => '💧' ),
		array( 'name' => 'Black Seed Oil', 'desc' => 'Ancient remedy for hair loss, anti-inflammatory and follicle-strengthening.', 'icon' => '⚫' ),
		array( 'name' => 'Argan Oil', 'desc' => 'Moroccan gold for hair — repairs damage, tames frizz, adds luxurious shine.', 'icon' => '✨' ),
		array( 'name' => 'Aloe Vera', 'desc' => 'Soothes scalp irritation, balances pH, and provides deep hydration.', 'icon' => '🌵' ),
	);
}

function zer_get_ingredients() {
	$json = zer_get_option( 'ingredients_json' );
	if ( $json ) {
		$parsed = json_decode( $json, true );
		if ( is_array( $parsed ) ) {
			return $parsed;
		}
	}
	return zer_get_default_ingredients();
}

function zer_get_default_benefits() {
	return array(
		array( 'title' => __( 'Reduces Hair Fall', 'zulf-e-raaz' ), 'icon' => '💆' ),
		array( 'title' => __( 'Promotes Hair Growth', 'zulf-e-raaz' ), 'icon' => '🌱' ),
		array( 'title' => __( 'Adds Shine', 'zulf-e-raaz' ), 'icon' => '✨' ),
		array( 'title' => __( 'Repairs Damage', 'zulf-e-raaz' ), 'icon' => '🔧' ),
		array( 'title' => __( 'Controls Dandruff', 'zulf-e-raaz' ), 'icon' => '❄️' ),
		array( 'title' => __( 'Nourishes Scalp', 'zulf-e-raaz' ), 'icon' => '🧴' ),
	);
}

function zer_get_default_reviews() {
	return array(
		array( 'name' => 'Sarah Ahmed', 'location' => 'Okara, Pakistan', 'rating' => 5, 'text' => 'Absolutely love the quality! The products exceeded my expectations and the customer service was exceptional.', 'verified' => true ),
		array( 'name' => 'Ali Hassan', 'location' => 'Lahore, Pakistan', 'rating' => 5, 'text' => 'Fast shipping and beautiful packaging. I\'ve ordered multiple times and have never been disappointed!', 'verified' => true ),
		array( 'name' => 'Fatima Khan', 'location' => 'Quetta, Pakistan', 'rating' => 5, 'text' => 'The attention to detail is remarkable. Every product feels premium and worth every rupee spent.', 'verified' => true ),
		array( 'name' => 'Usman Malik', 'location' => 'Jhang, Pakistan', 'rating' => 4, 'text' => 'Great value for money! The quality is outstanding and delivery was quicker than expected.', 'verified' => true ),
		array( 'name' => 'Ayesha Siddiqui', 'location' => 'Multan, Pakistan', 'rating' => 5, 'text' => 'I recommend this to everyone! The products are authentic and the shopping experience is seamless.', 'verified' => true ),
		array( 'name' => 'Bilal Raza', 'location' => 'Mian Channu, Pakistan', 'rating' => 5, 'text' => 'Impressed with my first purchase! Will definitely be coming back for more. Highly recommended!', 'verified' => true ),
	);
}

function zer_get_how_it_works_steps() {
	return array(
		array( 'step' => 1, 'title' => __( 'Apply Oil', 'zulf-e-raaz' ), 'desc' => __( 'Warm a few drops and apply evenly from roots to tips.', 'zulf-e-raaz' ) ),
		array( 'step' => 2, 'title' => __( 'Massage Scalp', 'zulf-e-raaz' ), 'desc' => __( 'Gently massage for 5-10 minutes to boost circulation.', 'zulf-e-raaz' ) ),
		array( 'step' => 3, 'title' => __( 'Leave Overnight', 'zulf-e-raaz' ), 'desc' => __( 'Let the natural oils work their magic while you sleep.', 'zulf-e-raaz' ) ),
		array( 'step' => 4, 'title' => __( 'Wash Hair', 'zulf-e-raaz' ), 'desc' => __( 'Rinse with our sulfate-free shampoo for best results.', 'zulf-e-raaz' ) ),
	);
}

function zer_get_trust_badges() {
	return array(
		__( 'Natural Ingredients', 'zulf-e-raaz' ),
		__( 'Sulfate Free', 'zulf-e-raaz' ),
		__( 'Paraben Free', 'zulf-e-raaz' ),
		__( 'Dermatologically Tested', 'zulf-e-raaz' ),
		__( 'Cash On Delivery', 'zulf-e-raaz' ),
		__( 'Fast Shipping', 'zulf-e-raaz' ),
	);
}
