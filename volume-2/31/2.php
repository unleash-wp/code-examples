<?php
/**
 * Plugin Name: Role for the AI
 */

add_action(
	'init',
	static function (): void {
		if ( get_role( 'ai_drafter' ) ) {
			return;
		}
		add_role(
			'ai_drafter',
			'AI (drafts only)',
			array(
				'read'       => true,
				'edit_pages' => true,
			)
		);
	}
);
