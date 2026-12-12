import { defineConfig } from '@playwright/test';
import { existsSync } from 'node:fs';
import { dirname, join } from 'node:path';
import { fileURLToPath } from 'node:url';

const root = dirname( fileURLToPath( import.meta.url ) );
const envFile = join( root, '.env' );

// Load .env from the theme folder; real environment variables win.
if ( existsSync( envFile ) ) {
	process.loadEnvFile( envFile );
}

export default defineConfig( {
	testDir: join( root, 'tests/e2e' ),
	outputDir: join( root, 'test-results' ),
	globalSetup: join( root, 'tests/e2e/global-setup.mjs' ),
	reporter: [ [ 'list' ], [ 'html', { outputFolder: join( root, 'playwright-report' ), open: 'never' } ] ],
	use: {
		baseURL: process.env.WP_BASE_URL,
		storageState: join( root, '.auth/admin.json' ),
		trace: 'retain-on-failure',
		screenshot: 'only-on-failure',
	},
} );
