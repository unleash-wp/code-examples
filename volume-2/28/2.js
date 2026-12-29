const { test, expect } = require( '@playwright/test' );

for ( const width of [ 390, 1440 ] ) {
	const name = `Home page at ${ width } pixels`;
	test( name, async ( { page } ) => {
		await page.setViewportSize( {
			width,
			height: 900,
		} );
		await page.emulateMedia( { reducedMotion: 'reduce' } );
		const response = await page.goto( '/' );
		expect( response.status() ).toBe( 200 );
		// Images further down only load on scroll otherwise.
		const broken = await page.evaluate( async () => {
			const failed = [];
			for ( const image of [ ...document.images ] ) {
				image.loading = 'eager';
				image.decoding = 'sync';
				await image.decode().catch(
					() => failed.push( image.currentSrc )
				);
			}
			return failed;
		} );
		expect( broken ).toEqual( [] );
		const file = `home-${ width }.png`;
		await expect( page ).toHaveScreenshot( file, {
			fullPage: true,
			maxDiffPixelRatio: 0.01,
		} );
	} );
}
