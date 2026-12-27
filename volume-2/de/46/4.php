<?php
/**
 * Plugin Name: Weiterleitungen nach dem Umbau
 */

add_action(
	'template_redirect',
	static function (): void {
		$ziele = array(
			'/leistungen-treppen' => '/treppen/',
			'/leistungen-kuechen' => '/kuechen/',
		);
		$pfad  = isset( $_SERVER['REQUEST_URI'] )
			? (string) wp_parse_url(
				esc_url_raw(
					wp_unslash( $_SERVER['REQUEST_URI'] )
				),
				PHP_URL_PATH
			)
			: '';
		$pfad  = untrailingslashit( $pfad );
		if ( isset( $ziele[ $pfad ] ) ) {
			wp_safe_redirect( home_url( $ziele[ $pfad ] ), 301 );
			exit;
		}
	},
	1
);
