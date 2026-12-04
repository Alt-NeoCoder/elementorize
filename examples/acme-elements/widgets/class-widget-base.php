<?php
/**
 * Shared defaults for Acme widgets.
 *
 * @package Acme_Elements
 */

namespace Acme_Elements\Widgets;

use Elementor\Widget_Base as Elementor_Widget;

defined( 'ABSPATH' ) || exit;

/**
 * Base widget: category, assets and a helper for responsive images.
 */
abstract class Widget_Base extends Elementor_Widget {

	/**
	 * Category.
	 *
	 * @return string[]
	 */
	public function get_categories() {
		return array( 'acme' );
	}

	/**
	 * Styles every widget needs.
	 *
	 * @return string[]
	 */
	public function get_style_depends(): array {
		// The plugin prints its styles on every page, after Elementor's widget styles (see Plugin::enqueue_frontend).
		return array();
	}

	/**
	 * Behaviour script (also carries the motion layer).
	 *
	 * @return string[]
	 */
	public function get_script_depends(): array {
		return array( 'ace-front' );
	}

	/**
	 * Widgets keep their own wrapper markup lean.
	 *
	 * @return bool
	 */
	public function has_widget_inner_wrapper(): bool {
		return false;
	}

	/**
	 * Responsive <img> for a media control value: srcset and sizes from WordPress, alt from the
	 * Media Library unless an override is given. Falls back to the URL for external images.
	 *
	 * @param array  $media Media control value (id, url, alt).
	 * @param string $sizes Sizes attribute.
	 * @param array  $attr  Extra attributes.
	 * @return string
	 */
	protected function image( $media, $sizes, $attr = array() ) {
		if ( empty( $media['url'] ) ) {
			return '';
		}
		$attr = array_merge( array( 'sizes' => $sizes ), $attr );
		if ( ! empty( $media['id'] ) && wp_attachment_is_image( $media['id'] ) ) {
			if ( ! isset( $attr['alt'] ) ) {
				$attr['alt'] = get_post_meta( $media['id'], '_wp_attachment_image_alt', true );
			}
			return wp_get_attachment_image( $media['id'], 'full', false, $attr );
		}
		$attr['src'] = $media['url'];
		$attr['alt'] = isset( $attr['alt'] ) ? $attr['alt'] : ( $media['alt'] ?? '' );
		$html        = '<img';
		foreach ( $attr as $k => $v ) {
			$html .= ' ' . esc_attr( $k ) . '="' . esc_attr( $v ) . '"';
		}
		return $html . '>';
	}
}
