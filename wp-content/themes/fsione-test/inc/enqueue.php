<?php
/**
 * Enqueue theme assets.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function fsione_enqueue_assets() {

	$theme_version = wp_get_theme()->get( 'Version' );

	// Google Fonts
	wp_enqueue_style(
		'google-fonts',
		'https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap',
		array(),
		null
	);

	// Main CSS
	wp_enqueue_style(
		'fsione-main',
		get_template_directory_uri() . '/assets/css/main.css',
		array(),
		$theme_version
	);

	// Responsive CSS
	wp_enqueue_style(
		'fsione-responsive',
		get_template_directory_uri() . '/assets/css/responsive.css',
		array('fsione-main'),
		$theme_version
	);

	// GSAP Core
	wp_enqueue_script(
		'gsap',
		'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js',
		array(),
		null,
		true
	);

	// Main JS (depends on GSAP)
	wp_enqueue_script(
		'fsione-main-js',
		get_template_directory_uri() . '/assets/js/main.js',
		array('gsap'),
		$theme_version,
		true
	);

	// Swiper CSS (CDN)
	wp_enqueue_style(
		'swiper-css',
		'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css',
		array(),
		'11.0.0'
	);

	// Swiper JS (CDN)
	wp_enqueue_script(
		'swiper-js',
		'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js',
		array(),
		'11.0.0',
		true
	);

	// Hero Slider JS
	wp_enqueue_script(
		'fsione-slider-js',
		get_template_directory_uri() . '/assets/js/slider.js',
		array('swiper-js'),
		$theme_version,
		true
	);

}

add_action( 'wp_enqueue_scripts', 'fsione_enqueue_assets' );
