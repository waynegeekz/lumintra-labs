import { test, expect } from '@playwright/test';

test.use( { storageState: { cookies: [], origins: [] } } );

test( 'front page loads without console errors', async ( { page } ) => {
	const errors = [];
	page.on( 'pageerror', ( e ) => errors.push( e.message ) );
	const response = await page.goto( '/' );
	expect( response.ok() ).toBe( true );
	await expect( page.locator( 'body' ) ).toBeVisible();
	expect( errors ).toEqual( [] );
} );
