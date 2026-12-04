<?php
/**
 * Hero Media: the hero photo as a real, art-directed <picture> (separate phone crop, srcset,
 * fetchpriority high), with an editable gradient overlay and the cursor light.
 * Elementor's background image can't do art direction or priority hints, which the hero's LCP needs.
 *
 * @package Acme_Elements
 */

namespace Acme_Elements\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Background;

defined( 'ABSPATH' ) || exit;

/**
 * Hero Media widget.
 */
class Hero_Media extends Widget_Base {

	public function get_name() {
		return 'ac-hero-media';
	}

	public function get_title() {
		return esc_html__( 'Hero Media', 'acme-elements' );
	}

	public function get_icon() {
		return 'eicon-image-rollover';
	}

	public function get_keywords() {
		return array( 'hero', 'image', 'picture', 'background', 'acme' );
	}

	protected function register_controls() {
		$this->start_controls_section( 'section_media', array( 'label' => esc_html__( 'Photo', 'acme-elements' ) ) );

		$this->add_control(
			'image',
			array(
				'label'   => esc_html__( 'Photo (desktop and tablet)', 'acme-elements' ),
				'type'    => Controls_Manager::MEDIA,
				'dynamic' => array( 'active' => true ),
				'default' => array( 'url' => \Elementor\Utils::get_placeholder_image_src() ),
			)
		);
		$this->add_control(
			'image_mobile',
			array(
				'label'       => esc_html__( 'Phone crop (optional)', 'acme-elements' ),
				'type'        => Controls_Manager::MEDIA,
				'dynamic'     => array( 'active' => true ),
				'description' => esc_html__( 'Shown below 768px. Leave empty to use the main photo.', 'acme-elements' ),
			)
		);
		$this->add_control(
			'alt',
			array(
				'label'       => esc_html__( 'Alternative text', 'acme-elements' ),
				'type'        => Controls_Manager::TEXT,
				'dynamic'     => array( 'active' => true ),
				'description' => esc_html__( 'Empty uses the Media Library alt text. Leave the library alt empty for a purely decorative hero.', 'acme-elements' ),
			)
		);
		$this->add_control(
			'priority',
			array(
				'label'       => esc_html__( 'Load first (LCP)', 'acme-elements' ),
				'type'        => Controls_Manager::SWITCHER,
				'default'     => 'yes',
				'description' => esc_html__( 'Loads the photo eagerly with high priority. Keep on for a hero at the top of the page.', 'acme-elements' ),
			)
		);
		$this->add_control(
			'light',
			array(
				'label'       => esc_html__( 'Cursor light', 'acme-elements' ),
				'type'        => Controls_Manager::SWITCHER,
				'default'     => 'yes',
				'description' => esc_html__( 'Soft light that follows the mouse when the section has Cursor-responsive hero on.', 'acme-elements' ),
			)
		);
		$this->end_controls_section();

		$this->start_controls_section(
			'section_style',
			array(
				'label' => esc_html__( 'Photo', 'acme-elements' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);
		$this->add_responsive_control(
			'focus_x',
			array(
				'label'      => esc_html__( 'Focal point X', 'acme-elements' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( '%' ),
				'range'      => array( '%' => array( 'min' => 0, 'max' => 100 ) ),
				'default'    => array( 'unit' => '%', 'size' => 50 ),
				'selectors'  => array( '{{WRAPPER}}' => '--ac-fx: {{SIZE}}%;' ),
			)
		);
		$this->add_responsive_control(
			'focus_y',
			array(
				'label'      => esc_html__( 'Focal point Y', 'acme-elements' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( '%' ),
				'range'      => array( '%' => array( 'min' => 0, 'max' => 100 ) ),
				'default'    => array( 'unit' => '%', 'size' => 50 ),
				'selectors'  => array( '{{WRAPPER}}' => '--ac-fy: {{SIZE}}%;' ),
			)
		);
		$this->add_control(
			'bg',
			array(
				'label'     => esc_html__( 'Colour behind the photo', 'acme-elements' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}}' => 'background-color: {{VALUE}};' ),
			)
		);
		$this->add_control(
			'overlay_heading',
			array(
				'label'     => esc_html__( 'Overlay', 'acme-elements' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'overlay',
				'types'    => array( 'classic', 'gradient' ),
				'exclude'  => array( 'image' ),
				'selector' => '{{WRAPPER}} .ac-hero-media__overlay',
			)
		);
		$this->add_control(
			'overlay_opacity',
			array(
				'label'     => esc_html__( 'Overlay opacity', 'acme-elements' ),
				'type'      => Controls_Manager::SLIDER,
				'range'     => array( 'px' => array( 'min' => 0, 'max' => 1, 'step' => 0.01 ) ),
				'selectors' => array( '{{WRAPPER}} .ac-hero-media__overlay' => 'opacity: {{SIZE}};' ),
			)
		);
		$this->add_control(
			'light_color',
			array(
				'label'     => esc_html__( 'Cursor light colour', 'acme-elements' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => 'rgba(169,203,234,0.16)',
				'selectors' => array( '{{WRAPPER}}' => '--ac-light: {{VALUE}};' ),
				'condition' => array( 'light' => 'yes' ),
				'separator' => 'before',
			)
		);
		$this->end_controls_section();
	}

	protected function render() {
		$s      = $this->get_settings_for_display();
		$attr   = array( 'data-hero-img' => '' );
		$attr  += 'yes' === $s['priority'] ? array( 'fetchpriority' => 'high', 'loading' => 'eager', 'decoding' => 'sync' ) : array( 'loading' => 'lazy' );
		if ( '' !== trim( (string) $s['alt'] ) ) {
			$attr['alt'] = $s['alt'];
		}
		$source = '';
		if ( ! empty( $s['image_mobile']['url'] ) ) {
			$m      = $s['image_mobile'];
			$srcset = ! empty( $m['id'] ) ? wp_get_attachment_image_srcset( $m['id'], 'full' ) : '';
			$source = '<source media="(max-width: 767px)" srcset="' . esc_attr( $srcset ? $srcset : $m['url'] ) . '" sizes="100vw">';
		}
		echo '<div class="ac-hero-media" data-hero-media><picture>' . $source . $this->image( $s['image'], '100vw', $attr ) . '</picture></div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built from escaped parts and wp_get_attachment_image().
		echo '<div class="ac-hero-media__overlay" aria-hidden="true"></div>';
		if ( 'yes' === $s['light'] ) {
			echo '<div class="ac-hero-media__light" data-hero-light aria-hidden="true"></div>';
		}
	}
}
