// Measures both sites with Lighthouse and writes docs/speed.md and docs/speed.json.
// Both sites must be running (npm start). Each page is tested several times and the middle result is used.
import { writeFileSync } from 'node:fs';
import puppeteer from 'puppeteer-core';
import lighthouse, { desktopConfig } from 'lighthouse';

const runs = Number( process.argv[ 2 ] ) || 5;
const chrome = process.env.CHROME || '/Applications/Google Chrome.app/Contents/MacOS/Google Chrome';
const before = 'http://127.0.0.1:9411';
const after = 'http://127.0.0.1:9410';
const pages = [
	{ page: 'Home', before: '/', after: '/' },
	{ page: 'Services', before: '/our-services/', after: '/services/' },
	{ page: 'Shop', before: '/shop/', after: '/shop/' },
	{ page: 'Product', before: '/product/snake-plant/', after: '/product/young-snake-plant/' },
];

const middle = ( list ) => [ ...list ].sort( ( a, b ) => a - b )[ Math.floor( list.length / 2 ) ];

async function measure( browser, url, device ) {
	// One unmeasured visit first, so neither site is tested on a cold start.
	await fetch( url, { headers: { accept: 'text/html' } } );
	const results = [];
	for ( let i = 0; i < runs; i++ ) {
		const { lhr } = await lighthouse(
			url,
			{ port: new URL( browser.wsEndpoint() ).port, logLevel: 'error', onlyCategories: [ 'performance', 'accessibility', 'best-practices', 'seo' ] },
			device === 'desktop' ? desktopConfig : undefined
		);
		if ( lhr.runtimeError || new URL( lhr.finalDisplayedUrl ).pathname !== new URL( url ).pathname ) {
			throw new Error( `${ url }: ${ lhr.runtimeError?.message ?? 'landed on ' + lhr.finalDisplayedUrl }` );
		}
		const a = lhr.audits;
		results.push( {
			performance: Math.round( lhr.categories.performance.score * 100 ),
			accessibility: Math.round( lhr.categories.accessibility.score * 100 ),
			seo: Math.round( lhr.categories.seo.score * 100 ),
			lcp: a[ 'largest-contentful-paint' ].numericValue,
			cls: a[ 'cumulative-layout-shift' ].numericValue,
			tbt: a[ 'total-blocking-time' ].numericValue,
			ttfb: a[ 'server-response-time' ].numericValue,
			bytes: a[ 'total-byte-weight' ].numericValue,
			requests: a[ 'network-requests' ].details.items.length,
		} );
	}
	const out = { runs: results.map( ( r ) => r.performance ) };
	for ( const key of Object.keys( results[ 0 ] ) ) {
		out[ key ] = middle( results.map( ( r ) => r[ key ] ) );
	}
	console.log( device, url, out.performance, out.runs.join( ' ' ) );
	return out;
}

const browser = await puppeteer.launch( { executablePath: chrome, headless: true } );
const data = { date: new Date().toLocaleDateString( 'en-CA' ), runs, results: [] };
try {
	for ( const device of [ 'mobile', 'desktop' ] ) {
		for ( const p of pages ) {
			data.results.push( {
				device,
				page: p.page,
				before: await measure( browser, before + p.before, device ),
				after: await measure( browser, after + p.after, device ),
			} );
		}
	}
} finally {
	await browser.close();
}

const s = ( ms ) => ( ms / 1000 ).toFixed( 1 ) + ' s';
const mb = ( b ) => ( b / 1048576 ).toFixed( 2 ) + ' MB';
let md = `# Speed scores\n\nLighthouse, ${ data.date }, middle result of ${ runs } runs per page. Both sites ran on the same computer, with the same WordPress, PHP and WooCommerce versions.\n`;
for ( const device of [ 'mobile', 'desktop' ] ) {
	md += `\n## ${ device === 'mobile' ? 'Phone' : 'Desktop' }\n\n| Page | Performance | Main content shows | Page size | Requests | Layout shift | Accessibility | SEO |\n|---|---|---|---|---|---|---|---|\n`;
	for ( const r of data.results.filter( ( x ) => x.device === device ) ) {
		const cell = ( f ) => `${ f( r.before ) } → ${ f( r.after ) }`;
		md += `| ${ r.page } | ${ cell( ( x ) => x.performance ) } | ${ cell( ( x ) => s( x.lcp ) ) } | ${ cell( ( x ) => mb( x.bytes ) ) } | ${ cell( ( x ) => x.requests ) } | ${ cell( ( x ) => x.cls.toFixed( 2 ) ) } | ${ cell( ( x ) => x.accessibility ) } | ${ cell( ( x ) => x.seo ) } |\n`;
	}
}
writeFileSync( 'docs/speed.json', JSON.stringify( data, null, 2 ) + '\n' );
writeFileSync( 'docs/speed.md', md );
console.log( md );
