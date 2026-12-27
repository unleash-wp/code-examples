const { test, expect } = require( '@playwright/test' );

for ( const breite of [ 390, 1440 ] ) {
	const name = `Startseite bei ${ breite } Pixeln`;
	test( name, async ( { page } ) => {
		await page.setViewportSize( {
			width: breite,
			height: 900,
		} );
		await page.emulateMedia( { reducedMotion: 'reduce' } );
		const antwort = await page.goto( '/' );
		expect( antwort.status() ).toBe( 200 );
		// Bilder weiter unten laden sonst erst beim Scrollen.
		const kaputt = await page.evaluate( async () => {
			const fehler = [];
			for ( const bild of [ ...document.images ] ) {
				bild.loading = 'eager';
				bild.decoding = 'sync';
				await bild.decode().catch(
					() => fehler.push( bild.currentSrc )
				);
			}
			return fehler;
		} );
		expect( kaputt ).toEqual( [] );
		const datei = `startseite-${ breite }.png`;
		await expect( page ).toHaveScreenshot( datei, {
			fullPage: true,
			maxDiffPixelRatio: 0.01,
		} );
	} );
}
