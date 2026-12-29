<?php
/**
 * Plugin Name: Enamel House Core
 * Description: Treatments, appointment requests and custom Elementor widgets for the Enamel House demo clinic site.
 * Version: 1.0.0
 * Requires at least: 6.5
 * Requires PHP: 8.0
 * Author: Deepesh Patel
 * License: GPL-2.0-or-later
 * Text Domain: enamel-house
 */

defined( 'ABSPATH' ) || exit;

define( 'EHC_VERSION', '1.0.0' );
define( 'EHC_DIR', plugin_dir_path( __FILE__ ) );
define( 'EHC_URL', plugin_dir_url( __FILE__ ) );

require EHC_DIR . 'includes/post-types.php';
require EHC_DIR . 'includes/requests.php';
require EHC_DIR . 'includes/render.php';
require EHC_DIR . 'includes/elementor.php';
require EHC_DIR . 'includes/setup.php';

add_action(
	'wp_enqueue_scripts',
	function () {
		wp_enqueue_style( 'ehc', EHC_URL . 'assets/core.css', array(), EHC_VERSION );
		wp_register_script( 'ehc', EHC_URL . 'assets/core.js', array(), EHC_VERSION, array( 'in_footer' => true, 'strategy' => 'defer' ) );
	}
);

register_activation_hook(
	__FILE__,
	function () {
		ehc_register_post_types();
		flush_rewrite_rules();
	}
);
register_deactivation_hook( __FILE__, 'flush_rewrite_rules' );
