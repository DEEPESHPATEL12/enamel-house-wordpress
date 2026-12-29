<?php
defined( 'ABSPATH' ) || exit;

use Elementor\Controls_Manager;
use Elementor\Widget_Base;

class EHC_Form_Widget extends Widget_Base {
	public function get_name() { return 'eh-form'; }
	public function get_title() { return __( 'Clinic form', 'enamel-house' ); }
	public function get_icon() { return 'eicon-form-horizontal'; }
	public function get_categories() { return array( 'enamel-house' ); }
	public function get_style_depends(): array { return array( 'ehc' ); }
	public function get_script_depends(): array { return array( 'ehc' ); }

	// Output holds a nonce and per-visitor errors, so Elementor must not cache it.
	protected function is_dynamic_content(): bool { return true; }

	protected function register_controls() {
		$this->start_controls_section( 'content', array( 'label' => __( 'Form', 'enamel-house' ) ) );
		$this->add_control(
			'kind',
			array(
				'label'   => __( 'Type', 'enamel-house' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'booking',
				'options' => array( 'booking' => __( 'Appointment request', 'enamel-house' ), 'message' => __( 'Contact message', 'enamel-house' ) ),
			)
		);
		$this->end_controls_section();
	}

	protected function render() {
		echo ehc_render_form( 'message' === $this->get_settings_for_display( 'kind' ) ? 'message' : 'booking' ); // phpcs:ignore -- escaped in ehc_render_form().
	}
}
