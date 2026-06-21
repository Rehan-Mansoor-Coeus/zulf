<?php
/**
 * Pakistani Payment Methods
 *
 * @package Zulf_e_Raaz
 */

defined( 'ABSPATH' ) || exit;

/**
 * JazzCash Payment Gateway
 */
class WC_Gateway_JazzCash extends WC_Payment_Gateway {

	public function __construct() {
		$this->id                 = 'jazzcash';
		$this->icon               = ZER_URI . '/assets/images/jazzcash.svg';
		$this->has_fields         = false;
		$this->method_title       = __( 'JazzCash', 'zulf-e-raaz' );
		$this->method_description = __( 'Accept payments via JazzCash mobile wallet.', 'zulf-e-raaz' );
		$this->supports           = array( 'products' );

		$this->init_form_fields();
		$this->init_settings();

		$this->title       = $this->get_option( 'title', __( 'JazzCash', 'zulf-e-raaz' ) );
		$this->description = $this->get_option( 'description', __( 'Pay securely with your JazzCash mobile account.', 'zulf-e-raaz' ) );
		$this->enabled     = $this->get_option( 'enabled', 'yes' );

		add_action( 'woocommerce_update_options_payment_gateways_' . $this->id, array( $this, 'process_admin_options' ) );
	}

	public function init_form_fields() {
		$this->form_fields = array(
			'enabled' => array(
				'title'   => __( 'Enable/Disable', 'zulf-e-raaz' ),
				'type'    => 'checkbox',
				'label'   => __( 'Enable JazzCash', 'zulf-e-raaz' ),
				'default' => 'yes',
			),
			'title' => array(
				'title'   => __( 'Title', 'zulf-e-raaz' ),
				'type'    => 'text',
				'default' => __( 'JazzCash', 'zulf-e-raaz' ),
			),
			'description' => array(
				'title'   => __( 'Description', 'zulf-e-raaz' ),
				'type'    => 'textarea',
				'default' => __( 'Pay securely with your JazzCash mobile account.', 'zulf-e-raaz' ),
			),
			'merchant_id' => array(
				'title' => __( 'Merchant ID', 'zulf-e-raaz' ),
				'type'  => 'text',
			),
			'password' => array(
				'title' => __( 'Password', 'zulf-e-raaz' ),
				'type'  => 'password',
			),
		);
	}

	public function process_payment( $order_id ) {
		$order = wc_get_order( $order_id );
		$order->update_status( 'on-hold', __( 'Awaiting JazzCash payment confirmation.', 'zulf-e-raaz' ) );
		WC()->cart->empty_cart();

		return array(
			'result'   => 'success',
			'redirect' => $this->get_return_url( $order ),
		);
	}
}

/**
 * Easypaisa Payment Gateway
 */
class WC_Gateway_Easypaisa extends WC_Payment_Gateway {

	public function __construct() {
		$this->id                 = 'easypaisa';
		$this->icon               = ZER_URI . '/assets/images/easypaisa.svg';
		$this->has_fields         = false;
		$this->method_title       = __( 'Easypaisa', 'zulf-e-raaz' );
		$this->method_description = __( 'Accept payments via Easypaisa mobile wallet.', 'zulf-e-raaz' );
		$this->supports           = array( 'products' );

		$this->init_form_fields();
		$this->init_settings();

		$this->title       = $this->get_option( 'title', __( 'Easypaisa', 'zulf-e-raaz' ) );
		$this->description = $this->get_option( 'description', __( 'Pay securely with your Easypaisa mobile account.', 'zulf-e-raaz' ) );
		$this->enabled     = $this->get_option( 'enabled', 'yes' );

		add_action( 'woocommerce_update_options_payment_gateways_' . $this->id, array( $this, 'process_admin_options' ) );
	}

	public function init_form_fields() {
		$this->form_fields = array(
			'enabled' => array(
				'title'   => __( 'Enable/Disable', 'zulf-e-raaz' ),
				'type'    => 'checkbox',
				'label'   => __( 'Enable Easypaisa', 'zulf-e-raaz' ),
				'default' => 'yes',
			),
			'title' => array(
				'title'   => __( 'Title', 'zulf-e-raaz' ),
				'type'    => 'text',
				'default' => __( 'Easypaisa', 'zulf-e-raaz' ),
			),
			'description' => array(
				'title'   => __( 'Description', 'zulf-e-raaz' ),
				'type'    => 'textarea',
				'default' => __( 'Pay securely with your Easypaisa mobile account.', 'zulf-e-raaz' ),
			),
			'store_id' => array(
				'title' => __( 'Store ID', 'zulf-e-raaz' ),
				'type'  => 'text',
			),
		);
	}

	public function process_payment( $order_id ) {
		$order = wc_get_order( $order_id );
		$order->update_status( 'on-hold', __( 'Awaiting Easypaisa payment confirmation.', 'zulf-e-raaz' ) );
		WC()->cart->empty_cart();

		return array(
			'result'   => 'success',
			'redirect' => $this->get_return_url( $order ),
		);
	}
}

function zer_add_pakistani_gateways( $gateways ) {
	$gateways[] = 'WC_Gateway_JazzCash';
	$gateways[] = 'WC_Gateway_Easypaisa';
	return $gateways;
}
add_filter( 'woocommerce_payment_gateways', 'zer_add_pakistani_gateways' );

function zer_cod_available_countries( $available ) {
	$available[] = 'PK';
	return $available;
}
add_filter( 'woocommerce_cod_available_countries', 'zer_cod_available_countries' );

function zer_checkout_payment_icons() {
	?>
	<div class="zer-payment-icons">
		<span class="zer-payment-label"><?php esc_html_e( 'We Accept:', 'zulf-e-raaz' ); ?></span>
		<span class="zer-payment-badge"><?php esc_html_e( 'COD', 'zulf-e-raaz' ); ?></span>
		<span class="zer-payment-badge"><?php esc_html_e( 'JazzCash', 'zulf-e-raaz' ); ?></span>
		<span class="zer-payment-badge"><?php esc_html_e( 'Easypaisa', 'zulf-e-raaz' ); ?></span>
	</div>
	<?php
}
add_action( 'woocommerce_review_order_before_payment', 'zer_checkout_payment_icons' );

function zer_abandoned_cart_recovery() {
	if ( ! class_exists( 'WooCommerce' ) || ! WC()->session ) {
		return;
	}

	$cart = WC()->session->get( 'cart' );
	if ( empty( $cart ) ) {
		return;
	}

	$email = WC()->session->get( 'customer' )['email'] ?? '';
	if ( ! $email ) {
		return;
	}

	$abandoned = get_option( 'zer_abandoned_carts', array() );
	$abandoned[ md5( $email ) ] = array(
		'email'    => $email,
		'cart'     => $cart,
		'time'     => current_time( 'mysql' ),
		'recovered' => false,
	);
	update_option( 'zer_abandoned_carts', $abandoned );
}
add_action( 'woocommerce_cart_updated', 'zer_abandoned_cart_recovery' );
