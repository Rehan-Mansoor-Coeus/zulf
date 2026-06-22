<?php
/**
 * Contact Form Handler
 *
 * @package Zulf_e_Raaz
 */

defined( 'ABSPATH' ) || exit;

define( 'ZER_CONTACT_EMAIL', 'zulferaaznaturals@gmail.com' );

function zer_handle_contact_form() {
	if ( ! isset( $_POST['zer_contact_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['zer_contact_nonce'] ) ), 'zer_contact' ) ) {
		wp_safe_redirect( add_query_arg( 'contact', 'error', wp_get_referer() ?: home_url( '/contact/' ) ) );
		exit;
	}

	$name    = isset( $_POST['zer_name'] ) ? sanitize_text_field( wp_unslash( $_POST['zer_name'] ) ) : '';
	$email   = isset( $_POST['zer_email'] ) ? sanitize_email( wp_unslash( $_POST['zer_email'] ) ) : '';
	$phone   = isset( $_POST['zer_phone'] ) ? sanitize_text_field( wp_unslash( $_POST['zer_phone'] ) ) : '';
	$message = isset( $_POST['zer_message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['zer_message'] ) ) : '';

	if ( empty( $name ) || empty( $email ) || empty( $message ) || ! is_email( $email ) ) {
		wp_safe_redirect( add_query_arg( 'contact', 'invalid', wp_get_referer() ?: home_url( '/contact/' ) ) );
		exit;
	}

	$subject = sprintf( '[Zulf e Raaz] New message from %s', $name );
	$body    = "Name: {$name}\nEmail: {$email}\nPhone: {$phone}\n\nMessage:\n{$message}\n";
	$headers = array(
		'Content-Type: text/plain; charset=UTF-8',
		'Reply-To: ' . $name . ' <' . $email . '>',
	);

	$sent = wp_mail( ZER_CONTACT_EMAIL, $subject, $body, $headers );

	// Log submission as backup if mail server unavailable.
	zer_log_contact_submission( compact( 'name', 'email', 'phone', 'message', 'sent' ) );

	$redirect = add_query_arg( 'contact', $sent ? 'sent' : 'saved', wp_get_referer() ?: home_url( '/contact/' ) );
	wp_safe_redirect( $redirect );
	exit;
}
add_action( 'admin_post_nopriv_zer_contact', 'zer_handle_contact_form' );
add_action( 'admin_post_zer_contact', 'zer_handle_contact_form' );

function zer_log_contact_submission( $data ) {
	$log_file = WP_CONTENT_DIR . '/zer-contact-log.txt';
	$line     = wp_json_encode( array_merge( $data, array( 'time' => current_time( 'mysql' ) ) ) ) . "\n";
	file_put_contents( $log_file, $line, FILE_APPEND | LOCK_EX );
}

function zer_contact_mail_from( $email ) {
	if ( doing_action( 'admin_post_nopriv_zer_contact' ) || doing_action( 'admin_post_zer_contact' ) ) {
		return 'noreply@' . wp_parse_url( home_url(), PHP_URL_HOST );
	}
	return $email;
}
add_filter( 'wp_mail_from', 'zer_contact_mail_from' );

function zer_contact_mail_from_name( $name ) {
	if ( doing_action( 'admin_post_nopriv_zer_contact' ) || doing_action( 'admin_post_zer_contact' ) ) {
		return get_bloginfo( 'name' );
	}
	return $name;
}
add_filter( 'wp_mail_from_name', 'zer_contact_mail_from_name' );
