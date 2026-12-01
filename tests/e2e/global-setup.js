/**
 * Runs once before the editor tests: signs in as wp-scripts does, then activates the plugin.
 *
 * The test site mounts the plugin without activating it, so the PHP tests can load it themselves.
 */
const { request } = require( '@playwright/test' );
const { RequestUtils } = require( '@wordpress/e2e-test-utils-playwright' );
const baseGlobalSetup = require( '@wordpress/scripts/config/playwright/global-setup.js' );

module.exports = async function globalSetup( config ) {
	await baseGlobalSetup( config );

	const { storageState, baseURL } = config.projects[ 0 ].use;
	const requestContext = await request.newContext( { baseURL } );
	const requestUtils = new RequestUtils( requestContext, {
		storageStatePath: storageState,
	} );

	// activatePlugin() takes the plugin's name, kebab-cased ("UCF Degree Custom Post Type"), not its folder.
	await requestUtils.activatePlugin( 'ucf-degree-custom-post-type' );
	await requestContext.dispose();
};
