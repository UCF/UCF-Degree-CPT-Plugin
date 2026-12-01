<?php
/**
 * PHPUnit bootstrap: loads the WordPress core test library, the plugin and the Search Service fixtures.
 *
 * Run the tests with `npm run test:php`, which runs PHPUnit inside the wp-env test environment.
 *
 * @package UCF_Degree_CPT
 */

$ucf_degree_tests_dir = getenv( 'WP_TESTS_DIR' );

if ( ! $ucf_degree_tests_dir ) {
	fwrite( STDERR, "WP_TESTS_DIR isn't set. Run the tests with `npm run test:php`, which runs them inside wp-env.\n" ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fwrite
	exit( 1 );
}

require_once dirname( __DIR__, 2 ) . '/vendor/yoast/phpunit-polyfills/phpunitpolyfills-autoload.php';
require_once $ucf_degree_tests_dir . '/includes/functions.php';

tests_add_filter(
	'muplugins_loaded',
	static function () {
		require dirname( __DIR__, 2 ) . '/ucf-degree-cpt.php';
	}
);

require $ucf_degree_tests_dir . '/includes/bootstrap.php';

require_once dirname( __DIR__ ) . '/support/class-ucf-degree-test-search-service.php';
require_once __DIR__ . '/includes/class-ucf-degree-test-network-guard.php';

UCF_Degree_Test_Search_Service::serve();
UCF_Degree_Test_Network_Guard::install();
