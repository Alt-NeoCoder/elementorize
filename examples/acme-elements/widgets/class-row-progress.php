<?php
/**
 * Row Progress: the "01 / 06" counter or the progress line (with an optional link) for a
 * Horizontal scroll row in the same section. The total is counted from the row's cards.
 *
 * @package Acme_Elements
 */

namespace Acme_Elements\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;

defined( 'ABSPATH' ) || exit;

/**
 * Row Progress widget.
 */
class Row_Progress extends Widget_Base {

	public function get_name() {
		return 'ac-row-progress';
	}

	public function get_title() {
		return esc_html__( 'Row Progress', 'acme-elements' );
	}

	public function get_icon() {
		return 'eicon-progress-tracker';
	}

	public function get_keywords() {
		return array( 'progress', 'counter', 'horizontal', 'scroll', 'services', 'acme' );
	}

	protected function register_controls() {
		$this->start_controls_section( 'section_content', array( 'label' => esc_html__( 'Progress', 'acme-elements' ) ) );
		$this->add_control(
			'note',
			array(
				'type'            => Controls_Manager::RAW_HTML,
				'raw'             => esc_html__( 'Follows the Horizontal scroll row in the same top-level section.', 'acme-elements' ),
				'content_classes' => 'elementor-descriptor',
			)
		);
		$this->add_control(
			'show',
			array(
				'label'   => esc_html__( 'Show', 'acme-elements' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'counter',
				'options' => array(
					'counter' => esc_html__( 'Counter (01 / 06)', 'acme-elements' ),
					'line'    => esc_html__( 'Progress line', 'acme-elements' ),
				),
			)
		);
		$this->add_control(
			'link_text',
			array(
				'label'     => esc_html__( 'Link text', 'acme-elements' ),
				'type'      => Controls_Manager::TEXT,
				'dynamic'   => array( 'active' => true ),
				'condition' => array( 'show' => 'line' ),
			)
		);
		$this->add_control(
			'link',
			array(
				'label'     => esc_html__( 'Link', 'acme-elements' ),
				'type'      => Controls_Manager::URL,
				'dynamic'   => array( 'active' => true ),
				'condition' => array( 'show' => 'line' ),
			)
		);
		$this->end_controls_section();

		$this->start_controls_section(
			'section_style',
			array(
				'label' => esc_html__( 'Progress', 'acme-elements' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);
		$this->add_control(
			'accent',
			array(
				'label'     => esc_html__( 'Accent', 'acme-elements' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}}' => '--ac-accent-c: {{VALUE}};' ),
			)
		);
		$this->add_control(
			'muted',
			array(
				'label'     => esc_html__( 'Track and total', 'acme-elements' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}}' => '--ac-muted: {{VALUE}};' ),
			)
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'      => 'count_type',
				'label'     => esc_html__( 'Number', 'acme-elements' ),
				'selector'  => '{{WRAPPER}} .ac-count b',
				'condition' => array( 'show' => 'counter' ),
			)
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'      => 'link_type',
				'label'     => esc_html__( 'Link', 'acme-elements' ),
				'selector'  => '{{WRAPPER}} .ac-link-inline',
				'condition' => array( 'show' => 'line' ),
			)
		);
		$this->add_responsive_control(
			'line_width',
			array(
				'label'      => esc_html__( 'Line width', 'acme-elements' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%' ),
				'range'      => array( 'px' => array( 'min' => 60, 'max' => 600 ) ),
				'selectors'  => array( '{{WRAPPER}} .ac-progress' => 'flex-basis: {{SIZE}}{{UNIT}};' ),
				'condition'  => array( 'show' => 'line' ),
			)
		);
		$this->end_controls_section();
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		if ( 'counter' === $s['show'] ) {
			echo '<div class="ac-count" aria-hidden="true"><b data-count>01</b><span data-total></span></div>';
			return;
		}
		echo '<div class="ac-ctrl">';
		if ( ! empty( $s['link_text'] ) && ! empty( $s['link']['url'] ) ) {
			$this->add_link_attributes( 'link', $s['link'] );
			$this->add_render_attribute( 'link', 'class', 'ac-link-inline' );
			echo '<a ' . $this->get_render_attribute_string( 'link' ) . '>' . esc_html( $s['link_text'] ) . '</a>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Elementor builds escaped attributes.
		}
		echo '<div class="ac-progress" aria-hidden="true"><span data-progress></span></div></div>';
	}
}
