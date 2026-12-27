const { test, expect } = require( '@playwright/test' );

for ( const breite of [ 390, 1440 ] ) {
	const name = `Startseite bei ${ breite } Pixeln`;
	test( name, async ( { page } ) => {
		await page.setViewportSize( {
			width: breite,
			height: 900,
		} );
		await page.emulateMedia( { reducedMotion: 'reduce' } );
		await page.goto( '/' );
		// Bilder weiter unten laden sonst erst beim Scrollen.
		await page.evaluate( async () => {
			const bilder = [ ...document.images ];
			for ( const bild of bilder ) {
				bild.loading = 'eager';
				bild.decoding = 'sync';
			}
			await Promise.allSettled(
				bilder.map( ( bild ) => bild.decode() )
			);
		} );
		const datei = `startseite-${ breite }.png`;
		await expect( page ).toHaveScreenshot( datei, {
			fullPage: true,
			maxDiffPixelRatio: 0.01,
		} );
	} );
}
