<?php
/**
 * Builds acme-kit-media.zip from an exported Elementor kit: every image the kit references,
 * its original file, alternative text and the source address(es) the kit stores for it.
 *
 * wp eval-file build-media.php <kit.zip> <out.zip>
 */
$kit = $args[0];
$out = $args[1];
$z   = new ZipArchive();
if ( true !== $z->open( $kit ) ) {
	WP_CLI::error( 'Cannot open ' . $kit );
}
$found = array(); // attachment id => set of urls
for ( $i = 0; $i < $z->numFiles; $i++ ) {
	$name = $z->getNameIndex( $i );
	if ( ! preg_match( '#^(content|templates)/.*\.json$#', $name ) ) {
		continue;
	}
	$walk = function ( $v ) use ( &$walk, &$found ) {
		if ( ! is_array( $v ) ) {
			return;
		}
		if ( isset( $v['url'], $v['id'] ) && is_string( $v['url'] ) && $v['id'] && preg_match( '#\.(webp|jpe?g|png)$#i', $v['url'] ) ) {
			$found[ (int) $v['id'] ][ $v['url'] ] = true;
		}
		foreach ( $v as $c ) {
			$walk( $c );
		}
	};
	$walk( json_decode( $z->getFromIndex( $i ), true ) );
}
$z->close();

$tmp = get_temp_dir() . 'ace-media-build';
if ( is_dir( $tmp ) ) {
	foreach ( glob( $tmp . '/files/*' ) as $f ) { unlink( $f ); }
} else {
	wp_mkdir_p( $tmp . '/files' );
}
wp_mkdir_p( $tmp . '/files' );
$list = array();
foreach ( $found as $id => $urls ) {
	$file = get_attached_file( $id );
	if ( ! $file || ! file_exists( $file ) ) {
		WP_CLI::warning( "attachment $id missing" );
		continue;
	}
	$orig = function_exists( 'wp_get_original_image_path' ) ? wp_get_original_image_path( $id ) : $file;
	$src  = ( $orig && file_exists( $orig ) ) ? $orig : $file;
	copy( $src, $tmp . '/files/' . basename( $src ) );
	$list[] = array(
		'file'  => basename( $src ),
		'title' => get_the_title( $id ),
		'alt'   => (string) get_post_meta( $id, '_wp_attachment_image_alt', true ),
		'urls'  => array_keys( $urls ),
	);
}
file_put_contents( $tmp . '/media.json', wp_json_encode( $list, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) );
if ( file_exists( $out ) ) {
	unlink( $out );
}
$o = new ZipArchive();
$o->open( $out, ZipArchive::CREATE );
$o->addFile( $tmp . '/media.json', 'media.json' );
foreach ( glob( $tmp . '/files/*' ) as $f ) {
	$o->addFile( $f, 'files/' . basename( $f ) );
}
$o->close();
WP_CLI::success( count( $list ) . ' images, ' . count( array_filter( $list, fn( $x ) => '' === $x['alt'] ) ) . ' without alt text (decorative)' );
