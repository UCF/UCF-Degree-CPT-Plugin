<?php
/**
 * Plugin Name: UCF Degree test fixtures
 * Description: Answers Search Service requests with the plugin's recorded fixtures. Mapped into the wp-env test site only, by .wp-env.test.json.
 *
 * @package UCF_Degree_CPT
 */

if ( ! defined( 'WPINC' ) ) {
	die;
}

require_once WP_PLUGIN_DIR . '/ucf-degree-cpt-plugin/tests/support/class-ucf-degree-test-search-service.php';

UCF_Degree_Test_Search_Service::serve();
