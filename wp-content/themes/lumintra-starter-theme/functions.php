<?php
/**
 * Theme setup.
 *
 * @package Lumintra_Starter_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}





/**
 * Loads the theme text domain.
 *
 * @return void
 */
function lumina_setup() {
	load_theme_textdomain( 'lumintra-starter-theme', get_template_directory() . '/languages' );
}

add_action( 'after_setup_theme', 'lumina_setup' );





/**
 * Enqueues the theme's shared frontend and editor stylesheet.
 *
 * @return void
 */
function lumina_enqueue_app_styles()
{
	$stylesheet_path = get_theme_file_path( '/assets/css/app.css' );

	if ( ! file_exists( $stylesheet_path ) ) {
		return;
	}

	wp_enqueue_style(
		'lumintra-app',
		get_theme_file_uri( '/assets/css/app.css' ),
		array(),
		(string) filemtime( $stylesheet_path )
	);

}

add_action( 'enqueue_block_assets', 'lumina_enqueue_app_styles' );





/**
 * Temporary for dev mode
 */
add_action('init', function (): void {

	$theme = wp_get_theme();

	$theme->delete_pattern_cache();

});





/**
 * Enqueues the theme's frontend application script.
 *
 * @return void
 */
function lumina_enqueue_app_script()
{

	$script_path = get_theme_file_path( '/assets/js/app.js' );

	if ( ! file_exists( $script_path ) ) {
		return;
	}

	wp_enqueue_script(
		'lumintra-app',
		get_theme_file_uri( '/assets/js/app.js' ),
		array( 'calendly-widget' ),
		(string) filemtime( $script_path ),
		true
	);

}

add_action( 'wp_enqueue_scripts', 'lumina_enqueue_app_script' );





function lumintra_enqueue_calendly_assets(): void
{

	wp_enqueue_style(
		'calendly-widget',
		'https://assets.calendly.com/assets/external/widget.css',
		[],
		[
			'in_footer' => true,
			'strategy'  => 'defer',
		]
	);

	wp_enqueue_script(
		'calendly-widget',
		'https://assets.calendly.com/assets/external/widget.js',
		[],
		null,
		[
			'in_footer' => true,
			'strategy'  => 'defer',
		]
	);

}

add_action('wp_enqueue_scripts', 'lumintra_enqueue_calendly_assets');