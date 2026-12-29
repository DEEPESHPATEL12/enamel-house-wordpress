<?php
/** Registers the custom widgets when Elementor (free) is active. */

defined( 'ABSPATH' ) || exit;

add_action(
	'elementor/elements/categories_registered',
	fn( $manager ) => $manager->add_category( 'enamel-house', array( 'title' => __( 'Enamel House', 'enamel-house' ) ) )
);

add_action(
	'elementor/widgets/register',
	function ( $manager ) {
		foreach ( array( 'Symptoms', 'Treatments', 'Form' ) as $name ) {
			require_once EHC_DIR . 'includes/widgets/' . strtolower( $name ) . '.php';
			$class = "EHC_{$name}_Widget";
			$manager->register( new $class() );
		}
	}
);
