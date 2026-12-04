<?php
/**
 * Section Navigation: the "On this page" bar. Sticks under the header and marks the section in view.
 *
 * @package Acme_Elements
 */

namespace Acme_Elements\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Repeater;

defined( 'ABSPATH' ) || exit;

/**
 * Section Navigation widget.
 */
class Section_Nav extends Widget_Base {

	public function get_name() {
		return 'ac-section-nav';
	}

	public function get_title() {
		return esc_html__( 'Section Navigation', 'acme-elements' );
	}

	public function get_icon() {
		return 'eicon-anchor';
	}

	public function get_keywords() {
		return array( 'anchor', 'toc', 'on this page', 'sticky', 'acme' );
	}

	protected function register_controls() {
		$this->start_controls_section( 'section_links', array( 'label' => esc_html__( 'Links', 'acme-elements' ) ) );
		$this->add_control(
			'label',
			array(
				'label'   => esc_html__( 'Label', 'acme-elements' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( 'On this page', 'acme-elements' ),
			)
		);
		$r = new Repeater();
		$r->add_control(
			'text',
			array(
				'label'   => esc_html__( 'Text', 'acme-elements' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( 'Section', 'acme-elements' ),
			)
		);
		$r->add_control(
			'anchor',
			array(
				'label'       => esc_html__( 'Section ID', 'acme-elements' ),
				'type'        => Controls_Manager::TEXT,
				'description' => esc_html__( 'The CSS ID set on the section (Advanced → CSS ID), without #.', 'acme-elements' ),
			)
		);
		$this->add_control(
			'links',
			array(
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $r->get_controls(),
				'title_field' => '{{{ text }}}',
				'default'     => array( array( 'text' => esc_html__( 'Section', 'acme-elements' ), 'anchor' => 'section' ) ),
			)
		);
		$this->end_controls_section();

		$this->start_controls_section(
			'section_style',
			array(
				'label' => esc_html__( 'Bar', 'acme-elements' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);
		$this->add_control(
			'bg',
			array(
				'label'     => esc_html__( 'Background', 'acme-elements' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .ac-toc' => 'background-color: {{VALUE}};' ),
			)
		);
		$this->add_control(
			'color',
			array(
				'label'     => esc_html__( 'Link colour', 'acme-elements' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .ac-toc a' => 'color: {{VALUE}};' ),
			)
		);
		$this->add_control(
			'active',
			array(
				'label'     => esc_html__( 'Current section colour', 'acme-elements' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .ac-toc a[aria-current]' => 'color: {{VALUE}};' ),
			)
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'type',
				'selector' => '{{WRAPPER}} .ac-toc a, {{WRAPPER}} .ac-toc__label',
			)
		);
		$this->end_controls_section();
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		echo '<nav class="ac-toc" aria-label="' . esc_attr( $s['label'] ) . '" data-toc><div class="ac-toc__row" data-toc-row><span class="ac-toc__label">' . esc_html( $s['label'] ) . '</span><ul>';
		foreach ( (array) $s['links'] as $l ) {
			$a = sanitize_html_class( ltrim( (string) $l['anchor'], '#' ) );
			if ( $a ) {
				echo '<li><a href="#' . esc_attr( $a ) . '">' . esc_html( $l['text'] ) . '</a></li>';
			}
		}
		echo '</ul></div></nav>';
	}
}
