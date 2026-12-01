<?php
/**
 * Block registration.
 *
 * @package UCF_Degree_CPT
 */

if ( ! defined( 'WPINC' ) ) {
	die;
}

/**
 * Registers every block the build produced, from the manifest `wp-scripts build --blocks-manifest` writes.
 *
 * Adding a block needs no change here: a new `src/blocks/<name>/block.json` lands in the
 * manifest on the next build.
 */
class UCF_Degree_Blocks {

	/**
	 * Registers the plugin's block types from `build/blocks-manifest.php`.
	 *
	 * The build writes no manifest until the first block exists, so a missing manifest is not an error.
	 *
	 * @return void
	 */
	public static function register() {
		$build_dir = UCF_DEGREE__PLUGIN_DIR . 'build';
		$manifest  = $build_dir . '/blocks-manifest.php';

		if ( ! file_exists( $manifest ) ) {
			return;
		}

		wp_register_block_types_from_metadata_collection( $build_dir, $manifest );
	}
}
