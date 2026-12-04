<?php
/**
 * Image List: a list of rows beside a sticky photo; hovering, focusing (and in "Rows" layout,
 * scrolling to) a row brings up its photo. "Links" is the homepage industries index,
 * "Rows" the heading + text list on service pages. On phones each row shows its own photo.
 *
 * @package Acme_Elements
 */

namespace Acme_Elements\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Repeater;

defined( 'ABSPATH' ) || exit;

/**
 * Image List widget.
 */
class Image_List extends Widget_Base {

	public function get_name() {
		return 'ac-image-list';
	}

	public function get_title() {
		return esc_html__( 'Image List', 'acme-elements' );
	}

	public function get_icon() {
		return 'eicon-image-box';
	}

	public function get_keywords() {
		return array( 'list', 'image', 'hover', 'sticky', 'industries', 'acme' );
	}

	protected function register_controls() {
		$this->start_controls_section( 'section_items', array( 'label' => esc_html__( 'Items', 'acme-elements' ) ) );
		$this->add_control(
			'layout',
			array(
				'label'   => esc_html__( 'Layout', 'acme-elements' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'links',
				'options' => array(
					'links' => esc_html__( 'Links (large label and arrow)', 'acme-elements' ),
					'rows'  => esc_html__( 'Rows (heading and text)', 'acme-elements' ),
				),
			)
		);
		$r = new Repeater();
		$r->add_control(
			'image',
			array(
				'label'   => esc_html__( 'Photo', 'acme-elements' ),
				'type'    => Controls_Manager::MEDIA,
				'dynamic' => array( 'active' => true ),
				'default' => array( 'url' => \Elementor\Utils::get_placeholder_image_src() ),
			)
		);
		$r->add_control(
			'title',
			array(
				'label'       => esc_html__( 'Title', 'acme-elements' ),
				'type'        => Controls_Manager::TEXT,
				'dynamic'     => array( 'active' => true ),
				'label_block' => true,
				'default'     => esc_html__( 'Item', 'acme-elements' ),
			)
		);
		$r->add_control(
			'text',
			array(
				'label'   => esc_html__( 'Text (Rows layout)', 'acme-elements' ),
				'type'    => Controls_Manager::TEXTAREA,
				'dynamic' => array( 'active' => true ),
			)
		);
		$r->add_control(
			'link',
			array(
				'label'   => esc_html__( 'Link (Links layout)', 'acme-elements' ),
				'type'    => Controls_Manager::URL,
				'dynamic' => array( 'active' => true ),
			)
		);
		$this->add_control(
			'items',
			array(
				'label'       => esc_html__( 'Items', 'acme-elements' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $r->get_controls(),
				'title_field' => '{{{ title }}}',
				'default'     => array(
					array( 'title' => esc_html__( 'First item', 'acme-elements' ) ),
					array( 'title' => esc_html__( 'Second item', 'acme-elements' ) ),
				),
			)
		);
		$this->add_control(
			'title_tag',
			array(
				'label'     => esc_html__( 'Title tag (Rows layout)', 'acme-elements' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'h3',
				'options'   => array( 'h2' => 'H2', 'h3' => 'H3', 'h4' => 'H4', 'p' => 'p' ),
				'condition' => array( 'layout' => 'rows' ),
			)
		);
		$this->add_control(
			'scroll',
			array(
				'label'       => esc_html__( 'Follow the scroll', 'acme-elements' ),
				'type'        => Controls_Manager::SWITCHER,
				'default'     => '',
				'description' => esc_html__( 'Desktop and tablet: the row crossing the middle of the screen is shown.', 'acme-elements' ),
			)
		);
		$this->add_control(
			'sizes',
			array(
				'label'       => esc_html__( 'Photo sizes attribute', 'acme-elements' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => '(max-width: 1100px) 40vw, 38vw',
				'description' => esc_html__( 'How wide the photo shows, so browsers pick the right file.', 'acme-elements' ),
			)
		);
		$this->end_controls_section();

		$this->start_controls_section(
			'section_style',
			array(
				'label' => esc_html__( 'Layout', 'acme-elements' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);
		$this->add_responsive_control(
			'stage_ratio',
			array(
				'label'       => esc_html__( 'Photo aspect ratio', 'acme-elements' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => '4/5',
				'options'     => array( '1/1' => '1:1', '4/5' => '4:5', '3/4' => '3:4', '2/3' => '2:3', '4/3' => '4:3', '16/9' => '16:9' ),
				'selectors'   => array( '{{WRAPPER}}' => '--ac-stage-ar: {{VALUE}};' ),
			)
		);
		$this->add_responsive_control(
			'stage_cols',
			array(
				'label'      => esc_html__( 'Photo column width', 'acme-elements' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( '%' ),
				'range'      => array( '%' => array( 'min' => 25, 'max' => 60 ) ),
				'selectors'  => array( '{{WRAPPER}}' => '--ac-stage-w: {{SIZE}}%;' ),
			)
		);
		$this->add_control(
			'stage_top',
			array(
				'label'      => esc_html__( 'Sticky offset', 'acme-elements' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 240 ) ),
				'selectors'  => array( '{{WRAPPER}}' => '--ac-stage-top: {{SIZE}}{{UNIT}};' ),
			)
		);
		$this->add_control(
			'line',
			array(
				'label'     => esc_html__( 'Divider', 'acme-elements' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}}' => '--ac-line: {{VALUE}};' ),
			)
		);
		$this->add_control(
			'idle',
			array(
				'label'     => esc_html__( 'Title colour', 'acme-elements' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}}' => '--ac-il-idle: {{VALUE}};' ),
			)
		);
		$this->add_control(
			'active',
			array(
				'label'     => esc_html__( 'Active title colour', 'acme-elements' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}}' => '--ac-il-active: {{VALUE}};' ),
			)
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'title_type',
				'label'    => esc_html__( 'Title', 'acme-elements' ),
				'selector' => '{{WRAPPER}} .ac-il__title',
			)
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'      => 'text_type',
				'label'     => esc_html__( 'Text', 'acme-elements' ),
				'selector'  => '{{WRAPPER}} .ac-il__text',
				'condition' => array( 'layout' => 'rows' ),
			)
		);
		$this->end_controls_section();
	}

	protected function render() {
		$s     = $this->get_settings_for_display();
		$items = $s['items'];
		if ( ! $items ) {
			return;
		}
		$rows = 'rows' === $s['layout'];
		$tag  = in_array( $s['title_tag'], array( 'h2', 'h3', 'h4', 'p' ), true ) ? $s['title_tag'] : 'h3';
		$this->add_render_attribute( 'box', array( 'class' => 'ac-il ac-il--' . ( $rows ? 'rows' : 'links' ), 'data-ind' => '' ) );
		if ( 'yes' === $s['scroll'] ) {
			$this->add_render_attribute( 'box', 'data-ind-scroll', '' );
		}
		echo '<div ' . $this->get_render_attribute_string( 'box' ) . '><div class="ac-il__stage" data-ind-stage aria-hidden="true">'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		foreach ( $items as $i => $item ) {
			echo $this->image( $item['image'], $s['sizes'], array( 'alt' => '', 'loading' => 'lazy', 'class' => 0 === $i ? 'is-on' : '' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}
		echo '</div><ul class="ac-il__list">';
		foreach ( $items as $i => $item ) {
			$own = $this->image( $item['image'], '92vw', array( 'loading' => 'lazy', 'class' => 'ac-il__own' ) );
			$on  = 0 === $i ? ' is-on' : '';
			if ( $rows ) {
				echo '<li class="ac-il__item' . esc_attr( $on ) . '" data-ind-item tabindex="0">' . $own . '<' . $tag . ' class="ac-il__title">' . esc_html( $item['title'] ) . '</' . $tag . '>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				if ( '' !== trim( (string) $item['text'] ) ) {
					echo '<p class="ac-il__text">' . wp_kses_post( $item['text'] ) . '</p>';
				}
				echo '</li>';
				continue;
			}
			$key = 'link' . $i;
			if ( ! empty( $item['link']['url'] ) ) {
				$this->add_link_attributes( $key, $item['link'] );
			}
			$this->add_render_attribute( $key, array( 'class' => 'ac-il__item', 'data-ind-item' => '' ) );
			$open = empty( $item['link']['url'] ) ? '<span tabindex="0" ' : '<a ';
			$end  = empty( $item['link']['url'] ) ? '</span>' : '</a>';
			echo '<li>' . $open . $this->get_render_attribute_string( $key ) . '>' . $own . '<span class="ac-il__title">' . esc_html( $item['title'] ) . '</span>' . $end . '</li>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}
		echo '</ul></div>';
	}
}
