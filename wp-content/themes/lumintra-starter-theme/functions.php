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

