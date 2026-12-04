<?php
/**
 * Site Settings → Acme Motion: site-wide smooth scrolling and exit blur.
 * Stored in the kit, so it travels with a Website Kit export.
 *
 * @package Acme_Elements
 */

namespace Acme_Elements;

use Elementor\Controls_Manager;
use Elementor\Core\Kits\Documents\Tabs\Tab_Base;

defined( 'ABSPATH' ) || exit;

/**
 * Kit tab.
 */
class Kit_Tab extends Tab_Base {

	/**
	 * Tab id.
	 *
	 * @return string
	 */
	public function get_id() {
		return 'acme-motion';
	}

	/**
	 * Tab title.
	 *
	 * @return string
	 */
	public function get_title() {
		return esc_html__( 'Acme Motion', 'acme-elements' );
	}

	/**
	 * Settings group.
	 *
	 * @return string
	 */
	public function get_group() {
		return 'settings';
	}

	/**
	 * Panel icon.
	 *
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-animation';
	}

	/**
	 * Help link.
	 *
	 * @return string
	 */
	public function get_help_url() {
		return '';
	}

	/**
	 * Controls.
	 */
	protected function register_tab_controls() {
		$this->start_controls_section(
			'ac_section_motion',
			array(
				'label' => $this->get_title(),
				'tab'   => $this->get_id(),
			)
		);

		$this->add_control(
			'ac_smooth_scroll',
			array(
				'label'       => esc_html__( 'Smooth scrolling', 'acme-elements' ),
				'type'        => Controls_Manager::SWITCHER,
				'default'     => 'yes',
				'description' => esc_html__( 'Eases mouse-wheel and trackpad scrolling (Lenis). Touch, keyboard and scrollbar stay native. Off with reduced motion and in the editor.', 'acme-elements' ),
			)
		);

		$this->add_control(
			'ac_smooth_lerp',
			array(
				'label'       => esc_html__( 'Smoothness', 'acme-elements' ),
				'type'        => Controls_Manager::SLIDER,
				'range'       => array( 'px' => array( 'min' => 0.05, 'max' => 0.2, 'step' => 0.01 ) ),
				'default'     => array( 'size' => 0.1 ),
				'description' => esc_html__( 'Lower is softer. 0.10 is the approved setting.', 'acme-elements' ),
				'condition'   => array( 'ac_smooth_scroll' => 'yes' ),
			)
		);

		$this->add_control(
			'ac_exit_blur',
			array(
				'label'       => esc_html__( 'Section exit blur', 'acme-elements' ),
				'type'        => Controls_Manager::SWITCHER,
				'default'     => 'yes',
				'description' => esc_html__( 'Master switch for every element with Exit blur turned on.', 'acme-elements' ),
			)
		);

		$this->end_controls_section();
	}
}
