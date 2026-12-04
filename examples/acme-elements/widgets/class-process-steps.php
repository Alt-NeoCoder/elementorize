<?php
/**
 * Process Steps: numbered steps on a line that draws with the scroll.
 *
 * @package Acme_Elements
 */

namespace Acme_Elements\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Icons_Manager;
use Elementor\Repeater;

defined( 'ABSPATH' ) || exit;

/**
 * Process Steps widget.
 */
class Process_Steps extends Widget_Base {

	public function get_name() {
		return 'ac-process-steps';
	}

	public function get_title() {
		return esc_html__( 'Process Steps', 'acme-elements' );
	}

	public function get_icon() {
		return 'eicon-time-line';
	}

	public function get_keywords() {
		return array( 'steps', 'process', 'timeline', 'how', 'acme' );
	}

	protected function register_controls() {
		$this->start_controls_section( 'section_steps', array( 'label' => esc_html__( 'Steps', 'acme-elements' ) ) );
		$r = new Repeater();
		$r->add_control(
			'icon',
			array(
				'label' => esc_html__( 'Icon', 'acme-elements' ),
				'type'  => Controls_Manager::ICONS,
			)
		);
		$r->add_control(
			'title',
			array(
				'label'       => esc_html__( 'Title', 'acme-elements' ),
				'type'        => Controls_Manager::TEXT,
				'dynamic'     => array( 'active' => true ),
				'label_block' => true,
				'default'     => esc_html__( 'Step', 'acme-elements' ),
			)
		);
		$r->add_control(
			'text',
			array(
				'label'   => esc_html__( 'Text', 'acme-elements' ),
				'type'    => Controls_Manager::TEXTAREA,
				'dynamic' => array( 'active' => true ),
			)
		);
		$this->add_control(
			'steps',
			array(
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $r->get_controls(),
				'title_field' => '{{{ title }}}',
				'default'     => array(
					array( 'title' => esc_html__( 'First step', 'acme-elements' ) ),
					array( 'title' => esc_html__( 'Second step', 'acme-elements' ) ),
					array( 'title' => esc_html__( 'Third step', 'acme-elements' ) ),
					array( 'title' => esc_html__( 'Fourth step', 'acme-elements' ) ),
				),
			)
		);
		$this->add_control(
			'numbers',
			array(
				'label'   => esc_html__( 'Show numbers', 'acme-elements' ),
				'type'    => Controls_Manager::SWITCHER,
				'default' => 'yes',
			)
		);
		$this->end_controls_section();

		$this->start_controls_section(
			'section_style',
			array(
				'label' => esc_html__( 'Steps', 'acme-elements' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);
		$this->add_responsive_control(
			'columns',
			array(
				'label'     => esc_html__( 'Columns', 'acme-elements' ),
				'type'      => Controls_Manager::NUMBER,
				'min'       => 1,
				'max'       => 6,
				'selectors' => array( '{{WRAPPER}}' => '--ac-cols: {{VALUE}};' ),
			)
		);
		$this->add_responsive_control(
			'gap',
			array(
				'label'      => esc_html__( 'Column gap', 'acme-elements' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 80 ) ),
				'selectors'  => array( '{{WRAPPER}}' => '--ac-gap-x: {{SIZE}}{{UNIT}};' ),
			)
		);
		foreach ( array(
			'line_color'   => array( esc_html__( 'Line', 'acme-elements' ), '--ac-steps-line' ),
			'draw_color'   => array( esc_html__( 'Drawn line', 'acme-elements' ), '--ac-steps-draw' ),
			'number_color' => array( esc_html__( 'Numbers and titles', 'acme-elements' ), '--ac-steps-strong' ),
			'text_color'   => array( esc_html__( 'Text', 'acme-elements' ), '--ac-steps-text' ),
		) as $id => $c ) {
			$this->add_control(
				$id,
				array(
					'label'     => $c[0],
					'type'      => Controls_Manager::COLOR,
					'selectors' => array( '{{WRAPPER}}' => $c[1] . ': {{VALUE}};' ),
				)
			);
		}
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'num_type',
				'label'    => esc_html__( 'Number', 'acme-elements' ),
				'selector' => '{{WRAPPER}} .ac-steps__n',
			)
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'title_type',
				'label'    => esc_html__( 'Title', 'acme-elements' ),
				'selector' => '{{WRAPPER}} .ac-steps__title',
			)
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'text_type',
				'label'    => esc_html__( 'Text', 'acme-elements' ),
				'selector' => '{{WRAPPER}} .ac-steps__text',
			)
		);
		$this->add_control(
			'icon_size',
			array(
				'label'      => esc_html__( 'Icon size', 'acme-elements' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 12, 'max' => 48 ) ),
				'selectors'  => array( '{{WRAPPER}} .ac-steps__ic' => 'font-size: {{SIZE}}{{UNIT}};' ),
			)
		);
		$this->end_controls_section();
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		if ( empty( $s['steps'] ) ) {
			return;
		}
		echo '<ol class="ac-steps-list" data-steps><li class="ac-steps__rule" aria-hidden="true"><span data-steps-line></span></li>';
		foreach ( $s['steps'] as $n => $step ) {
			echo '<li class="ac-steps__item">';
			if ( 'yes' === $s['numbers'] ) {
				echo '<span class="ac-steps__n">' . esc_html( str_pad( (string) ( $n + 1 ), 2, '0', STR_PAD_LEFT ) ) . '</span>';
			}
			if ( ! empty( $step['icon']['value'] ) ) {
				echo '<span class="ac-steps__ic">';
				Icons_Manager::render_icon( $step['icon'], array( 'aria-hidden' => 'true' ) );
				echo '</span>';
			}
			echo '<b class="ac-steps__title">' . esc_html( $step['title'] ) . '</b>';
			if ( '' !== trim( (string) $step['text'] ) ) {
				echo '<span class="ac-steps__text">' . wp_kses_post( $step['text'] ) . '</span>';
			}
			echo '</li>';
		}
		echo '</ol>';
	}
}
