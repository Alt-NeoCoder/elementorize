<?php
/**
 * Imports the prototype photography into the Media Library (once per set; re-runs reuse existing
 * attachments). Usage: wp eval-file import-media.php <media-list.json> <out-map.json>
 */
$list = json_decode( file_get_contents( $args[0] ), true );
require_once ABSPATH . 'wp-admin/includes/image.php';
require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/media.php';
$map = array();
foreach ( $list as $item ) {
	$found = get_posts( array( 'post_type' => 'attachment', 'post_status' => 'inherit', 'meta_key' => '_ac_base', 'meta_value' => $item['base'], 'fields' => 'ids', 'numberposts' => 1 ) );
	if ( $found ) {
		$id = $found[0];
	} else {
		$tmp = wp_tempnam( basename( $item['file'] ) );
		copy( $item['file'], $tmp );
		$name = $item['base'] . '.webp';
		$id   = media_handle_sideload( array( 'name' => $name, 'tmp_name' => $tmp ), 0, ucwords( str_replace( array( 'acme-', '-' ), array( '', ' ' ), $item['base'] ) ) );
		if ( is_wp_error( $id ) ) {
			WP_CLI::warning( $item['base'] . ': ' . $id->get_error_message() );
			continue;
		}
		update_post_meta( $id, '_ac_base', $item['base'] );
	}
	$alt = 'ac-logo' === $item['base'] ? 'Acme Corporation' : $item['alt'];
	update_post_meta( $id, '_wp_attachment_image_alt', $alt );
	$meta = wp_get_attachment_metadata( $id );
	$map[ $item['base'] ] = array( 'id' => $id, 'url' => wp_get_attachment_url( $id ), 'w' => $meta['width'] ?? 0, 'h' => $meta['height'] ?? 0 );
	WP_CLI::log( $item['base'] . ' -> ' . $id );
}
file_put_contents( $args[1], wp_json_encode( $map, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES ) );
WP_CLI::success( count( $map ) . ' attachments' );
