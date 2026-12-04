<?php
/**
 * "Acme Backdrop" section on the Advanced tab of every container.
 *
 * A backdrop is a faint brand pattern drawn behind a section's content (CSS only, 3–10% opacity,
 * never clickable). Some sections carry one by default through their class (see ac-backdrops.css);
 * this control overrides that default or adds one to any container. "Lattice" is the one moving
 * backdrop: a slowly turning wireframe drawn on a small canvas (assets/js/ac-lattice.js).
 *
 * @package Acme_Elements
 */

namespace Acme_Elements;

use Elementor\Controls_Manager;
use Elementor\Element_Base;

defined( 'ABSPATH' ) || exit;

/**
 * Backdrop controls.
 */
class Backdrop {

	/**
	 * Hooks.
	 */
	public function __construct() {
		add_action( 'elementor/element/container/section_layout/after_section_end', array( $this, 'add_controls' ) );
		add_action( 'elementor/frontend/container/before_render', array( $this, 'before_render' ) );
		// The footer call to action carries the lattice by default. Theme Builder templates can come from
		// Elementor's element cache, where render hooks do not run, so the small script (about 3 KB, deferred)
		// loads on every front-end page and does nothing where no lattice section exists.
		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue' ) );
	}

	/**
	 * Front-end script for lattice backdrops.
	 */
	public function enqueue() {
		wp_enqueue_script( 'ace-lattice' );
	}

	/**
	 * Adds the section.
	 *
	 * @param Element_Base $element Container.
	 */
	public function add_controls( $element ) {
		if ( null !== $element->get_controls( 'ac_bd_section' ) ) {
			return;
		}
		$element->start_controls_section(
			'ac_bd_section',
			array(
				'label' => esc_html__( 'Acme Backdrop', 'acme-elements' ),
				'tab'   => Controls_Manager::TAB_ADVANCED,
			)
		);
		$element->add_control(
			'ac_bd',
			array(
				'label'       => esc_html__( 'Pattern', 'acme-elements' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => '',
				'options'     => array(
					''          => esc_html__( 'Default for this section', 'acme-elements' ),
					'none'      => esc_html__( 'None', 'acme-elements' ),
					'perimeter' => esc_html__( 'Perimeter rings', 'acme-elements' ),
					'dots'      => esc_html__( 'Dot grid', 'acme-elements' ),
					'grid'      => esc_html__( 'Survey grid', 'acme-elements' ),
					'lattice'   => esc_html__( 'Lattice (slow motion)', 'acme-elements' ),
				),
				'description' => esc_html__( 'A faint brand pattern behind the content. Process steps, Why Acme, light grey sections, the mission panels and the footer call to action have one by default.', 'acme-elements' ),
			)
		);
		$on = array( 'ac_bd!' => array( '', 'none' ) );
		$element->add_control(
			'ac_bd_corner',
			array(
				'label'     => esc_html__( 'Anchored to', 'acme-elements' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'br',
				'options'   => array(
					'tr' => esc_html__( 'Top right', 'acme-elements' ),
					'br' => esc_html__( 'Bottom right', 'acme-elements' ),
					'bl' => esc_html__( 'Bottom left', 'acme-elements' ),
					'tl' => esc_html__( 'Top left', 'acme-elements' ),
				),
				'condition' => $on,
			)
		);
		$element->add_control(
			'ac_bd_opacity',
			array(
				'label'       => esc_html__( 'Strength (%)', 'acme-elements' ),
				'type'        => Controls_Manager::SLIDER,
				'range'       => array( 'px' => array( 'min' => 3, 'max' => 10, 'step' => 0.5 ) ),
				'description' => esc_html__( 'Keep it between 3 and 10 so text contrast is unaffected. Empty uses the pattern default.', 'acme-elements' ),
				'selectors'   => array( '{{WRAPPER}}' => '--ac-bd-o: calc({{SIZE}} / 100);' ),
				'condition'   => $on,
			)
		);
		$element->end_controls_section();
	}

	/**
	 * Prints the pattern and corner classes.
	 *
	 * @param Element_Base $element Container about to render.
	 */
	public function before_render( $element ) {
		$s  = $element->get_settings_for_display();
		$bd = isset( $s['ac_bd'] ) ? (string) $s['ac_bd'] : '';
		if ( '' === $bd ) {
			return; // Default backdrops come from the section's own class (ac-base.css).
		}
		$classes = array( 'ac-bd', 'ac-bd--' . sanitize_html_class( $bd ) );
		if ( 'none' !== $bd ) {
			$classes[] = 'ac-bd-at--' . sanitize_html_class( isset( $s['ac_bd_corner'] ) ? $s['ac_bd_corner'] : 'br' );
		}
		$element->add_render_attribute( '_wrapper', 'class', $classes );
	}
}
