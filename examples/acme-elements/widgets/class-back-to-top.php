<?php
/**
 * Back to Top: fixed button that rises in after the first screen.
 *
 * @package Acme_Elements
 */

namespace Acme_Elements\Widgets;

use Elementor\Controls_Manager;
use Elementor\Icons_Manager;

defined( 'ABSPATH' ) || exit;

/**
 * Back to Top widget.
 */
class Back_To_Top extends Widget_Base {

	public function get_name() {
		return 'ac-back-to-top';
	}

	public function get_title() {
		return esc_html__( 'Back to Top', 'acme-elements' );
	}

	public function get_icon() {
		return 'eicon-arrow-up';
	}

	public function get_keywords() {
		return array( 'top', 'scroll', 'button', 'acme' );
	}

	protected function register_controls() {
		$this->start_controls_section( 'section_button', array( 'label' => esc_html__( 'Button', 'acme-elements' ) ) );
		$this->add_control(
			'icon',
			array(
				'label'   => esc_html__( 'Icon', 'acme-elements' ),
				'type'    => Controls_Manager::ICONS,
				'default' => array( 'value' => 'aci aci-arrow-up', 'library' => 'ac-line' ),
			)
		);
		$this->add_control(
			'label',
			array(
				'label'   => esc_html__( 'Accessible label', 'acme-elements' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( 'Back to top', 'acme-elements' ),
			)
		);
		$this->add_control(
			'after',
			array(
				'label'       => esc_html__( 'Show after (screens)', 'acme-elements' ),
				'type'        => Controls_Manager::NUMBER,
				'min'         => 0,
				'max'         => 5,
				'step'        => 0.1,
				'default'     => 0.9,
			)
		);
		$this->end_controls_section();

		$this->start_controls_section(
			'section_style',
			array(
				'label' => esc_html__( 'Button', 'acme-elements' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);
		$this->add_responsive_control(
			'size',
			array(
				'label'      => esc_html__( 'Size', 'acme-elements' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 36, 'max' => 72 ) ),
				'selectors'  => array( '{{WRAPPER}} .ac-totop' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};' ),
			)
		);
		$this->add_responsive_control(
			'offset',
			array(
				'label'      => esc_html__( 'Distance from corner', 'acme-elements' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 8, 'max' => 64 ) ),
				'selectors'  => array( '{{WRAPPER}} .ac-totop' => 'right: {{SIZE}}{{UNIT}}; bottom: {{SIZE}}{{UNIT}};' ),
			)
		);
		foreach ( array(
			'bg'       => array( esc_html__( 'Background', 'acme-elements' ), 'background-color', '' ),
			'fg'       => array( esc_html__( 'Icon colour', 'acme-elements' ), 'color', '' ),
			'bg_hover' => array( esc_html__( 'Hover background', 'acme-elements' ), 'background-color', ':hover' ),
			'fg_hover' => array( esc_html__( 'Hover icon colour', 'acme-elements' ), 'color', ':hover' ),
		) as $id => $c ) {
			$this->add_control(
				$id,
				array(
					'label'     => $c[0],
					'type'      => Controls_Manager::COLOR,
					'selectors' => array( '{{WRAPPER}} .ac-totop' . $c[2] => $c[1] . ': {{VALUE}};' ),
				)
			);
		}
		$this->add_control(
			'radius',
			array(
				'label'      => esc_html__( 'Border radius', 'acme-elements' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 8 ) ),
				'selectors'  => array( '{{WRAPPER}} .ac-totop' => 'border-radius: {{SIZE}}{{UNIT}};' ),
			)
		);
		$this->end_controls_section();
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		echo '<button class="ac-totop" type="button" aria-label="' . esc_attr( $s['label'] ) . '" data-totop data-ac-after="' . esc_attr( (float) $s['after'] ) . '">';
		Icons_Manager::render_icon( $s['icon'], array( 'aria-hidden' => 'true' ) );
		echo '</button>';
	}
}
