<?php
/**
 * Builds the Acme site in a local WordPress from elementor/build (output of build-kit.py):
 * kit settings (global colours, global fonts, breakpoints, layout, buttons), pages, header and footer
 * Theme Builder templates with display conditions, the main menu, saved section templates and the front page.
 * Idempotent: pages and templates are found by slug and updated in place.
 *
 * Usage: wp eval-file import-site.php <build-dir> --user=<admin>
 *
 * @package Acme_Elements
 */

use Elementor\Plugin;

defined( 'ABSPATH' ) || exit;

$build = rtrim( $args[0] ?? '', '/\\' );
if ( ! $build || ! is_dir( $build ) ) {
	WP_CLI::error( 'Pass the build directory.' );
}
$read = function ( $f ) use ( $build ) {
	$j = json_decode( file_get_contents( $build . '/' . $f ), true ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
	if ( null === $j ) {
		WP_CLI::error( 'Bad JSON: ' . $f );
	}
	return $j;
};

/* ---------- 1. Kit: Site Settings ---------- */
$px    = fn( $n ) => array( 'unit' => 'px', 'size' => $n, 'sizes' => array() );
$em    = fn( $n ) => array( 'unit' => 'em', 'size' => $n, 'sizes' => array() );
$lh    = fn( $n ) => array( 'unit' => 'custom', 'size' => (string) $n, 'sizes' => array() );
$cu    = fn( $v ) => array( 'unit' => 'custom', 'size' => $v, 'sizes' => array() );
$typo  = function ( $id, $title, $size, $weight, $lh, $ls, $extra = array() ) use ( $em ) {
	return array_merge(
		array(
			'_id'                        => $id,
			'title'                      => $title,
			'typography_typography'      => 'custom',
			'typography_font_family'     => 'Host Grotesk',
			'typography_font_size'       => $size,
			'typography_font_weight'     => $weight,
			'typography_line_height'     => $lh,
			'typography_letter_spacing'  => $ls,
		),
		$extra
	);
};
$kit_settings = array(
	'system_colors'        => array(
		array( '_id' => 'primary', 'title' => 'Corporate Blue', 'color' => '#1769AA' ),
		array( '_id' => 'secondary', 'title' => 'Deep Blue', 'color' => '#102A43' ),
		array( '_id' => 'text', 'title' => 'Body Text', 'color' => '#33475B' ),
		array( '_id' => 'accent', 'title' => 'Acid (primary button)', 'color' => '#C6FF00' ),
	),
	'custom_colors'        => array(
		array( '_id' => 'cfink', 'title' => 'Navy Night', 'color' => '#0B1B2B' ),
		array( '_id' => 'cfbluedeep', 'title' => 'Drench Blue', 'color' => '#0E4A80' ),
		array( '_id' => 'cfsky', 'title' => 'Sky (on dark)', 'color' => '#A9CBEA' ),
		array( '_id' => 'cftone', 'title' => 'Tone Grey', 'color' => '#637387' ),
		array( '_id' => 'cfline', 'title' => 'Line', 'color' => '#D9E1E9' ),
		array( '_id' => 'cfmist', 'title' => 'Mist', 'color' => '#F2F5F8' ),
		array( '_id' => 'cfacidpress', 'title' => 'Acid (pressed)', 'color' => '#B4EA00' ),
		array( '_id' => 'cfwhite', 'title' => 'White', 'color' => '#FFFFFF' ),
	),
	'system_typography'    => array(
		$typo( 'primary', 'Display', $cu( 'clamp(2.4rem, 1.2rem + 3.6vw, 4.75rem)' ), '400', $lh( 1.02 ), $em( -0.035 ) ),
		$typo( 'secondary', 'Title', $cu( 'clamp(1.6rem, 1.1rem + 1.4vw, 2.5rem)' ), '400', $lh( 1.08 ), $em( -0.025 ) ),
		$typo( 'text', 'Body', $px( 17 ), '400', $lh( 1.6 ), $em( 0 ), array( 'typography_font_size_mobile' => $px( 16 ) ) ),
		$typo( 'accent', 'Button', $cu( '.95rem' ), '500', $lh( 1 ), $em( -0.005 ) ),
	),
	'custom_typography'    => array(
		$typo( 'cfhero', 'Hero', $cu( 'clamp(3rem, 1.2rem + 4.9vw, 6rem)' ), '400', $lh( 0.98 ), $em( -0.04 ) ),
		$typo( 'cfheroin', 'Hero (inner pages)', $cu( 'clamp(2.6rem, 1.1rem + 4.2vw, 5.4rem)' ), '400', $lh( 0.98 ), $em( -0.04 ), array( 'typography_font_size_mobile' => $cu( 'clamp(2.3rem, 1.4rem + 4.4vw, 3.2rem)' ) ) ),
		$typo( 'cfxl', 'Display XL', $cu( 'clamp(2.6rem, 1.2rem + 4.4vw, 5.5rem)' ), '400', $lh( 1.02 ), $em( -0.035 ) ),
		$typo( 'cfdispsm', 'Display Small', $cu( 'clamp(2.1rem, 1.2rem + 2.6vw, 3.6rem)' ), '400', $lh( 1.02 ), $em( -0.035 ) ),
		$typo( 'cfclose', 'Closing Title', $cu( 'clamp(2.2rem, 1.2rem + 3vw, 4.25rem)' ), '400', $lh( 1.02 ), $em( -0.035 ) ),
		$typo( 'cfcard', 'Card Title', $cu( 'clamp(1.45rem, 1.1rem + .9vw, 1.85rem)' ), '400', $lh( 1.1 ), $em( -0.025 ) ),
		$typo( 'cflead', 'Lead', $cu( 'clamp(1.15rem, 1rem + .4vw, 1.375rem)' ), '400', $lh( 1.45 ), $em( -0.01 ) ),
	),
	'default_generic_fonts' => 'Helvetica Neue, Arial, sans-serif',
	'__globals__'          => array(
		'body_color'                    => 'globals/colors?id=cfink',
		'body_typography_typography'    => 'globals/typography?id=text',
		'link_normal_color'             => 'globals/colors?id=primary',
		'button_typography_typography'  => 'globals/typography?id=accent',
		'button_text_color'             => 'globals/colors?id=cfwhite',
		'button_background_color'       => 'globals/colors?id=secondary',
		'button_hover_background_color' => 'globals/colors?id=primary',
		'button_hover_text_color'       => 'globals/colors?id=cfwhite',
	),
	'body_background_background' => 'classic',
	'body_background_color'      => '#FFFFFF',
	'button_border_radius'       => array( 'unit' => 'px', 'top' => '3', 'right' => '3', 'bottom' => '3', 'left' => '3', 'isLinked' => true ),
	'button_padding'             => array( 'unit' => 'px', 'top' => '0', 'right' => '22', 'bottom' => '0', 'left' => '22', 'isLinked' => false ),
	'container_width'            => $px( 1360 ),
	'container_padding'          => array( 'unit' => 'px', 'top' => '0', 'right' => '0', 'bottom' => '0', 'left' => '0', 'isLinked' => true ),
	'space_between_widgets'      => array( 'column' => '0', 'row' => '0', 'isLinked' => true, 'unit' => 'px' ),
	'page_title_selector'        => 'h1.entry-title',
	'viewport_mobile'            => 767,
	'viewport_mobile_extra'      => 1023,
	'viewport_tablet'            => 1100,
	'viewport_tablet_extra'      => 1279,
	'viewport_laptop'            => 1599,
	'active_breakpoints'         => array( 'viewport_mobile', 'viewport_mobile_extra', 'viewport_tablet', 'viewport_tablet_extra', 'viewport_laptop' ),
	'site_name'                  => 'Acme Corporation',
	'site_description'           => 'Licensed security guarding',
	'ac_smooth_scroll'           => 'yes',
	'ac_smooth_lerp'             => array( 'unit' => 'px', 'size' => 0.1, 'sizes' => array() ),
	'ac_exit_blur'               => 'yes',
	'hello_header_logo_display'  => 'yes',
);
$kits   = Plugin::$instance->kits_manager;
$kit_id = $kits->get_active_id();
$kit    = Plugin::$instance->documents->get( $kit_id, false );
$merged = array_merge( (array) $kit->get_meta( '_elementor_page_settings' ), $kit_settings );
$kit->save( array( 'settings' => $merged ) );
update_option( 'elementor_disable_color_schemes', 'yes' );
update_option( 'elementor_disable_typography_schemes', 'yes' );
update_option( 'blogname', 'Acme Corporation' );
update_option( 'blogdescription', 'Licensed security guarding' );
WP_CLI::log( 'kit ' . $kit_id . ' updated' );

/* ---------- 2. Pages ---------- */
$manifest = $read( 'pages.json' );
$ids      = array();
foreach ( $manifest as $p ) {
	$parent   = $p['parent'] ? $ids[ $p['parent'] ] : 0;
	$existing = get_page_by_path( $p['parent'] ? $p['parent'] . '/' . $p['slug'] : $p['slug'], OBJECT, 'page' );
	$postarr  = array(
		'post_type'    => 'page',
		'post_status'  => 'publish',
		'post_title'   => $p['title'],
		'post_name'    => $p['slug'],
		'post_parent'  => $parent,
		'post_excerpt' => $p['description'],
		'menu_order'   => count( $ids ),
	);
	if ( $existing ) {
		$postarr['ID'] = $existing->ID;
	}
	$id = wp_insert_post( wp_slash( $postarr ), true );
	if ( is_wp_error( $id ) ) {
		WP_CLI::error( $id->get_error_message() );
	}
	$ids[ $p['slug'] ] = $id;
	$doc = Plugin::$instance->documents->get( $id, false );
	$doc->set_is_built_with_elementor( true );
	update_post_meta( $id, '_wp_page_template', 'elementor_header_footer' );
	$doc = Plugin::$instance->documents->get( $id, false );
	$doc->save(
		array(
			'elements' => $read( 'pages/' . $p['slug'] . '.json' ),
			'settings' => array( 'template' => 'elementor_header_footer', 'hide_title' => 'yes' ),
		)
	);
	WP_CLI::log( sprintf( 'page %-30s %d', $p['slug'], $id ) );
}
update_option( 'show_on_front', 'page' );
update_option( 'page_on_front', $ids['home'] );

/* ---------- 3. Header and footer (Theme Builder, whole site) ---------- */
$template = function ( $type, $title, $file, $conditions ) use ( $read ) {
	$found = get_posts(
		array(
			'post_type'      => 'elementor_library',
			'name'           => sanitize_title( $title ),
			'post_status'    => 'any',
			'posts_per_page' => 1,
		)
	);
	if ( $found ) {
		$doc = Plugin::$instance->documents->get( $found[0]->ID, false );
	} else {
		$doc = Plugin::$instance->documents->create(
			$type,
			array(
				'post_title'  => $title,
				'post_status' => 'publish',
			)
		);
	}
	$els = $read( $file );
	if ( isset( $els['content'] ) ) {
		$els = $els['content'];
	}
	$doc->save( array( 'elements' => $els ) );
	wp_update_post( array( 'ID' => $doc->get_main_id(), 'post_status' => 'publish' ) );
	if ( $conditions && class_exists( '\ElementorPro\Modules\ThemeBuilder\Module' ) ) {
		\ElementorPro\Modules\ThemeBuilder\Module::instance()->get_conditions_manager()->save_conditions( $doc->get_main_id(), $conditions );
	}
	WP_CLI::log( sprintf( '%s %-26s %d', $type, $title, $doc->get_main_id() ) );
	return $doc->get_main_id();
};
$template( 'header', 'Acme Header', 'header.json', array( array( 'type' => 'include', 'name' => 'general' ) ) );
$template( 'footer', 'Acme Footer', 'footer.json', array( array( 'type' => 'include', 'name' => 'general' ) ) );

/* ---------- 4. Saved section templates (Templates → Saved Templates) ---------- */
if ( is_dir( $build . '/sections' ) ) {
	foreach ( glob( $build . '/sections/*.json' ) as $f ) {
		$j = $read( 'sections/' . basename( $f ) );
		$template( 'container', $j['title'], 'sections/' . basename( $f ), array() );
	}
}

/* ---------- 5. Main menu (Appearance → Menus); the navigation widget falls back to its own links without it ---------- */
$menu = wp_get_nav_menu_object( 'main' );
if ( ! $menu ) {
	$menu_id = wp_create_nav_menu( 'Main' );
} else {
	$menu_id = $menu->term_id;
	foreach ( (array) wp_get_nav_menu_items( $menu_id ) as $item ) {
		wp_delete_post( $item->ID, true );
	}
}
$add = function ( $slug, $parent = 0 ) use ( $menu_id, $ids ) {
	return wp_update_nav_menu_item(
		$menu_id,
		0,
		array(
			'menu-item-object-id' => $ids[ $slug ],
			'menu-item-object'    => 'page',
			'menu-item-type'      => 'post_type',
			'menu-item-status'    => 'publish',
			'menu-item-parent-id' => $parent,
		)
	);
};
$add( 'home' );
$add( 'about' );
$svc = $add( 'services' );
foreach ( array( 'uniformed-guarding', 'armed-security-officers', 'concierge-reception-security', 'executive-protection', 'mobile-patrol', 'data-centre-security' ) as $s ) {
	$add( $s, $svc );
}
$add( 'industries' );
$add( 'contact' );
$locs = get_theme_mod( 'nav_menu_locations', array() );
$locs['menu-1'] = $menu_id;
set_theme_mod( 'nav_menu_locations', $locs );
WP_CLI::log( 'menu main ' . $menu_id );

update_option( 'wp_page_for_privacy_policy', $ids['privacy-notice'] );
Plugin::$instance->files_manager->clear_cache();
WP_CLI::success( 'site built' );
