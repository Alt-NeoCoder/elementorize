<?php
/**
 * Focal point for the native Image widget: where a cropped (object-fit: cover) photo stays anchored.
 *
 * @package Acme_Elements
 */

namespace Acme_Elements;

use Elementor\Controls_Manager;

defined( 'ABSPATH' ) || exit;

/**
 * Adds "Focal point X / Y" to Image → Style → Image. The values become CSS variables the kit's
 * framed photos read as object-position, so editors move the crop without code.
 */
class Image_Focus {

	/**
	 * Hooks.
	 */
	public function __construct() {
		add_action( 'elementor/element/image/section_style_image/before_section_end', array( $this, 'add_controls' ) );
	}

	/**
	 * Adds the two responsive sliders.
	 *
	 * @param \Elementor\Widget_Base $element Image widget.
	 */
	public function add_controls( $element ) {
		if ( null !== $element->get_controls( 'ac_focus_x' ) ) {
			return;
		}
		$element->add_control(
			'ac_focus_heading',
			array(
				'label'     => esc_html__( 'Focal point (cropped photos)', 'acme-elements' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);
		$axes = array(
			'ac_focus_x' => array( esc_html__( 'Horizontal', 'acme-elements' ), '--ac-fx' ),
			'ac_focus_y' => array( esc_html__( 'Vertical', 'acme-elements' ), '--ac-fy' ),
		);
		foreach ( $axes as $id => $axis ) {
			$element->add_responsive_control(
				$id,
				array(
					'label'       => $axis[0],
					'type'        => Controls_Manager::SLIDER,
					'size_units'  => array( '%' ),
					'range'       => array(
						'%' => array(
							'min' => 0,
							'max' => 100,
						),
					),
					'description' => 'ac_focus_y' === $id ? esc_html__( 'Which part of the photo stays in view when its frame crops it. 50% / 50% is the centre.', 'acme-elements' ) : '',
					'selectors'   => array(
						'{{WRAPPER}}' => $axis[1] . ': {{SIZE}}%;',
					),
				)
			);
		}
	}
}
