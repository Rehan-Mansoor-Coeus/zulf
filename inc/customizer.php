<?php
/**
 * WordPress Customizer
 *
 * @package Zulf_e_Raaz
 */

defined( 'ABSPATH' ) || exit;

function zer_customize_register( $wp_customize ) {
	$wp_customize->add_section( 'zer_identity', array(
		'title'    => __( 'Brand Identity', 'zulf-e-raaz' ),
		'priority' => 30,
	) );

	$wp_customize->add_setting( 'zer_show_announcement', array(
		'default'           => true,
		'sanitize_callback' => 'wp_validate_boolean',
	) );

	$wp_customize->add_control( 'zer_show_announcement', array(
		'label'   => __( 'Show Announcement Bar', 'zulf-e-raaz' ),
		'section' => 'zer_identity',
		'type'    => 'checkbox',
	) );
}
add_action( 'customize_register', 'zer_customize_register' );
