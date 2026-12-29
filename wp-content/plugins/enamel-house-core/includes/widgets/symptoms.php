<?php
defined( 'ABSPATH' ) || exit;

use Elementor\Controls_Manager;
use Elementor\Repeater;
use Elementor\Widget_Base;

class EHC_Symptoms_Widget extends Widget_Base {
	public function get_name() { return 'eh-symptoms'; }
	public function get_title() { return __( 'Symptom picker', 'enamel-house' ); }
	public function get_icon() { return 'eicon-help-o'; }
	public function get_categories() { return array( 'enamel-house' ); }
	public function get_style_depends(): array { return array( 'ehc' ); }
	public function get_script_depends(): array { return array( 'ehc' ); }

	protected function register_controls() {
		$this->start_controls_section( 'content', array( 'label' => __( 'Symptoms', 'enamel-house' ) ) );
		$this->add_control( 'heading', array( 'label' => __( 'Heading', 'enamel-house' ), 'type' => Controls_Manager::TEXT, 'default' => __( 'What’s bothering you?', 'enamel-house' ) ) );

		$repeater = new Repeater();
		$repeater->add_control( 'symptom', array( 'label' => __( 'Symptom', 'enamel-house' ), 'type' => Controls_Manager::TEXT ) );
		$repeater->add_control( 'advice', array( 'label' => __( 'Advice', 'enamel-house' ), 'type' => Controls_Manager::TEXTAREA ) );
		$repeater->add_control( 'reason', array( 'label' => __( 'Reason sent to the booking form', 'enamel-house' ), 'type' => Controls_Manager::TEXT ) );
		$this->add_control( 'items', array( 'type' => Controls_Manager::REPEATER, 'fields' => $repeater->get_controls(), 'default' => ehc_default_symptoms(), 'title_field' => '{{{ symptom }}}' ) );
		$this->end_controls_section();
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		echo ehc_render_symptoms( $s['items'], $s['heading'] ); // phpcs:ignore -- escaped in ehc_render_symptoms().
	}
}
