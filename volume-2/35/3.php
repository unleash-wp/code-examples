<?php
/**
 * Plugin Name: Limit uploads
 */

add_filter(
	'upload_mimes',
	static function ( array $mime_types ): array {
		return array_intersect(
			$mime_types,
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

$check_file_size = static function ( array $file ): array {
	if ( ! empty( $file['error'] ) ) {
		return $file;
	}
	$bytes = filesize( $file['tmp_name'] );
	if ( false === $bytes ) {
		$file['error'] = 'The file size cannot be read.';
	} elseif ( $bytes > 5 * MB_IN_BYTES ) {
		$file['error'] = 'The file is larger than 5 MB.';
	}
	return $file;
};
add_filter( 'wp_handle_upload_prefilter', $check_file_size );
add_filter( 'wp_handle_sideload_prefilter', $check_file_size );
