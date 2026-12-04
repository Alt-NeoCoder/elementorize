<?php
/**
 * Site Navigation: a WordPress menu as the desktop bar with dropdowns, plus the burger and the
 * full-screen phone/tablet menu with its call-to-action. The header container's Smart header
 * option darkens with it while the menu is open.
 *
 * @package Acme_Elements
 */

namespace Acme_Elements\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;

defined( 'ABSPATH' ) || exit;

/**
 * Menu walker: lean markup, aria-current on the current page (and "true" on its parent).
 */
class Nav_Walker extends \Walker_Nav_Menu {

	/**
	 * Submenu class.
	 *
	 * @var string
	 */
	public $sub_class = 'ac-nav__sub';

	public function start_lvl( &$output, $depth = 0, $args = null ) {
		$output .= '<ul class="' . esc_attr( $this->sub_class ) . '">';
	}

	public function end_lvl( &$output, $depth = 0, $args = null ) {
		$output .= '</ul>';
	}

	public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
		$classes = (array) $item->classes;
		$has_sub = in_array( 'menu-item-has-children', $classes, true );
		$output .= '<li' . ( $has_sub && 0 === $depth ? ' class="ac-nav__has-sub"' : '' ) . '>';
		$current = '';
		if ( $item->current ) {
			$current = ' aria-current="page"';
		} elseif ( $item->current_item_ancestor || $item->current_item_parent ) {
			$current = ' aria-current="true"';
		}
		$target  = $item->target ? ' target="' . esc_attr( $item->target ) . '"' : '';
		$rel     = $item->xfn ? ' rel="' . esc_attr( $item->xfn ) . '"' : ( '_blank' === $item->target ? ' rel="noopener"' : '' );
		$output .= '<a href="' . esc_url( $item->url ) . '"' . $current . $target . $rel . '>' . esc_html( apply_filters( 'the_title', $item->title, $item->ID ) ) . '</a>';
	}

	public function end_el( &$output, $item, $depth = 0, $args = null ) {
		$output .= '</li>';
	}
}

/**
 * Site Navigation widget.
 */
class Site_Navigation extends Widget_Base {

	public function get_name() {
		return 'ac-site-navigation';
	}

	public function get_title() {
		return esc_html__( 'Site Navigation', 'acme-elements' );
	}

	public function get_icon() {
		return 'eicon-nav-menu';
	}

	public function get_keywords() {
		return array( 'menu', 'nav', 'navigation', 'burger', 'header', 'acme' );
	}

	/**
	 * Menus for the select.
	 *
	 * @return array
	 */
	private function menus() {
		$out = array();
		foreach ( wp_get_nav_menus() as $m ) {
			$out[ $m->slug ] = $m->name;
		}
		return $out;
	}

	protected function register_controls() {
		$menus = $this->menus();
		$this->start_controls_section( 'section_menu', array( 'label' => esc_html__( 'Menu', 'acme-elements' ) ) );
		if ( $menus ) {
			$this->add_control(
				'menu',
				array(
					'label'       => esc_html__( 'Menu', 'acme-elements' ),
					'type'        => Controls_Manager::SELECT,
					'options'     => $menus,
					'default'     => array_keys( $menus )[0],
					'description' => sprintf(
						/* translators: %s: link to the Menus screen. */
						esc_html__( 'Edit items, order and dropdowns in %s.', 'acme-elements' ),
						'<a href="' . esc_url( admin_url( 'nav-menus.php' ) ) . '" target="_blank">' . esc_html__( 'Appearance → Menus', 'acme-elements' ) . '</a>'
					),
				)
			);
		} else {
			$this->add_control(
				'menu_missing',
				array(
					'type' => Controls_Manager::RAW_HTML,
					'raw'  => '<a href="' . esc_url( admin_url( 'nav-menus.php?action=edit&menu=0' ) ) . '" target="_blank">' . esc_html__( 'Create a menu first.', 'acme-elements' ) . '</a>',
				)
			);
		}
		$r = new \Elementor\Repeater();
		$r->add_control(
			'text',
			array(
				'label'   => esc_html__( 'Text', 'acme-elements' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( 'Page', 'acme-elements' ),
			)
		);
		$r->add_control(
			'link',
			array(
				'label'   => esc_html__( 'Link', 'acme-elements' ),
				'type'    => Controls_Manager::URL,
				'dynamic' => array( 'active' => true ),
				'default' => array( 'url' => '/' ),
			)
		);
		$r->add_control(
			'sub',
			array(
				'label'       => esc_html__( 'Dropdown item', 'acme-elements' ),
				'type'        => Controls_Manager::SWITCHER,
				'description' => esc_html__( 'Shows under the nearest item above that is not a dropdown item.', 'acme-elements' ),
			)
		);
		$this->add_control(
			'links',
			array(
				'label'       => esc_html__( 'Fallback links', 'acme-elements' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $r->get_controls(),
				'title_field' => '{{{ sub ? "— " : "" }}}{{{ text }}}',
				'description' => esc_html__( 'Used when no WordPress menu is selected or the selected menu does not exist on this site (for example straight after a kit import).', 'acme-elements' ),
				'separator'   => 'before',
			)
		);
		$this->add_control(
			'aria_label',
			array(
				'label'   => esc_html__( 'Accessible name', 'acme-elements' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( 'Main', 'acme-elements' ),
			)
		);
		$this->add_control(
			'cta_heading',
			array(
				'label'     => esc_html__( 'Menu button (phones and tablets)', 'acme-elements' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);
		$this->add_control(
			'cta_text',
			array(
				'label'   => esc_html__( 'Text', 'acme-elements' ),
				'type'    => Controls_Manager::TEXT,
				'dynamic' => array( 'active' => true ),
				'default' => esc_html__( 'Request assessment', 'acme-elements' ),
			)
		);
		$this->add_control(
			'cta_link',
			array(
				'label'   => esc_html__( 'Link', 'acme-elements' ),
				'type'    => Controls_Manager::URL,
				'dynamic' => array( 'active' => true ),
				'default' => array( 'url' => '/contact/#enquiry' ),
			)
		);
		$this->add_control(
			'open_label',
			array(
				'label'     => esc_html__( 'Burger label', 'acme-elements' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => esc_html__( 'Menu', 'acme-elements' ),
				'separator' => 'before',
			)
		);
		$this->add_control(
			'close_label',
			array(
				'label'   => esc_html__( 'Burger label when open', 'acme-elements' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( 'Close menu', 'acme-elements' ),
			)
		);
		$this->end_controls_section();

		/* Style: desktop bar */
		$this->start_controls_section(
			'style_bar',
			array(
				'label' => esc_html__( 'Desktop links', 'acme-elements' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'link_type',
				'selector' => '{{WRAPPER}} .ac-nav__list > li > a',
			)
		);
		$this->add_control(
			'link_hover',
			array(
				'label'     => esc_html__( 'Hover colour (scrolled header)', 'acme-elements' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}}' => '--ac-nav-hover: {{VALUE}};' ),
			)
		);
		$this->add_responsive_control(
			'link_pad',
			array(
				'label'      => esc_html__( 'Link spacing', 'acme-elements' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 4, 'max' => 32 ) ),
				'selectors'  => array( '{{WRAPPER}}' => '--ac-nav-pad: {{SIZE}}{{UNIT}};' ),
			)
		);
		$this->add_control(
			'drop_heading',
			array(
				'label'     => esc_html__( 'Dropdown', 'acme-elements' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);
		$this->add_control(
			'drop_bg',
			array(
				'label'     => esc_html__( 'Background', 'acme-elements' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .ac-nav__sub' => 'background-color: {{VALUE}};' ),
			)
		);
		$this->add_control(
			'drop_color',
			array(
				'label'     => esc_html__( 'Text', 'acme-elements' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .ac-nav__sub' => 'color: {{VALUE}};' ),
			)
		);
		$this->add_control(
			'drop_hover_bg',
			array(
				'label'     => esc_html__( 'Hover background', 'acme-elements' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .ac-nav__sub a:hover, {{WRAPPER}} .ac-nav__sub a:focus-visible' => 'background-color: {{VALUE}};' ),
			)
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'drop_type',
				'selector' => '{{WRAPPER}} .ac-nav__sub a',
			)
		);
		$this->end_controls_section();

		/* Style: phone and tablet menu */
		$this->start_controls_section(
			'style_menu',
			array(
				'label' => esc_html__( 'Phone and tablet menu', 'acme-elements' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);
		$this->add_control(
			'menu_bg',
			array(
				'label'     => esc_html__( 'Background', 'acme-elements' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}}' => '--ac-menu-bg: {{VALUE}};' ),
			)
		);
		$this->add_control(
			'menu_color',
			array(
				'label'     => esc_html__( 'Text', 'acme-elements' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .ac-menu' => 'color: {{VALUE}};' ),
			)
		);
		$this->add_control(
			'menu_sub_color',
			array(
				'label'     => esc_html__( 'Sub-item text', 'acme-elements' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .ac-menu ul ul a' => 'color: {{VALUE}};' ),
			)
		);
		$this->add_control(
			'menu_accent',
			array(
				'label'     => esc_html__( 'Arrow accent', 'acme-elements' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}}' => '--ac-menu-accent: {{VALUE}};' ),
			)
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'menu_type',
				'selector' => '{{WRAPPER}} .ac-menu > ul > li > a',
			)
		);
		$this->add_control(
			'burger_heading',
			array(
				'label'     => esc_html__( 'Burger button', 'acme-elements' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);
		$this->add_responsive_control(
			'burger_size',
			array(
				'label'      => esc_html__( 'Size', 'acme-elements' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 40, 'max' => 64 ) ),
				'selectors'  => array( '{{WRAPPER}} .ac-burger' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};' ),
			)
		);
		$this->add_control(
			'burger_radius',
			array(
				'label'      => esc_html__( 'Border radius', 'acme-elements' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 8 ) ),
				'selectors'  => array( '{{WRAPPER}} .ac-burger' => 'border-radius: {{SIZE}}{{UNIT}};' ),
			)
		);
		$this->end_controls_section();
	}

	/**
	 * Menu items as a list.
	 *
	 * @param string $menu      Menu slug.
	 * @param string $list_cls  Class on the top-level list.
	 * @param string $sub_cls   Class on submenus.
	 * @return string
	 */
	private function menu_html( $menu, $list_cls, $sub_cls ) {
		$walker            = new Nav_Walker();
		$walker->sub_class = $sub_cls;
		return (string) wp_nav_menu(
			array(
				'menu'        => $menu,
				'container'   => false,
				'menu_class'  => $list_cls,
				'items_wrap'  => '<ul class="%2$s">%3$s</ul>',
				'fallback_cb' => '__return_empty_string',
				'echo'        => false,
				'walker'      => $walker,
				'depth'       => 2,
			)
		);
	}

	/**
	 * The fallback links as the same lean list markup the menu walker prints.
	 *
	 * @param array  $links    Repeater rows.
	 * @param string $list_cls Class on the top-level list.
	 * @param string $sub_cls  Class on submenus.
	 * @return string
	 */
	private function links_html( $links, $list_cls, $sub_cls ) {
		$here = trailingslashit( (string) wp_parse_url( home_url( add_query_arg( array() ) ), PHP_URL_PATH ) );
		$tree = array();
		foreach ( (array) $links as $l ) {
			if ( empty( $l['text'] ) ) {
				continue;
			}
			if ( 'yes' === ( $l['sub'] ?? '' ) && $tree ) {
				$tree[ count( $tree ) - 1 ]['kids'][] = $l;
			} else {
				$tree[] = array( 'row' => $l, 'kids' => array() );
			}
		}
		$a   = function ( $l ) use ( $here ) {
			$url  = (string) ( $l['link']['url'] ?? '' );
			$path = trailingslashit( (string) wp_parse_url( $url, PHP_URL_PATH ) );
			$cur  = '';
			if ( '' !== $url && false === strpos( $url, '#' ) ) {
				if ( $path === $here ) {
					$cur = ' aria-current="page"';
				} elseif ( '/' !== $path && 0 === strpos( $here, $path ) ) {
					$cur = ' aria-current="true"';
				}
			}
			$ext = ! empty( $l['link']['is_external'] ) ? ' target="_blank" rel="noopener"' : '';
			return '<a href="' . esc_url( $url ) . '"' . $ext . $cur . '>' . esc_html( $l['text'] ) . '</a>';
		};
		$out = '<ul class="' . esc_attr( $list_cls ) . '">';
		foreach ( $tree as $t ) {
			$out .= '<li' . ( $t['kids'] ? ' class="ac-nav__has-sub"' : '' ) . '>' . $a( $t['row'] );
			if ( $t['kids'] ) {
				$out .= '<ul class="' . esc_attr( $sub_cls ) . '">';
				foreach ( $t['kids'] as $k ) {
					$out .= '<li>' . $a( $k ) . '</li>';
				}
				$out .= '</ul>';
			}
			$out .= '</li>';
		}
		return $out . '</ul>';
	}

	/**
	 * Selected menu, or the fallback links when that menu is not on this site.
	 *
	 * @param array  $s        Settings.
	 * @param string $list_cls Class on the top-level list.
	 * @param string $sub_cls  Class on submenus.
	 * @return string
	 */
	private function items_html( $s, $list_cls, $sub_cls ) {
		if ( ! empty( $s['menu'] ) && wp_get_nav_menu_object( $s['menu'] ) ) {
			$html = $this->menu_html( $s['menu'], $list_cls, $sub_cls );
			if ( '' !== $html ) {
				return $html;
			}
		}
		return $this->links_html( $s['links'] ?? array(), $list_cls, $sub_cls );
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		$id   = 'ac-menu-' . $this->get_id();
		$this->add_render_attribute( 'nav', array( 'class' => 'ac-nav', 'aria-label' => $s['aria_label'] ) );
		$cta = '';
		if ( ! empty( $s['cta_text'] ) && ! empty( $s['cta_link']['url'] ) ) {
			$this->add_link_attributes( 'cta', $s['cta_link'] );
			$this->add_render_attribute( 'cta', 'class', 'ac-btn ac-btn--acid ac-menu__cta' );
			$cta = '<a ' . $this->get_render_attribute_string( 'cta' ) . '>' . esc_html( $s['cta_text'] ) . '<span class="ac-chev" aria-hidden="true"></span></a>';
		}
		// Burger at and below the kit's Tablet breakpoint (Site Settings → Layout → Breakpoints).
		$bp  = (int) \Elementor\Plugin::$instance->breakpoints->get_breakpoints( 'tablet' )->get_value();
		$sel = '.elementor-element-' . $this->get_id();
		?>
		<div class="ac-site-nav" data-ac-nav data-ac-breakpoint="<?php echo esc_attr( $bp ); ?>">
			<style>@media (max-width: <?php echo (int) $bp; ?>px){<?php echo esc_html( $sel ); ?> .ac-nav{display:none}<?php echo esc_html( $sel ); ?> .ac-burger{display:flex}}@media (min-width: <?php echo (int) $bp + 1; ?>px){<?php echo esc_html( $sel ); ?> .ac-menu{display:none}}</style>
			<nav <?php $this->print_render_attribute_string( 'nav' ); ?>><?php echo $this->items_html( $s, 'ac-nav__list', 'ac-nav__sub' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- walker escapes. ?></nav>
			<button class="ac-burger" type="button" aria-expanded="false" aria-controls="<?php echo esc_attr( $id ); ?>" data-burger data-open="<?php echo esc_attr( $s['open_label'] ); ?>" data-close="<?php echo esc_attr( $s['close_label'] ); ?>"><span></span><span></span><span class="ac-sr"><?php echo esc_html( $s['open_label'] ); ?></span></button>
			<div class="ac-menu" id="<?php echo esc_attr( $id ); ?>" data-ac-menu data-lenis-prevent>
				<?php echo $this->items_html( $s, 'ac-menu__list', 'ac-menu__sub' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- walker escapes. ?>
				<?php echo $cta; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above. ?>
			</div>
		</div>
		<?php
	}
}
