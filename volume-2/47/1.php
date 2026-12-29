<?php
/**
 * Plugin Name: No emails from staging
 */

add_filter(
	'pre_wp_mail',
	static function ( $result ) {
		$type = wp_get_environment_type();
		if ( 'staging' === $type || 'local' === $type ) {
			return false;
		}
		return $result;
	}
);
