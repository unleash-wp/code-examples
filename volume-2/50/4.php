add_filter(
	'uwp_shaderbit_schema',
	static function ( array $graph ): array {
		foreach ( $graph as $index => $entry ) {
			if ( 'ProfessionalService' === $entry['@type'] ) {
				$graph[ $index ]['areaServed'] = 'Cologne, Bonn';
			}
		}
		return $graph;
	}
);
