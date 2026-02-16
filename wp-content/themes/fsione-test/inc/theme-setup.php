<?php
/**
 * Theme setup and supports.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function fsione_theme_setup() {

	// Manage document title
	add_theme_support( 'title-tag' );

	// Enable featured images
	add_theme_support( 'post-thumbnails' );

	// Enable HTML5 markup
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'script',
			'style',
		)
	);

	// Custom logo support (MUST be here)
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 60,
			'width'       => 220,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	// Register navigation menus
	register_nav_menus(
		array(
			'primary' => __( 'Primary Menu', 'fsione' ),
		)
	);
}

add_action( 'after_setup_theme', 'fsione_theme_setup' );
