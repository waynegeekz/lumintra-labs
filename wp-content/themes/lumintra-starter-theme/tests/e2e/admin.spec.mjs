import { test, expect } from '@playwright/test';

test( 'admin dashboard loads with the saved session', async ( { page } ) => {
	await page.goto( '/wp-admin/' );
	await expect( page.locator( '#wpadminbar' ) ).toBeVisible();
} );
