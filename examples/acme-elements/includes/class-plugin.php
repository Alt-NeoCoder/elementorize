<?php
/**
 * Plugin bootstrap: dependency checks, assets, font, widget category and widget registration.
 *
 * @package Acme_Elements
 */

namespace Acme_Elements;

defined( 'ABSPATH' ) || exit;

/**
 * Main plugin class.
 */
final class Plugin {

	/**
	 * Widget class files and class names, in the order they appear in the panel.
	 *
	 * @var array<string,string>
	 */
	const WIDGETS = array(
		'hero-media'      => 'Hero_Media',
		'site-navigation' => 'Site_Navigation',
		'row-progress'    => 'Row_Progress',
		'image-list'      => 'Image_List',
		'process-steps'   => 'Process_Steps',
		'section-nav'     => 'Section_Nav',
		'back-to-top'     => 'Back_To_Top',
	);

	/**
	 * Single instance.
	 *
	 * @var Plugin|null
	 */
	private static $instance = null;

	/**
	 * Returns the instance, creating it on first call (hooked to plugins_loaded).
	 *
	 * @return Plugin
	 */
	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Hooks everything up once Elementor is present and recent enough.
	 */
	private function __construct() {
		load_plugin_textdomain( 'acme-elements', false, dirname( plugin_basename( ACE_FILE ) ) . '/languages' );

		if ( ! did_action( 'elementor/loaded' ) ) {
			add_action( 'admin_notices', array( $this, 'notice_missing_elementor' ) );
			return;
		}
		if ( ! defined( 'ELEMENTOR_VERSION' ) || version_compare( ELEMENTOR_VERSION, ACE_MIN_ELEMENTOR, '<' ) ) {
			add_action( 'admin_notices', array( $this, 'notice_old_elementor' ) );
			return;
		}
		if ( ! defined( 'ELEMENTOR_PRO_VERSION' ) ) {
			add_action( 'admin_notices', array( $this, 'notice_missing_pro' ) );
		}

		require_once ACE_PATH . 'includes/class-motion.php';
		require_once ACE_PATH . 'includes/class-kit-tab.php';
		require_once ACE_PATH . 'includes/class-image-focus.php';
		require_once ACE_PATH . 'includes/class-kit-media.php';
		require_once ACE_PATH . 'includes/class-backdrop.php';
		new Motion();
		new Backdrop();
		new Image_Focus();
		new Kit_Media();

		add_action( 'init', array( $this, 'register_assets' ) );
		add_action( 'elementor/elements/categories_registered', array( $this, 'register_category' ) );
		add_action( 'elementor/widgets/register', array( $this, 'register_widgets' ) );
		add_action( 'elementor/kit/register_tabs', array( $this, 'register_kit_tab' ) );
		add_filter( 'elementor/icons_manager/additional_tabs', array( $this, 'icon_tab' ) );
		add_filter( 'elementor/fonts/groups', array( $this, 'font_group' ) );
		add_filter( 'elementor/fonts/additional_fonts', array( $this, 'fonts' ) );
		add_action( 'wp_head', array( $this, 'print_frontend_styles' ), 99 );
		add_action( 'wp_head', array( $this, 'preload_font' ), 2 );
		add_filter( 'wp_content_img_tag', array( $this, 'lazy_content_image' ), 20 );
		add_filter( 'big_image_size_threshold', array( $this, 'big_image_threshold' ) );
		add_action( 'elementor/page_templates/header-footer/before_content', array( $this, 'open_main' ) );
		add_action( 'elementor/page_templates/header-footer/after_content', array( $this, 'close_main' ) );
		add_action( 'elementor/editor/after_enqueue_styles', array( $this, 'enqueue_editor' ) );
		add_action( 'elementor/preview/enqueue_styles', array( $this, 'enqueue_frontend' ) );
	}

	/**
	 * Registers every script and style; widgets and motion controls enqueue only what a page uses.
	 */
	public function register_assets() {
		$url = ACE_URL . 'assets/';
		$ver = ACE_VERSION;
		if ( ! ( defined( 'SCRIPT_DEBUG' ) && SCRIPT_DEBUG ) && file_exists( ACE_PATH . 'assets/css/ac.min.css' ) ) {
			// One render-blocking file: font.css + ac-base.css + ac-widgets.css, minified by tools/build-css.py.
			// The three handles stay registered (as aliases) so anything that depends on them keeps working.
			wp_register_style( 'ace-base', $url . 'css/ac.min.css', array( 'elementor-frontend' ), $ver );
			wp_register_style( 'ace-font', false, array( 'ace-base' ), $ver );
			wp_register_style( 'ace-widgets', false, array( 'ace-base' ), $ver );
		} else {
			// SCRIPT_DEBUG, or no build yet: the readable sources, one file each.
			wp_register_style( 'ace-font', $url . 'css/font.css', array(), $ver );
			wp_register_style( 'ace-base', $url . 'css/ac-base.css', array( 'ace-font', 'elementor-frontend' ), $ver );
			wp_register_style( 'ace-widgets', $url . 'css/ac-widgets.css', array( 'ace-base' ), $ver );
		}

		wp_register_script( 'ace-lenis', $url . 'vendor/lenis.min.js', array(), '1.3.30', array( 'strategy' => 'defer', 'in_footer' => true ) );
		$lerp = self::setting( 'ac_smooth_lerp', array( 'size' => 0.1 ) );
		$lerp = is_array( $lerp ) ? ( $lerp['size'] ?? 0.1 ) : $lerp;
		$deps = array();
		if ( self::setting( 'ac_smooth_scroll', 'yes' ) === 'yes' ) {
			$deps[] = 'ace-lenis';
		}
		wp_register_script( 'ace-lattice', $url . 'js/ac-lattice.js', array(), $ver, array( 'strategy' => 'defer', 'in_footer' => true ) );
		wp_register_script( 'ace-front', $url . 'js/ac.js', $deps, $ver, array( 'strategy' => 'defer', 'in_footer' => true ) );
		wp_add_inline_script(
			'ace-front',
			'window.cfElements=' . wp_json_encode(
				array(
					'smooth' => self::setting( 'ac_smooth_scroll', 'yes' ) === 'yes',
					'lerp'   => min( 0.2, max( 0.05, (float) $lerp ) ),
					'blur'   => self::setting( 'ac_exit_blur', 'yes' ) === 'yes',
				)
			) . ';',
			'before'
		);
	}

	/**
	 * Reads a value from the active kit (Site Settings → Acme Motion).
	 *
	 * @param string $key     Control id.
	 * @param mixed  $default Fallback.
	 * @return mixed
	 */
	public static function setting( $key, $default ) {
		if ( ! class_exists( '\Elementor\Plugin' ) || empty( \Elementor\Plugin::$instance->kits_manager ) ) {
			return $default;
		}
		$value = \Elementor\Plugin::$instance->kits_manager->get_current_settings( $key );
		return ( null === $value || '' === $value ) ? $default : $value;
	}

	/**
	 * Font, base and widget styles on every front-end page (the kit's typography uses the font everywhere and
	 * the header carries the navigation widget). Enqueued late so they print after the theme reset and
	 * Elementor's widget styles they refine; the panel's per-element CSS still wins on specificity.
	 */
	public function enqueue_frontend() {
		wp_enqueue_style( 'ace-base' );
		wp_enqueue_style( 'ace-widgets' );
	}

	/**
	 * Front end: prints the plugin styles after the head's other stylesheets,
	 * so they follow the theme reset and Elementor's widget styles whatever order those were queued in.
	 */
	public function print_frontend_styles() {
		if ( is_admin() ) {
			return;
		}
		wp_print_styles( array( 'ace-base', 'ace-font', 'ace-widgets' ) );
	}

	/**
	 * Editor panel: widget icons.
	 */
	public function enqueue_editor() {
		wp_enqueue_style( 'ace-editor', ACE_URL . 'assets/css/editor.css', array(), ACE_VERSION );
	}

	/**
	 * Elementor's image loading optimisation leaves the first three content images without loading="lazy"
	 * (a fixed number). On this kit the hero photo comes from the Hero Media widget, which sets
	 * loading="eager" and fetchpriority="high" itself, so the content photos after it are all further down
	 * the page. Leaving them eager makes the browser decode them during the first seconds of the load.
	 * This marks content images lazy when nothing else has set a loading attribute or a high priority.
	 * Header images (Theme Builder) are not content images and are not touched.
	 *
	 * @param string $image The img tag.
	 * @return string
	 */
	public function lazy_content_image( $image ) {
		if ( is_admin() || false !== strpos( $image, ' loading=' ) || false !== strpos( $image, 'fetchpriority="high"' ) || false !== strpos( $image, 'data-hero-img' ) ) {
			return $image;
		}
		return str_replace( '<img ', '<img loading="lazy" ', $image );
	}

	/**
	 * Elementor's "Elementor Full Width" page template prints the page content with no main landmark,
	 * and Hello Elementor's skip link points to #content. Wrapping the content in <main id="content">
	 * gives screen readers the landmark and makes the skip link work. Only this page template fires these
	 * hooks; Hello's own templates already have their main element.
	 */
	public function open_main() {
		echo '<main id="content" class="ac-main" tabindex="-1">';
	}

	/**
	 * Closes the main landmark opened in open_main().
	 */
	public function close_main() {
		echo '</main>';
	}

	/**
	 * Preloads the one font file, so text paints in Host Grotesk without a late swap.
	 */
	public function preload_font() {
		printf(
			'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
			esc_url( ACE_URL . 'assets/fonts/host-grotesk-latin.woff2?ver=' . ACE_VERSION )
		);
	}

	/**
	 * Adds the "Acme Elements" panel category.
	 *
	 * @param \Elementor\Elements_Manager $manager Elements manager.
	 */
	public function register_category( $manager ) {
		$manager->add_category(
			'acme',
			array(
				'title' => esc_html__( 'Acme Elements', 'acme-elements' ),
				'icon'  => 'eicon-lock-user',
			)
		);
	}

	/**
	 * Registers the custom widgets.
	 *
	 * @param \Elementor\Widgets_Manager $manager Widgets manager.
	 */
	public function register_widgets( $manager ) {
		require_once ACE_PATH . 'widgets/class-widget-base.php';
		foreach ( self::WIDGETS as $file => $class ) {
			require_once ACE_PATH . 'widgets/class-' . $file . '.php';
			$fqcn = __NAMESPACE__ . '\\Widgets\\' . $class;
			$manager->register( new $fqcn() );
		}
	}

	/**
	 * Adds the Site Settings tab.
	 *
	 * @param \Elementor\Core\Kits\Documents\Kit $kit Active kit.
	 */
	public function register_kit_tab( $kit ) {
		$kit->register_tab( 'acme-motion', Kit_Tab::class );
	}

	/**
	 * "Acme Line" tab in every Elementor icon picker (Icon, Icon Box, Icon List, Button…).
	 *
	 * @param array $tabs Icon libraries.
	 * @return array
	 */
	public function icon_tab( $tabs ) {
		$tabs['ac-line'] = array(
			'name'          => 'ac-line',
			'label'         => esc_html__( 'Acme Line', 'acme-elements' ),
			'url'           => ACE_URL . 'assets/css/ac-icons.css',
			'enqueue'       => array(),
			'prefix'        => 'aci-',
			'displayPrefix' => 'aci',
			'labelIcon'     => 'aci aci-shield',
			'ver'           => ACE_VERSION,
			'fetchJson'     => ACE_URL . 'assets/icons/ac-line.json',
			'native'        => false,
		);
		return $tabs;
	}

	/**
	 * Font group shown in every typography control.
	 *
	 * @param array $groups Font groups.
	 * @return array
	 */
	public function font_group( $groups ) {
		return array( 'acme' => esc_html__( 'Acme (self-hosted)', 'acme-elements' ) ) + $groups;
	}

	/**
	 * Host Grotesk, served from this plugin (SIL Open Font License 1.1).
	 *
	 * @param array $fonts Additional fonts.
	 * @return array
	 */
	public function fonts( $fonts ) {
		$fonts['Host Grotesk'] = 'acme';
		return $fonts;
	}

	/**
	 * Admin notice: Elementor missing.
	 */
	public function notice_missing_elementor() {
		if ( ! current_user_can( 'activate_plugins' ) ) {
			return;
		}
		echo '<div class="notice notice-warning"><p>' . esc_html__( 'Acme Elements needs the Elementor plugin. Install and activate Elementor to use its widgets and motion controls.', 'acme-elements' ) . '</p></div>';
	}

	/**
	 * Admin notice: Elementor too old.
	 */
	public function notice_old_elementor() {
		if ( ! current_user_can( 'update_plugins' ) ) {
			return;
		}
		/* translators: %s: minimum Elementor version. */
		echo '<div class="notice notice-warning"><p>' . esc_html( sprintf( __( 'Acme Elements needs Elementor %s or newer. Update Elementor to use its widgets and motion controls.', 'acme-elements' ), ACE_MIN_ELEMENTOR ) ) . '</p></div>';
	}

	/**
	 * Admin notice: Elementor Pro missing (header, footer and form templates need it). Plugins screen only.
	 */
	public function notice_missing_pro() {
		$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
		if ( ! current_user_can( 'activate_plugins' ) || ! $screen || 'plugins' !== $screen->id ) {
			return;
		}
		echo '<div class="notice notice-info"><p>' . esc_html__( 'Acme Elements: the kit’s header, footer and enquiry forms use Elementor Pro (Theme Builder and Form widget). Activate your licensed Elementor Pro before importing the kit.', 'acme-elements' ) . '</p></div>';
	}

	/**
	 * Keeps uploads up to 3840px wide (4K heroes) instead of WordPress's 2560px cut-down.
	 * Larger uploads are still scaled to 3840. Phones and laptops still get the smaller srcset sizes.
	 *
	 * @param int|false $threshold Current threshold.
	 * @return int|false
	 */
	public function big_image_threshold( $threshold ) {
		return ( false === $threshold ) ? false : max( (int) $threshold, 3840 );
	}
}
