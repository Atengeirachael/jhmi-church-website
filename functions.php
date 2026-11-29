<?php
/**
 * Child theme functions for Jesus Heart Ministries Kumi.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* 1. Load our CSS and JavaScript ------------------------------------ */
add_action( 'wp_enqueue_scripts', function () {
	$ver = wp_get_theme()->get( 'Version' );
	wp_enqueue_style( 'hello-elementor-child', get_stylesheet_uri(), array(), $ver );
	wp_enqueue_style( 'jhmi-custom', get_stylesheet_directory_uri() . '/assets/custom.css', array(), $ver );
	wp_enqueue_script( 'jhmi-custom', get_stylesheet_directory_uri() . '/assets/custom.js', array(), $ver, true );
	// Pass values to JavaScript so nothing is hard-coded to localhost.
	wp_localize_script( 'jhmi-custom', 'JHMI', array(
		'base'     => trailingslashit( home_url() ),
		'whatsapp' => '256773973232',
	) );
}, 20 );

/* 2. Keep the logo and settings when switching from the parent theme -- */
add_action( 'after_switch_theme', function () {
	$parent = get_option( 'theme_mods_hello-elementor' );
	$child  = get_option( 'theme_mods_' . get_option( 'stylesheet' ) );
	if ( $parent && empty( $child ) ) {
		update_option( 'theme_mods_' . get_option( 'stylesheet' ), $parent );
	}
} );

/* 3. Shortcode: [jhmi_year] prints the current year (for the footer) -- */
add_shortcode( 'jhmi_year', function () {
	return esc_html( gmdate( 'Y' ) );
} );

/* 4. Floating WhatsApp button and back-to-top button ------------------ */
add_action( 'wp_footer', function () {
	if ( is_admin() ) {
		return;
	}
	echo '<a class="jhmi-whatsapp" href="https://wa.me/256773973232" target="_blank" rel="noopener" aria-label="Chat on WhatsApp">WhatsApp</a>';
	echo '<button type="button" class="jhmi-top" aria-label="Back to top">&uarr;</button>';
} );

