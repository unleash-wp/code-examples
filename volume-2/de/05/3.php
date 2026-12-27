function meinprojekt_erlaubte_bloecke(): array {
	$erlaubt = array(
		'core/paragraph',
		'core/heading',
		'core/list',
		'core/list-item',
		'core/image',
	);
	foreach (
		array_keys(
			WP_Block_Type_Registry::get_instance()
				->get_all_registered()
		) as $name
	) {
		if ( str_starts_with( $name, 'uwp-shaderbit/' ) ) {
			$erlaubt[] = $name;
		}
	}
	return $erlaubt;
}

add_filter(
	'allowed_block_types_all',
	function ( $erlaubt, $kontext ) {
		if (
			'core/edit-post' === $kontext->name
			&& 'page' === ( $kontext->post->post_type ?? '' )
		) {
			$liste = meinprojekt_erlaubte_bloecke();
			if ( is_array( $erlaubt ) ) {
				return array_values(
					array_intersect( $liste, $erlaubt )
				);
			}
			return false === $erlaubt ? false : $liste;
		}
		return $erlaubt;
	},
	10,
	2
);
