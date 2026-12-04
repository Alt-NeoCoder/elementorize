<?php
/**
 * Kit media importer: loads the kit's photographs into the Media Library before the Elementor kit is imported.
 *
 * Elementor's kit importer fetches every image from the address it had on the site that exported the kit.
 * The Acme kit was exported from a local build, so those addresses cannot be reached. This tool adds
 * the photographs from acme-kit-media.zip and tags each one with the key Elementor's importer looks up
 * (_elementor_source_image_hash), so the kit import reuses them instead of downloading.
 *
 * @package Acme_Elements
 */

namespace Acme_Elements;

defined( 'ABSPATH' ) || exit;

/**
 * Tools → Acme Kit Media, and `wp acme import-media <zip>`.
 */
class Kit_Media {

	const PAGE   = 'acme-kit-media';
	const ACTION = 'ace_import_kit_media';

	/**
	 * File types the importer accepts. SVG is never accepted.
	 *
	 * @var string[]
	 */
	const TYPES = array(
		'jpg|jpeg' => 'image/jpeg',
		'png'      => 'image/png',
		'webp'     => 'image/webp',
	);

	/**
	 * Hooks.
	 */
	public function __construct() {
		add_action( 'admin_menu', array( $this, 'menu' ) );
		add_action( 'admin_post_' . self::ACTION, array( $this, 'handle_upload' ) );
		// Elementor's kit import: the CLI and single-request imports fire import-kit, the admin's step-by-step import fires after-run per step.
		add_action( 'elementor/import-export/import-kit', array( $this, 'after_kit_import' ) );
		add_action( 'elementor/import-export-customization/import-kit', array( $this, 'after_kit_import' ) );
		add_action( 'elementor/import-export/import-kit/runner/after-run', array( $this, 'after_kit_import' ) );
		add_action( 'elementor/import-export-customization/import-kit/runner/after-run', array( $this, 'after_kit_import' ) );
		if ( defined( 'WP_CLI' ) && WP_CLI ) {
			\WP_CLI::add_command( 'acme import-media', array( $this, 'cli' ) );
			\WP_CLI::add_command( 'acme finish-kit', array( $this, 'cli_finish' ) );
		}
	}

	/**
	 * Adds the Tools page.
	 */
	public function menu() {
		add_management_page(
			esc_html__( 'Acme Kit Media', 'acme-elements' ),
			esc_html__( 'Acme Kit Media', 'acme-elements' ),
			'manage_options',
			self::PAGE,
			array( $this, 'page' )
		);
	}

	/**
	 * Renders the Tools page.
	 */
	public function page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		$done = isset( $_GET['ace_done'] ) ? sanitize_text_field( wp_unslash( $_GET['ace_done'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- display only.
		echo '<div class="wrap"><h1>' . esc_html__( 'Acme Kit Media', 'acme-elements' ) . '</h1>';
		if ( '' !== $done ) {
			$parts = array_map( 'absint', explode( '-', $done ) );
			printf(
				'<div class="notice notice-success"><p>%s</p></div>',
				esc_html(
					sprintf(
						/* translators: 1: images added, 2: images already present, 3: images skipped */
						__( 'Added %1$d images, %2$d were already in the Media Library, %3$d skipped. You can now import the Acme Elementor kit.', 'acme-elements' ),
						$parts[0] ?? 0,
						$parts[1] ?? 0,
						$parts[2] ?? 0
					)
				)
			);
		}
		echo '<p>' . esc_html__( 'Step 1 of the kit installation. Upload acme-kit-media.zip from the kit package. The photographs are added to the Media Library with their alternative text, so the kit import in step 2 uses them.', 'acme-elements' ) . '</p>';
		echo '<form method="post" enctype="multipart/form-data" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '">';
		echo '<input type="hidden" name="action" value="' . esc_attr( self::ACTION ) . '">';
		wp_nonce_field( self::ACTION );
		echo '<p><input type="file" name="ace_media_zip" accept=".zip,application/zip" required></p>';
		submit_button( esc_html__( 'Import media', 'acme-elements' ) );
		echo '</form></div>';
	}

	/**
	 * Handles the upload form.
	 */
	public function handle_upload() {
		if ( ! current_user_can( 'manage_options' ) || ! current_user_can( 'upload_files' ) ) {
			wp_die( esc_html__( 'You do not have permission to import media.', 'acme-elements' ), 403 );
		}
		check_admin_referer( self::ACTION );
		if ( empty( $_FILES['ace_media_zip']['tmp_name'] ) || ! is_uploaded_file( $_FILES['ace_media_zip']['tmp_name'] ) ) { // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- path checked by is_uploaded_file().
			wp_die( esc_html__( 'No file was uploaded.', 'acme-elements' ) );
		}
		$name = sanitize_file_name( wp_unslash( $_FILES['ace_media_zip']['name'] ?? '' ) ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- sanitize_file_name().
		if ( 'zip' !== strtolower( pathinfo( $name, PATHINFO_EXTENSION ) ) ) {
			wp_die( esc_html__( 'Upload the .zip file from the kit package.', 'acme-elements' ) );
		}
		$result = $this->import_zip( $_FILES['ace_media_zip']['tmp_name'] ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- path checked by is_uploaded_file().
		if ( is_wp_error( $result ) ) {
			wp_die( esc_html( $result->get_error_message() ) );
		}
		wp_safe_redirect( add_query_arg( 'ace_done', implode( '-', $result ), admin_url( 'tools.php?page=' . self::PAGE ) ) );
		exit;
	}

	/**
	 * Imports the kit media.
	 *
	 * ## OPTIONS
	 *
	 * <zip>
	 * : Path to acme-kit-media.zip.
	 *
	 * @param array $args Positional arguments.
	 */
	public function cli( $args ) {
		$result = $this->import_zip( $args[0] );
		if ( is_wp_error( $result ) ) {
			\WP_CLI::error( $result->get_error_message() );
		}
		\WP_CLI::success( sprintf( 'Added %d, already present %d, skipped %d.', $result[0], $result[1], $result[2] ) );
	}

	/**
	 * Unpacks the archive into a private temporary folder and adds each listed image.
	 *
	 * @param string $zip Archive path.
	 * @return int[]|\WP_Error [added, present, skipped].
	 */
	public function import_zip( $zip ) {
		require_once ABSPATH . 'wp-admin/includes/file.php';
		require_once ABSPATH . 'wp-admin/includes/media.php';
		require_once ABSPATH . 'wp-admin/includes/image.php';
		WP_Filesystem();

		$tmp = trailingslashit( get_temp_dir() ) . 'ace-media-' . wp_generate_password( 12, false );
		$unzipped = unzip_file( $zip, $tmp );
		if ( is_wp_error( $unzipped ) ) {
			return $unzipped;
		}
		$manifest = $tmp . '/media.json';
		$list     = is_readable( $manifest ) ? json_decode( (string) file_get_contents( $manifest ), true ) : null; // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- local temporary file.
		if ( ! is_array( $list ) ) {
			$this->cleanup( $tmp );
			return new \WP_Error( 'ace_media', __( 'This is not the Acme kit media archive (media.json is missing).', 'acme-elements' ) );
		}

		$counts = array( 0, 0, 0 );
		foreach ( $list as $item ) {
			$file = isset( $item['file'] ) ? basename( (string) $item['file'] ) : '';
			$path = $tmp . '/files/' . $file;
			$urls = isset( $item['urls'] ) ? array_filter( (array) $item['urls'], 'is_string' ) : array();
			if ( '' === $file || ! $urls || ! is_file( $path ) ) {
				++$counts[2];
				continue;
			}
			$check = wp_check_filetype_and_ext( $path, $file, self::TYPES );
			if ( empty( $check['type'] ) || ! in_array( $check['type'], self::TYPES, true ) ) {
				++$counts[2];
				continue;
			}
			if ( $this->existing( $urls ) ) {
				++$counts[1];
				continue;
			}
			$id = media_handle_sideload(
				array(
					'name'     => $file,
					'tmp_name' => $path,
				),
				0,
				isset( $item['title'] ) ? sanitize_text_field( $item['title'] ) : null
			);
			if ( is_wp_error( $id ) ) {
				++$counts[2];
				continue;
			}
			if ( ! empty( $item['alt'] ) ) {
				update_post_meta( $id, '_wp_attachment_image_alt', sanitize_text_field( $item['alt'] ) );
			}
			foreach ( $urls as $url ) {
				// The key Elementor's importer (Import_Images::get_saved_image) looks up before downloading.
				add_post_meta( $id, '_elementor_source_image_hash', sha1( $url ) );
			}
			++$counts[0];
		}
		$this->cleanup( $tmp );
		return $counts;
	}

	/**
	 * Whether an image with one of these source addresses is already in the Media Library.
	 *
	 * @param string[] $urls Source addresses.
	 * @return bool
	 */
	private function existing( $urls ) {
		$found = get_posts(
			array(
				'post_type'      => 'attachment',
				'post_status'    => 'inherit',
				'posts_per_page' => 1,
				'fields'         => 'ids',
				'meta_query'     => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query -- one-off admin tool.
					array(
						'key'     => '_elementor_source_image_hash',
						'value'   => array_map( 'sha1', $urls ),
						'compare' => 'IN',
					),
				),
			)
		);
		return ! empty( $found );
	}

	/**
	 * Removes the temporary folder.
	 *
	 * @param string $dir Folder.
	 */
	private function cleanup( $dir ) {
		global $wp_filesystem;
		if ( $wp_filesystem && $wp_filesystem->exists( $dir ) ) {
			$wp_filesystem->delete( $dir, true );
		}
	}

	/**
	 * Service pages that live under Services (/services/<slug>/). Elementor's kit format does not carry page parents.
	 *
	 * @var string[]
	 */
	const SERVICE_PAGES = array( 'uniformed-guarding', 'armed-security-officers', 'concierge-reception-security', 'executive-protection', 'mobile-patrol', 'data-centre-security' );

	/**
	 * Schedules the finishing step for the end of the request that imports (part of) a kit; only acts on what the kit created.
	 */
	public function after_kit_import() {
		static $done = false;
		if ( $done ) {
			return;
		}
		$done = true;
		add_action( 'shutdown', array( $this, 'finish_kit' ) );
	}

	/**
	 * `wp acme finish-kit`: page parents, menu location and privacy page after a kit import.
	 */
	public function cli_finish() {
		\WP_CLI::success( implode( '; ', $this->finish_kit() ) );
	}

	/**
	 * Restores what the kit format leaves out. Touches only pages created by an Elementor kit import,
	 * and settings that are still empty or at their WordPress defaults.
	 *
	 * @return string[] What was done.
	 */
	public function finish_kit() {
		$log      = array();
		$services = get_page_by_path( 'services' );
		if ( $services && $this->imported( $services->ID ) ) {
			foreach ( self::SERVICE_PAGES as $slug ) {
				$page = get_posts(
					array(
						'post_type'      => 'page',
						'name'           => $slug,
						'post_parent'    => 0,
						'posts_per_page' => 1,
					)
				);
				if ( $page && $this->imported( $page[0]->ID ) ) {
					wp_update_post(
						array(
							'ID'          => $page[0]->ID,
							'post_parent' => $services->ID,
						)
					);
					$log[] = 'services/' . $slug;
				}
			}
		}
		$menu      = wp_get_nav_menu_object( 'main' );
		$locations = get_nav_menu_locations();
		if ( $menu && empty( $locations['menu-1'] ) && array_key_exists( 'menu-1', get_registered_nav_menus() ) ) {
			$locations['menu-1'] = $menu->term_id;
			set_theme_mod( 'nav_menu_locations', $locations );
			$log[] = 'menu location';
		}
		$privacy = get_page_by_path( 'privacy-notice' );
		$current = (int) get_option( 'wp_page_for_privacy_policy' );
		if ( $privacy && $this->imported( $privacy->ID ) && ( ! $current || 'publish' !== get_post_status( $current ) ) ) {
			update_option( 'wp_page_for_privacy_policy', $privacy->ID );
			$log[] = 'privacy page';
		}
		if ( $log ) {
			flush_rewrite_rules( false );
		}
		return $log ? $log : array( 'nothing to change' );
	}

	/**
	 * Whether a post was created by an Elementor kit import.
	 *
	 * @param int $id Post ID.
	 * @return bool
	 */
	private function imported( $id ) {
		return '' !== (string) get_post_meta( $id, '_elementor_import_session_id', true );
	}

}
