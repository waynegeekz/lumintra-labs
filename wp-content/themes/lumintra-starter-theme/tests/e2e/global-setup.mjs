import { chromium } from '@playwright/test';
import { mkdirSync } from 'node:fs';
import { dirname, join } from 'node:path';
import { fileURLToPath } from 'node:url';

const authFile = join( dirname( fileURLToPath( import.meta.url ) ), '../../.auth/admin.json' );

export default async function globalSetup() {
	const { WP_BASE_URL, WP_ADMIN_USER, WP_ADMIN_PASSWORD } = process.env;
	if ( ! WP_BASE_URL || ! WP_ADMIN_USER || ! WP_ADMIN_PASSWORD ) {
		throw new Error( 'Missing WP_BASE_URL, WP_ADMIN_USER or WP_ADMIN_PASSWORD. Copy .env.example to .env in the theme folder and fill it in.' );
	}

	const browser = await chromium.launch();
	try {
		const page = await browser.newPage( { baseURL: WP_BASE_URL } );
		try {
			await page.goto( '/wp-login.php' );
		} catch {
			throw new Error( `Site unreachable at ${ WP_BASE_URL }. Is it running?` );
		}
		await page.fill( '#user_login', WP_ADMIN_USER );
		await page.fill( '#user_pass', WP_ADMIN_PASSWORD );
		await page.click( '#wp-submit' );
		try {
			await page.waitForURL( /wp-admin/, { timeout: 15000 } );
		} catch {
			throw new Error( 'WordPress login failed. Check WP_ADMIN_USER and WP_ADMIN_PASSWORD in .env.' );
		}
		mkdirSync( dirname( authFile ), { recursive: true } );
		await page.context().storageState( { path: authFile } );
	} finally {
		await browser.close();
	}
}
