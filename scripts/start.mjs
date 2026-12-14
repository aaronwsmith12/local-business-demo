// Starts both sites: the rebuild on 9410 and the dated "before" site on 9411.
// Run one only with: npm start after   or   npm start before
import { spawn } from 'node:child_process';
import { dirname, resolve } from 'node:path';
import { fileURLToPath } from 'node:url';

const root = resolve( dirname( fileURLToPath( import.meta.url ) ), '..' );
const sites = { after: 9410, before: 9411 };
const only = process.argv[ 2 ];

if ( only && ! sites[ only ] ) {
	console.error( 'Use: npm start, npm start after or npm start before' );
	process.exit( 1 );
}

const content = '/wordpress/wp-content';
const mounts = {
	before: [ `${ root }/before/theme:${ content }/themes/fernhollow-2011` ],
	after: [
		`${ root }/after/theme:${ content }/themes/fernhollow`,
		`${ root }/after/plugin:${ content }/plugins/fernhollow-site`,
	],
};

const children = Object.entries( sites )
	.filter( ( [ name ] ) => ! only || only === name )
	.map( ( [ name, port ] ) => {
		const args = [
			'wp-playground-cli', 'server',
			`--port=${ port }`,
			`--site-url=http://127.0.0.1:${ port }`,
			'--php=8.3', '--wp=7.1.5',
			`--blueprint=${ root }/${ name }/blueprint.json`,
			`--mount=${ root }:/demo`,
			// Keep the pinned versions. Without this WordPress updates itself in the background.
			'--define-bool', 'AUTOMATIC_UPDATER_DISABLED', 'true',
			'--define-bool', 'DISABLE_WP_CRON', 'true',
			...mounts[ name ].map( ( m ) => `--mount=${ m }` ),
		];
		const child = spawn( 'npx', args, { cwd: root } );
		const print = ( chunk ) =>
			String( chunk ).split( /[\r\n]+/ ).filter( Boolean ).forEach( ( line ) => console.log( `[${ name }] ${ line }` ) );
		child.stdout.on( 'data', print );
		child.stderr.on( 'data', print );
		child.on( 'exit', ( code ) => code && console.error( `[${ name }] stopped with code ${ code }` ) );
		return child;
	} );

for ( const signal of [ 'SIGINT', 'SIGTERM' ] ) {
	process.on( signal, () => {
		children.forEach( ( child ) => child.kill( signal ) );
		process.exit();
	} );
}
