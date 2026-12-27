<?php
/**
 * Plugin Name: Rolle für die KI
 */

add_action(
	'init',
	static function (): void {
		if ( get_role( 'ki_entwurf' ) ) {
			return;
		}
		add_role(
			'ki_entwurf',
			'KI (nur Entwürfe)',
			array(
				'read'         => true,
				'edit_posts'   => true,
				'edit_pages'   => true,
				'upload_files' => true,
			)
		);
	}
);
