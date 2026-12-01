/**
 * Checks that requests.json and the recorded Search Service responses agree.
 */
import { readdirSync, readFileSync } from 'node:fs';
import { describe, expect, test } from 'vitest';

const dir = new URL( '../fixtures/search-service/', import.meta.url );
const requests = JSON.parse( readFileSync( new URL( 'requests.json', dir ) ) );
const recordings = readdirSync( dir )
	.filter( ( file ) => file.endsWith( '.json' ) && file !== 'requests.json' )
	.map( ( file ) => file.replace( /\.json$/, '' ) );

describe( 'Search Service fixtures', () => {
	test.each( Object.keys( requests ) )(
		'%s has a recording of valid JSON',
		( name ) => {
			expect( recordings ).toContain( name );
			expect( () =>
				JSON.parse( readFileSync( new URL( `${ name }.json`, dir ) ) )
			).not.toThrow();
		}
	);

	test( 'every recording is listed in requests.json', () => {
		expect( Object.keys( requests ).sort() ).toEqual( recordings.sort() );
	} );

	test.each( Object.entries( requests ) )(
		'%s has a relative path',
		( name, request ) => {
			expect( request.path ).toMatch( /^[^/].*\/$/ );
		}
	);
} );
