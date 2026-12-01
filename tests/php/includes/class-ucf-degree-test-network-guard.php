<?php
/**
 * Fails any test that reaches for the network.
 *
 * @package UCF_Degree_CPT
 */

use PHPUnit\Framework\Assert;

/**
 * Fails the running test when it makes an HTTP request that nothing answered.
 *
 * It runs last on `pre_http_request`, so the Search Service fixtures and any test's own stub get the
 * first chance to answer. A request that reaches it would have gone out over the network, which would
 * make the test depend on a live service.
 */
final class UCF_Degree_Test_Network_Guard {

	/**
	 * Adds the guard.
	 *
	 * @return void
	 */
	public static function install() {
		add_filter( 'pre_http_request', array( __CLASS__, 'block' ), PHP_INT_MAX, 3 );
	}

	/**
	 * Fails the test if no earlier filter answered the request.
	 *
	 * @param false|array|WP_Error $response A response an earlier filter returned, or false.
	 * @param array                $args     HTTP request arguments.
	 * @param string               $url      The request URL.
	 * @return array|WP_Error The earlier filter's response.
	 */
	public static function block( $response, $args, $url ) {
		if ( false === $response ) {
			Assert::fail(
				sprintf(
					'This test tried to reach %s over the network. Tests never make outbound requests. Add the request to tests/fixtures/search-service/requests.json and record it with bin/record-fixtures, or answer it in the test with a pre_http_request filter.',
					remove_query_arg( 'key', $url )
				)
			);
		}

		return $response;
	}
}
