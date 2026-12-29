<?php
defined( 'ABSPATH' ) || exit;

add_action(
	'after_setup_theme',
	function () {
		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'automatic-feed-links' );
		add_theme_support( 'responsive-embeds' );
		add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
		add_theme_support( 'editor-styles' );
		add_editor_style( 'style.css' );
		register_nav_menus( array( 'primary' => __( 'Main menu', 'enamel-house' ) ) );
	}
);

add_action(
	'wp_enqueue_scripts',
	function () {
		$version = wp_get_theme()->get( 'Version' );
		wp_enqueue_style( 'enamel-house', get_stylesheet_uri(), array(), $version );
		wp_enqueue_script( 'enamel-house', get_theme_file_uri( 'assets/theme.js' ), array(), $version, array( 'in_footer' => true, 'strategy' => 'defer' ) );
	}
);

add_action( 'wp_head', fn() => print( "<script>document.documentElement.classList.add('js')</script>\n" ), 1 );

/** Clinic details, editable under Appearance > Customize. */
function eh_details() {
	return array(
		'phone'   => array( __( 'Phone', 'enamel-house' ), '0751 000 0000' ),
		'address' => array( __( 'Address', 'enamel-house' ), 'Demo address, Lashkar, Gwalior, Madhya Pradesh' ),
		'hours'   => array( __( 'Opening hours', 'enamel-house' ), "Monday to Saturday\n10 am to 1 pm, 5 pm to 8 pm\nClosed on Sunday" ),
		'notice'  => array( __( 'Demo notice (empty to hide)', 'enamel-house' ), 'Demo site: Enamel House is a made-up clinic, built as a portfolio project.' ),
	);
}

function eh_detail( $key ) {
	return get_theme_mod( "eh_$key", eh_details()[ $key ][1] );
}

add_action(
	'customize_register',
	function ( $customizer ) {
		$customizer->add_section( 'eh_details', array( 'title' => __( 'Clinic details', 'enamel-house' ), 'priority' => 30 ) );
		foreach ( eh_details() as $key => list( $label, $default ) ) {
			$customizer->add_setting( "eh_$key", array( 'default' => $default, 'sanitize_callback' => 'sanitize_textarea_field' ) );
			$customizer->add_control( "eh_$key", array( 'label' => $label, 'section' => 'eh_details', 'type' => 'phone' === $key ? 'text' : 'textarea' ) );
		}
	}
);

add_shortcode(
	'eh_details',
	fn() => sprintf(
		'<h2>%s</h2><p>%s</p><h2 class="spaced">%s</h2><p>%s</p><h2 class="spaced">%s</h2><p><a href="tel:%s">%s</a></p>',
		esc_html__( 'Address', 'enamel-house' ),
		nl2br( esc_html( eh_detail( 'address' ) ) ),
		esc_html__( 'Opening hours', 'enamel-house' ),
		nl2br( esc_html( eh_detail( 'hours' ) ) ),
		esc_html__( 'Phone', 'enamel-house' ),
		esc_attr( preg_replace( '/[^\d+]/', '', eh_detail( 'phone' ) ) ),
		esc_html( eh_detail( 'phone' ) )
	)
);

/** Pages laid out edge to edge (the demo pages and anything built in Elementor) skip the theme's page header. */
function eh_is_full_width() {
	return is_page() && ( get_post_meta( get_the_ID(), '_eh_full_width', true ) || 'builder' === get_post_meta( get_the_ID(), '_elementor_edit_mode', true ) );
}
