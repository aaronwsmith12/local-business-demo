// Takes full-page screenshots of both running sites into docs/screenshots.
import { mkdirSync } from 'node:fs';
import puppeteer from 'puppeteer-core';

const chrome = process.env.CHROME || '/Applications/Google Chrome.app/Contents/MacOS/Google Chrome';
const only = process.argv[ 2 ];
const sites = {
	before: { base: 'http://127.0.0.1:9411', pages: { home: '/', services: '/our-services/', contact: '/contact-us/', shop: '/shop/', product: '/product/snake-plant/' } },
	after: { base: 'http://127.0.0.1:9410', pages: { home: '/', services: '/services/', service: '/services/garden-maintenance/', about: '/about/', contact: '/contact/', shop: '/shop/', product: '/product/young-snake-plant/' } },
};
const sizes = {
	desktop: { width: 1440, height: 900 },
	phone: { width: 390, height: 844, isMobile: true, hasTouch: true, deviceScaleFactor: 2 },
};

mkdirSync( 'docs/screenshots', { recursive: true } );
const browser = await puppeteer.launch( { executablePath: chrome, headless: true } );
for ( const [ site, { base, pages } ] of Object.entries( sites ) ) {
	if ( only && only !== site ) continue;
	for ( const [ size, viewport ] of Object.entries( sizes ) ) {
		const tab = await browser.newPage();
		await tab.setViewport( viewport );
		tab.on( 'pageerror', ( e ) => console.log( `  script error: ${ e.message }` ) );
		tab.on( 'response', ( r ) => r.status() >= 400 && console.log( `  ${ r.status() } ${ r.url() }` ) );
		for ( const [ name, path ] of Object.entries( pages ) ) {
			const response = await tab.goto( base + path, { waitUntil: 'networkidle0', timeout: 90000 } );
			if ( response.status() !== 200 ) throw new Error( `${ base + path } answered ${ response.status() }` );
			// Scroll through once so lazy images load.
			await tab.evaluate( async () => {
				for ( let y = 0; y < document.body.scrollHeight; y += 500 ) {
					window.scrollTo( 0, y );
					await new Promise( ( r ) => setTimeout( r, 60 ) );
				}
				window.scrollTo( 0, 0 );
			} );
			await tab.waitForNetworkIdle( { idleTime: 400 } );
			await new Promise( ( r ) => setTimeout( r, 700 ) ); // Let the product gallery fade in.
			const wide = await tab.evaluate( () => document.documentElement.scrollWidth - window.innerWidth );
			await tab.screenshot( { path: `docs/screenshots/${ site }-${ name }-${ size }.jpg`, type: 'jpeg', quality: 80, fullPage: true } );
			console.log( site, size, name, wide > 0 ? `WIDER THAN SCREEN by ${ wide }px` : 'ok' );
		}
		await tab.close();
	}
}
await browser.close();
