<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function bht_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
	register_nav_menus( array(
		'primary' => __( 'Primary Travel Menu', 'bangla-horizon-travel' ),
	) );
}
add_action( 'after_setup_theme', 'bht_setup' );

function bht_enqueue_assets() {
	wp_enqueue_style( 'bht-style', get_template_directory_uri() . '/assets/css/travel.css', array(), '1.0.0' );
	wp_enqueue_script( 'bht-js', get_template_directory_uri() . '/assets/js/travel.js', array(), '1.0.0', true );
}
add_action( 'wp_enqueue_scripts', 'bht_enqueue_assets' );

function bht_customize_register( $wp_customize ) {
	$wp_customize->add_section( 'bht_hero_settings', array(
		'title'    => __( 'Travel Hero & Booking UX', 'bangla-horizon-travel' ),
		'priority' => 30,
	) );
	$wp_customize->add_setting( 'bht_headline', array(
		'default'           => 'Discover Hidden Horizons Across Bangladesh',
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'bht_headline', array(
		'label'   => __( 'Hero Headline', 'bangla-horizon-travel' ),
		'section' => 'bht_hero_settings',
		'type'    => 'text',
	) );
}
add_action( 'customize_register', 'bht_customize_register' );
