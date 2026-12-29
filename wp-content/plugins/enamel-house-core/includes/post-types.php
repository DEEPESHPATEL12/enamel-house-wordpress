<?php
/** Treatments (public) and requests (admin only). */

defined( 'ABSPATH' ) || exit;

add_action( 'init', 'ehc_register_post_types' );

function ehc_register_post_types() {
	register_post_type(
		'treatment',
		array(
			'labels'       => array(
				'name'          => __( 'Treatments', 'enamel-house' ),
				'singular_name' => __( 'Treatment', 'enamel-house' ),
				'add_new_item'  => __( 'Add treatment', 'enamel-house' ),
				'edit_item'     => __( 'Edit treatment', 'enamel-house' ),
			),
			'public'       => true,
			'show_in_rest' => true,
			'menu_icon'    => 'dashicons-heart',
			'rewrite'      => array( 'slug' => 'treatments' ),
			'supports'     => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes' ),
		)
	);

	// Holds patient details: never public, never in REST, administrators only.
	register_post_type(
		'clinic_request',
		array(
			'labels'          => array(
				'name'          => __( 'Requests', 'enamel-house' ),
				'singular_name' => __( 'Request', 'enamel-house' ),
				'edit_item'     => __( 'View request', 'enamel-house' ),
				'not_found'     => __( 'No requests yet. Booking and contact forms arrive here.', 'enamel-house' ),
			),
			'public'          => false,
			'show_ui'         => true,
			'show_in_rest'    => false,
			'menu_icon'       => 'dashicons-calendar-alt',
			'supports'        => array( 'title' ),
			'capability_type' => 'clinic_request',
			'map_meta_cap'    => false,
			'capabilities'    => array_merge(
				array_fill_keys(
					array( 'edit_post', 'read_post', 'delete_post', 'edit_posts', 'edit_others_posts', 'publish_posts', 'read_private_posts', 'delete_posts' ),
					'manage_options'
				),
				array( 'create_posts' => 'do_not_allow' )
			),
		)
	);

	register_post_meta(
		'treatment',
		'duration',
		array( 'type' => 'string', 'single' => true, 'show_in_rest' => true, 'sanitize_callback' => 'sanitize_text_field' )
	);
}
