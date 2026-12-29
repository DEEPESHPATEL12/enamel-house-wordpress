<?php
defined( 'ABSPATH' ) || exit;

use Elementor\Controls_Manager;
use Elementor\Widget_Base;

class EHC_Treatments_Widget extends Widget_Base {
	public function get_name() { return 'eh-treatments'; }
	public function get_title() { return __( 'Treatments list', 'enamel-house' ); }
	public function get_icon() { return 'eicon-post-list'; }
	public function get_categories() { return array( 'enamel-house' ); }
	public function get_style_depends(): array { return array( 'ehc' ); }

	protected function register_controls() {
		$this->start_controls_section( 'content', array( 'label' => __( 'Treatments', 'enamel-house' ) ) );
		$this->add_control( 'count', array( 'label' => __( 'How many to show (0 for all)', 'enamel-house' ), 'type' => Controls_Manager::NUMBER, 'min' => 0, 'default' => 0 ) );
		$this->end_controls_section();
	}

	protected function render() {
		echo ehc_render_treatments( (int) $this->get_settings_for_display( 'count' ) ?: -1 ); // phpcs:ignore -- escaped in ehc_render_treatments().
	}
}
