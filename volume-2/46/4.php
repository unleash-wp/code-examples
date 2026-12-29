<?php
/**
 * Plugin Name: Redirects after the relaunch
 */

add_action(
	'template_redirect',
	static function (): void {
		$redirects = array(
			'/leistungen-treppen' => '/treppen/',
			'/leistungen-kuechen' => '/kuechen/',
		);
		$path  = isset( $_SERVER['REQUEST_URI'] )
			? (string) wp_parse_url(
				esc_url_raw(
					wp_unslash( $_SERVER['REQUEST_URI'] )
				),
				PHP_URL_PATH
			)
			: '';
		$path  = untrailingslashit( $path );
		if ( isset( $redirects[ $path ] ) ) {
			$target = home_url( $redirects[ $path ] );
			wp_safe_redirect( $target, 301 );
			exit;
		}
	},
	1
);
