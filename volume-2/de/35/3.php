<?php
/**
 * Plugin Name: Uploads begrenzen
 */

add_filter(
	'upload_mimes',
	static function ( array $typen ): array {
		return array_intersect(
			$typen,
			array(
				'image/jpeg',
				'image/png',
				'image/webp',
				'application/pdf',
			)
		);
	},
	20
);

$groesse_pruefen = static function ( array $file ): array {
	if ( ! empty( $file['error'] ) ) {
		return $file;
	}
	$bytes = filesize( $file['tmp_name'] );
	if ( false === $bytes ) {
		$file['error'] = 'Die Größe ist nicht messbar.';
	} elseif ( $bytes > 5 * MB_IN_BYTES ) {
		$file['error'] = 'Die Datei ist größer als 5 MB.';
	}
	return $file;
};
add_filter( 'wp_handle_upload_prefilter', $groesse_pruefen );
add_filter( 'wp_handle_sideload_prefilter', $groesse_pruefen );
