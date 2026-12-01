/**
 * Playwright configuration: wp-scripts' defaults, pointed at the wp-env test site.
 */
const { defineConfig } = require( '@playwright/test' );
const baseConfig = require( '@wordpress/scripts/config/playwright.config.js' );

module.exports = defineConfig( {
	...baseConfig,
	testDir: './tests/e2e/specs',
	globalSetup: require.resolve( './tests/e2e/global-setup.js' ),
	webServer: {
		...baseConfig.webServer,
		command: 'npm run env:test start',
	},
} );
