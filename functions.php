<?php
/**
 * RTL Business Theme setup.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'after_setup_theme', function () {
	load_theme_textdomain( 'rtl-business', get_template_directory() . '/languages' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	register_nav_menus( array( 'primary' => __( 'Primary menu', 'rtl-business' ) ) );
} );

add_action( 'wp_enqueue_scripts', function () {
	// style.css is the base stylesheet. On RTL sites WordPress core prints rtl.css by itself
	// (locale_stylesheet on wp_head) after the enqueued styles, so it is not enqueued here.
	wp_enqueue_style( 'rtl-business', get_stylesheet_uri(), array(), wp_get_theme()->get( 'Version' ) );
} );

/**
 * Services shown on the landing page. Edit this array, or hook the filter from a plugin.
 */
function rtlb_services() {
	$services = array(
		array( 'title' => __( 'Websites', 'rtl-business' ), 'text' => __( 'Fast, clean sites that work well on phones.', 'rtl-business' ) ),
		array( 'title' => __( 'Online stores', 'rtl-business' ), 'text' => __( 'Product pages, cart and payment set up properly.', 'rtl-business' ) ),
		array( 'title' => __( 'Maintenance', 'rtl-business' ), 'text' => __( 'Updates, backups and small fixes.', 'rtl-business' ) ),
	);
	return apply_filters( 'rtlb_services', $services );
}
