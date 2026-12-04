<?php
/**
 * "Acme Motion Effects" section on the Advanced tab of every container and widget.
 * Controls print data attributes that assets/js/ac.js reads; nothing runs unless an effect is on.
 *
 * @package Acme_Elements
 */

namespace Acme_Elements;

use Elementor\Controls_Manager;
use Elementor\Element_Base;

defined( 'ABSPATH' ) || exit;

/**
 * Motion controls.
 */
class Motion {

	/**
	 * Hooks.
	 */
	public function __construct() {
		add_action( 'elementor/element/common/_section_style/after_section_end', array( $this, 'add_controls' ) );
		add_action( 'elementor/element/common-optimized/_section_style/after_section_end', array( $this, 'add_controls' ) );
		add_action( 'elementor/element/container/section_layout/after_section_end', array( $this, 'add_controls' ) );
		add_action( 'elementor/frontend/before_render', array( $this, 'before_render' ) );
	}

	/**
	 * Adds the section. Container-only effects (hero, horizontal row, smart header) are added for containers.
	 *
	 * @param Element_Base $element Container or widget.
	 */
	public function add_controls( $element ) {
		// The optimized widget stack extends the common one, so both hooks can reach the same stack.
		if ( null !== $element->get_controls( 'ac_motion_section' ) ) {
			return;
		}
		$is_container = 'container' === $element->get_name();

		$element->start_controls_section(
			'ac_motion_section',
			array(
				'label' => esc_html__( 'Acme Motion Effects', 'acme-elements' ),
				'tab'   => Controls_Manager::TAB_ADVANCED,
			)
		);

		$element->add_control(
			'ac_motion_note',
			array(
				'type'            => Controls_Manager::RAW_HTML,
				'raw'             => esc_html__( 'Effects play on the live page only. In the editor everything stays still and selectable. Reduced-motion visitors see the final layout.', 'acme-elements' ),
				'content_classes' => 'elementor-descriptor',
			)
		);

		/* Entrance reveal */
		$element->add_control(
			'ac_reveal',
			array(
				'label'   => esc_html__( 'Entrance', 'acme-elements' ),
				'type'    => Controls_Manager::SELECT,
				'default' => '',
				'options' => array(
					''        => esc_html__( 'None', 'acme-elements' ),
					'text'    => esc_html__( 'Fade and rise', 'acme-elements' ),
					'heading' => esc_html__( 'Heading line mask', 'acme-elements' ),
					'image'   => esc_html__( 'Image unmask', 'acme-elements' ),
					'hero'    => esc_html__( 'Hero entrance (on load)', 'acme-elements' ),
				),
			)
		);
		$reveal_on = array( 'ac_reveal!' => '' );
		$element->add_control(
			'ac_reveal_duration',
			array(
				'label'       => esc_html__( 'Duration (s)', 'acme-elements' ),
				'type'        => Controls_Manager::NUMBER,
				'min'         => 0.1,
				'max'         => 3,
				'step'        => 0.05,
				'placeholder' => '0.7',
				'description' => esc_html__( 'Defaults: rise 0.7, heading 0.8, image 1.0.', 'acme-elements' ),
				'condition'   => $reveal_on,
			)
		);
		$element->add_control(
			'ac_reveal_delay',
			array(
				'label'     => esc_html__( 'Delay (s)', 'acme-elements' ),
				'type'      => Controls_Manager::NUMBER,
				'min'       => 0,
				'max'       => 3,
				'step'      => 0.05,
				'condition' => $reveal_on,
			)
		);
		$element->add_control(
			'ac_reveal_distance',
			array(
				'label'       => esc_html__( 'Rise distance (px)', 'acme-elements' ),
				'type'        => Controls_Manager::NUMBER,
				'min'         => 0,
				'max'         => 120,
				'placeholder' => '24',
				'condition'   => array( 'ac_reveal' => array( 'text', 'heading', 'hero' ) ),
			)
		);
		$element->add_control(
			'ac_reveal_ease',
			array(
				'label'     => esc_html__( 'Easing', 'acme-elements' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => '',
				'options'   => array(
					''              => esc_html__( 'Default (power3.out)', 'acme-elements' ),
					'power2.out'    => 'power2.out',
					'power4.out'    => 'power4.out',
					'expo.out'      => 'expo.out',
					'sine.out'      => 'sine.out',
					'power3.inOut'  => 'power3.inOut',
				),
				'condition' => array( 'ac_reveal' => array( 'text', 'heading', 'hero' ) ),
			)
		);
		$element->add_control(
			'ac_reveal_start',
			array(
				'label'       => esc_html__( 'Starts when', 'acme-elements' ),
				'type'        => Controls_Manager::TEXT,
				'placeholder' => 'top 82%',
				'description' => esc_html__( 'When the effect starts: the element edge, then the screen position it reaches (for example "top 85%").', 'acme-elements' ),
				'condition'   => array( 'ac_reveal' => 'image' ),
			)
		);

		/* Scroll effects */
		$element->add_control(
			'ac_parallax',
			array(
				'label'        => esc_html__( 'Photo parallax', 'acme-elements' ),
				'type'         => Controls_Manager::SWITCHER,
				'separator'    => 'before',
				'description'  => esc_html__( 'The photo inside drifts against the scroll (desktop full, tablet half, phones off).', 'acme-elements' ),
			)
		);
		$element->add_control(
			'ac_parallax_amount',
			array(
				'label'       => esc_html__( 'Parallax distance (%)', 'acme-elements' ),
				'type'        => Controls_Manager::NUMBER,
				'min'         => 1,
				'max'         => 20,
				'placeholder' => '6',
				'condition'   => array( 'ac_parallax' => 'yes' ),
			)
		);
		$element->add_control(
			'ac_depth',
			array(
				'label'       => esc_html__( 'Depth', 'acme-elements' ),
				'type'        => Controls_Manager::NUMBER,
				'min'         => 0,
				'max'         => 0.4,
				'step'        => 0.01,
				'description' => esc_html__( 'Moves the block slightly against the scroll. 0.08–0.12 is the approved range; empty is off.', 'acme-elements' ),
			)
		);
		$element->add_control(
			'ac_blur',
			array(
				'label'        => esc_html__( 'Exit blur', 'acme-elements' ),
				'type'         => Controls_Manager::SWITCHER,
				'description'  => esc_html__( 'Softens this photo layer as it leaves the top of the screen. Use on photos only, never on text, buttons or forms.', 'acme-elements' ),
			)
		);
		foreach ( array(
			'desktop' => array( esc_html__( 'Blur desktop (px)', 'acme-elements' ), 4 ),
			'tablet'  => array( esc_html__( 'Blur tablet (px)', 'acme-elements' ), 2.5 ),
			'mobile'  => array( esc_html__( 'Blur phone (px)', 'acme-elements' ), 1.5 ),
		) as $device => $args ) {
			$element->add_control(
				'ac_blur_' . $device,
				array(
					'label'       => $args[0],
					'type'        => Controls_Manager::NUMBER,
					'min'         => 0,
					'max'         => 12,
					'step'        => 0.5,
					'placeholder' => (string) $args[1],
					'condition'   => array( 'ac_blur' => 'yes' ),
				)
			);
		}

		if ( $is_container ) {
			$element->add_control(
				'ac_expand',
				array(
					'label'        => esc_html__( 'Section opens out', 'acme-elements' ),
					'type'         => Controls_Manager::SWITCHER,
					'separator'    => 'before',
					'description'  => esc_html__( 'A full-width section grows from a slightly inset frame as it enters.', 'acme-elements' ),
				)
			);
			$element->add_control(
				'ac_expand_inset',
				array(
					'label'       => esc_html__( 'Start inset (%)', 'acme-elements' ),
					'type'        => Controls_Manager::NUMBER,
					'min'         => 1,
					'max'         => 12,
					'placeholder' => '4',
					'condition'   => array( 'ac_expand' => 'yes' ),
				)
			);

			/* Hero */
			$element->add_control(
				'ac_hero',
				array(
					'label'        => esc_html__( 'Cursor-responsive hero', 'acme-elements' ),
					'type'         => Controls_Manager::SWITCHER,
					'separator'    => 'before',
					'prefix_class' => 'ac-hero-',
					'description'  => esc_html__( 'Turn on for the hero section that holds a Hero Media widget: photo settles in on load, follows the mouse in depth and sinks as the page scrolls. Mouse only; touch screens get the scroll part.', 'acme-elements' ),
				)
			);
			$element->add_control(
				'ac_cursor_intensity',
				array(
					'label'     => esc_html__( 'Cursor intensity', 'acme-elements' ),
					'type'      => Controls_Manager::SLIDER,
					'range'     => array( 'px' => array( 'min' => 0, 'max' => 2, 'step' => 0.1 ) ),
					'default'   => array( 'size' => 1 ),
					'condition' => array( 'ac_hero' => 'yes' ),
				)
			);
		}

		$element->add_control(
			'ac_hero_layer',
			array(
				'label'       => esc_html__( 'Hero layer', 'acme-elements' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => '',
				'separator'   => $is_container ? 'default' : 'before',
				'options'     => array(
					''     => esc_html__( 'None', 'acme-elements' ),
					'copy' => esc_html__( 'Copy (follows cursor, drifts up)', 'acme-elements' ),
					'deco' => esc_html__( 'Detail (follows cursor further)', 'acme-elements' ),
				),
				'description' => esc_html__( 'Only inside a cursor-responsive hero.', 'acme-elements' ),
			)
		);

		if ( $is_container ) {
			/* Horizontal row */
			$element->add_control(
				'ac_rail',
				array(
					'label'        => esc_html__( 'Horizontal scroll row', 'acme-elements' ),
					'type'         => Controls_Manager::SWITCHER,
					'separator'    => 'before',
					'prefix_class' => 'ac-rail-',
					'description'  => esc_html__( 'Turn on for the container that holds the cards. Its top-level section pins and vertical scrolling moves the cards right to left; the distance is measured from the cards, however many there are. Without motion it is a swipeable row.', 'acme-elements' ),
				)
			);
			$element->add_control(
				'ac_rail_scrub',
				array(
					'label'       => esc_html__( 'Scrub smoothing (s)', 'acme-elements' ),
					'type'        => Controls_Manager::NUMBER,
					'min'         => 0,
					'max'         => 2,
					'step'        => 0.1,
					'placeholder' => '0.8',
					'condition'   => array( 'ac_rail' => 'yes' ),
				)
			);
			$element->add_responsive_control(
				'ac_rail_cards',
				array(
					'label'          => esc_html__( 'Cards across', 'acme-elements' ),
					'type'           => Controls_Manager::NUMBER,
					'min'            => 1,
					'max'            => 6,
					'step'           => 0.05,
					'placeholder'    => '3.25',
					'description'    => esc_html__( 'Including the peek of the next card.', 'acme-elements' ),
					'selectors'      => array( '{{WRAPPER}}' => '--n: {{VALUE}};' ),
					'condition'      => array( 'ac_rail' => 'yes' ),
				)
			);
			$element->add_responsive_control(
				'ac_rail_ratio',
				array(
					'label'       => esc_html__( 'Photo aspect ratio (width ÷ height)', 'acme-elements' ),
					'type'        => Controls_Manager::NUMBER,
					'min'         => 0.5,
					'max'         => 3,
					'step'        => 0.01,
					'placeholder' => '1.78',
					'selectors'   => array( '{{WRAPPER}}' => '--ar: {{VALUE}};' ),
					'condition'   => array( 'ac_rail' => 'yes' ),
				)
			);
			$element->add_responsive_control(
				'ac_rail_text',
				array(
					'label'       => esc_html__( 'Card text height (px)', 'acme-elements' ),
					'type'        => Controls_Manager::NUMBER,
					'min'         => 120,
					'max'         => 500,
					'placeholder' => '300',
					'description' => esc_html__( 'Room kept for the words under each photo while pinned.', 'acme-elements' ),
					'selectors'   => array( '{{WRAPPER}}' => '--t: {{VALUE}}px;' ),
					'condition'   => array( 'ac_rail' => 'yes' ),
				)
			);

			/* Smart header */
			$element->add_control(
				'ac_header',
				array(
					'label'        => esc_html__( 'Smart header', 'acme-elements' ),
					'type'         => Controls_Manager::SWITCHER,
					'separator'    => 'before',
					'prefix_class' => 'ac-header-',
					'description'  => esc_html__( 'For the top container of the Theme Builder header: fixed, transparent over the hero, solid while scrolling, slides away when idle.', 'acme-elements' ),
				)
			);
			$element->add_control(
				'ac_header_idle',
				array(
					'label'       => esc_html__( 'Hide after idle (ms)', 'acme-elements' ),
					'type'        => Controls_Manager::NUMBER,
					'min'         => 0,
					'max'         => 10000,
					'step'        => 100,
					'placeholder' => '2000',
					'description' => esc_html__( '0 keeps it shown.', 'acme-elements' ),
					'condition'   => array( 'ac_header' => 'yes' ),
				)
			);
			$element->add_control(
				'ac_header_solid_bg',
				array(
					'label'     => esc_html__( 'Scrolled background', 'acme-elements' ),
					'type'      => Controls_Manager::COLOR,
					'selectors' => array( '{{WRAPPER}}.is-solid' => '--ac-hdr-solid: {{VALUE}};' ),
					'condition' => array( 'ac_header' => 'yes' ),
				)
			);
			$element->add_control(
				'ac_header_solid_fg',
				array(
					'label'     => esc_html__( 'Scrolled text colour', 'acme-elements' ),
					'type'      => Controls_Manager::COLOR,
					'selectors' => array( '{{WRAPPER}}.is-solid' => '--ac-hdr-solid-fg: {{VALUE}};' ),
					'condition' => array( 'ac_header' => 'yes' ),
				)
			);
		}

		$element->end_controls_section();
	}

	/**
	 * Prints the attributes for the effects that are on, and enqueues the script once.
	 *
	 * @param Element_Base $element Element about to render.
	 */
	public function before_render( $element ) {
		$s     = $element->get_settings_for_display();
		$attrs = array();
		$num   = function ( $key ) use ( $s ) {
			return isset( $s[ $key ] ) && '' !== $s[ $key ] && null !== $s[ $key ] ? (string) (float) $s[ $key ] : null;
		};

		if ( ! empty( $s['ac_reveal'] ) ) {
			$attrs['data-reveal']   = $s['ac_reveal'];
			$attrs['data-ac-dur']   = $num( 'ac_reveal_duration' );
			$attrs['data-ac-delay'] = $num( 'ac_reveal_delay' );
			$attrs['data-ac-dist']  = $num( 'ac_reveal_distance' );
			$attrs['data-ac-ease']  = empty( $s['ac_reveal_ease'] ) ? null : $s['ac_reveal_ease'];
			$attrs['data-ac-start'] = empty( $s['ac_reveal_start'] ) ? null : $s['ac_reveal_start'];
		}
		if ( ! empty( $s['ac_parallax'] ) && 'yes' === $s['ac_parallax'] ) {
			$attrs['data-parallax'] = $num( 'ac_parallax_amount' ) ?? ( 'image' === ( $s['ac_reveal'] ?? '' ) ? '5' : '6' );
		}
		if ( null !== $num( 'ac_depth' ) && (float) $s['ac_depth'] > 0 ) {
			$attrs['data-depth'] = $num( 'ac_depth' );
		}
		if ( ! empty( $s['ac_blur'] ) && 'yes' === $s['ac_blur'] ) {
			$attrs['data-blur'] = implode( ',', array( $num( 'ac_blur_desktop' ) ?? '4', $num( 'ac_blur_tablet' ) ?? '2.5', $num( 'ac_blur_mobile' ) ?? '1.5' ) );
		}
		if ( ! empty( $s['ac_expand'] ) && 'yes' === $s['ac_expand'] ) {
			$attrs['data-expand'] = $num( 'ac_expand_inset' ) ?? '4';
		}
		if ( ! empty( $s['ac_hero'] ) && 'yes' === $s['ac_hero'] ) {
			$attrs['data-hero']      = '';
			$attrs['data-ac-cursor'] = isset( $s['ac_cursor_intensity']['size'] ) && '' !== $s['ac_cursor_intensity']['size'] ? (string) (float) $s['ac_cursor_intensity']['size'] : '1';
		}
		if ( ! empty( $s['ac_hero_layer'] ) ) {
			$attrs[ 'copy' === $s['ac_hero_layer'] ? 'data-hero-copy' : 'data-hero-deco' ] = '';
		}
		if ( ! empty( $s['ac_rail'] ) && 'yes' === $s['ac_rail'] ) {
			$attrs['data-rail']     = '';
			$attrs['data-ac-scrub'] = $num( 'ac_rail_scrub' );
		}
		if ( ! empty( $s['ac_header'] ) && 'yes' === $s['ac_header'] ) {
			$attrs['data-hdr']     = '';
			$attrs['data-ac-idle'] = $num( 'ac_header_idle' );
		}

		$attrs = array_filter(
			$attrs,
			function ( $v ) {
				return null !== $v;
			}
		);
		if ( ! $attrs ) {
			return;
		}
		$element->add_render_attribute( '_wrapper', $attrs );
		wp_enqueue_script( 'ace-front' );
	}
}
