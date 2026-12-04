<?php
/**
 * Plugin Name:       Acme Elements
 * Plugin URI:        https://acme.example/
 * Description:       Custom Elementor widgets, native motion controls (no animation library; Lenis for smooth scrolling) and the self-hosted Host Grotesk font for the Acme Elementor kit.
 * Version:           1.0.8
 * Requires at least: 6.8
 * Requires PHP:      7.4
 * Requires Plugins:  elementor
 * Author:            Acme Corporation
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       acme-elements
 * Domain Path:       /languages
 * Elementor tested up to:     4.4.2
 * Elementor Pro tested up to: 4.4.2
 *
 * @package Acme_Elements
 */

defined( 'ABSPATH' ) || exit;

define( 'ACE_VERSION', '1.0.8' );
define( 'ACE_FILE', __FILE__ );
define( 'ACE_PATH', plugin_dir_path( __FILE__ ) );
define( 'ACE_URL', plugin_dir_url( __FILE__ ) );
define( 'ACE_MIN_ELEMENTOR', '3.24.0' );

require_once ACE_PATH . 'includes/class-plugin.php';

add_action( 'plugins_loaded', array( 'Acme_Elements\\Plugin', 'instance' ) );

/**
 * On activation: the kit's Global Colours and Global Fonts replace Elementor's default colours and fonts,
 * so those defaults are switched off (Elementor → Settings → General), unless the site already chose.
 */
function ace_activate() {
	foreach ( array( 'elementor_disable_color_schemes', 'elementor_disable_typography_schemes' ) as $option ) {
		if ( false === get_option( $option ) ) {
			update_option( $option, 'yes' );
		}
	}
}
register_activation_hook( __FILE__, 'ace_activate' );
