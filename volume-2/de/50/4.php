add_filter(
	'uwp_shaderbit_schema',
	static function ( array $graph ): array {
		foreach ( $graph as $nr => $eintrag ) {
			if ( 'ProfessionalService' === $eintrag['@type'] ) {
				$graph[ $nr ]['areaServed'] = 'Köln, Bonn';
			}
		}
		return $graph;
	}
);
