<?php
/**
 * Tests for the Search Service fixtures and the network guard.
 *
 * @package UCF_Degree_CPT
 */

use PHPUnit\Framework\AssertionFailedError;

/**
 * Recorded responses answer Search Service requests, and anything else fails the test.
 */
class Test_UCF_Degree_Search_Service_Fixtures extends WP_UnitTestCase {

	/**
	 * A recorded response answers the request whatever the host, with the API key ignored.
	 *
	 * @return void
	 */
	public function test_serves_a_recorded_response_for_any_environment() {
		foreach ( array( 'https://search.cm.ucf.edu/api/v1/', 'http://localhost:8000/api/v1/' ) as $base_url ) {
			$response = wp_remote_get( $base_url . 'profiles/types/?key=not-a-real-key' );

			$this->assertSame( 200, wp_remote_retrieve_response_code( $response ), $base_url );
			$this->assertIsArray( json_decode( wp_remote_retrieve_body( $response ), true ), $base_url );
		}
	}

	/**
	 * A request no fixture covers would reach the network, so it fails the test.
	 *
	 * @return void
	 */
	public function test_fails_a_request_no_fixture_covers() {
		$this->expectException( AssertionFailedError::class );
		$this->expectExceptionMessage( 'tried to reach https://example.com/ over the network' );

		wp_remote_get( 'https://example.com/' );
	}
}
