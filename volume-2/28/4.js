const { defineConfig } = require( '@playwright/test' );

module.exports = defineConfig( {
	testDir: './tests',
	reporter: 'html',
	use: { baseURL: 'http://your-local-site' },
} );
