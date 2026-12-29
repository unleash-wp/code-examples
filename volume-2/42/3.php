$location = easy_fields_get( 'remote', $block )
	? 'From home'
	: (string) easy_fields_get( 'location', $block );
