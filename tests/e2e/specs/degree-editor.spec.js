/**
 * Smoke test: the degree editor opens.
 */
const { test, expect } = require( '@wordpress/e2e-test-utils-playwright' );

test.describe( 'Degree editor', () => {
	// v3 registers degrees outside the REST API by default, so this is the classic editor.
	// When #145 moves degrees into the block editor, use admin.createNewPost( { postType: 'degree' } ).
	test( 'opens for a new degree', async ( { admin, page } ) => {
		await admin.visitAdminPage( 'post-new.php', 'post_type=degree' );

		await expect(
			page.getByRole( 'heading', { name: 'Add New Degree', level: 1 } )
		).toBeVisible();
		await expect(
			page.getByRole( 'textbox', { name: 'Add title' } )
		).toBeVisible();
	} );
} );
