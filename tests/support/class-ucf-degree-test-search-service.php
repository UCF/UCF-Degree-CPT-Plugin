<?php
/**
 * Serves recorded Search Service responses to tests.
 *
 * @package UCF_Degree_CPT
 */

/**
 * Answers Search Service requests from the recordings in `tests/fixtures/search-service/`.
 *
 * `requests.json` names each recording and the request it answers: a path under the service's
 * `/api/v1/` and, optionally, query arguments. A request matches when its path and its query
 * (ignoring the `key` argument) are the same, whatever host it was sent to. So the recordings answer
 * for every environment's Search Service, and the API key never needs to be in a fixture.
 *
 * `bin/record-fixtures` re-records the responses from a non-production service.
 */
final class UCF_Degree_Test_Search_Service {

	/**
	 * The part of every Search Service URL that fixture paths are relative to.
	 */
	const API_ROOT = '/api/v1/';

	/**
	 * Directory holding `requests.json` and the recorded responses.
	 *
	 * @var string
	 */
	private static $fixtures_dir = '';

	/**
	 * Recorded requests, keyed by fixture name, loaded from `requests.json` on first use.
	 *
	 * @var array<string, array{path: string, query?: array<string, string>}>|null
	 */
	private static $requests = null;

	/**
	 * Starts answering Search Service requests with recorded responses.
	 *
	 * @return void
	 */
	public static function serve() {
		self::$fixtures_dir = dirname( __DIR__ ) . '/fixtures/search-service';

		add_filter( 'pre_http_request', array( __CLASS__, 'respond' ), 10, 3 );
	}

	/**
	 * Returns the recorded response for a request a fixture covers, and leaves any other request alone.
	 *
	 * @param false|array|WP_Error $response A response another filter already short-circuited with, or false.
	 * @param array                $args     HTTP request arguments.
	 * @param string               $url      The request URL.
	 * @return false|array|WP_Error
	 */
	public static function respond( $response, $args, $url ) {
		if ( false !== $response ) {
			return $response;
		}

		$name = self::match( $url );

		if ( null === $name ) {
			return $response;
		}

		return array(
			'headers'  => array( 'content-type' => 'application/json' ),
			'body'     => (string) file_get_contents( self::$fixtures_dir . '/' . $name . '.json' ), // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- A local file.
			'response' => array(
				'code'    => 200,
				'message' => 'OK',
			),
			'cookies'  => array(),
			'filename' => null,
		);
	}

	/**
	 * Finds the fixture that answers a URL.
	 *
	 * @param string $url The request URL.
	 * @return string|null The fixture's name, or null when no fixture covers the URL.
	 */
	public static function match( $url ) {
		$path  = (string) wp_parse_url( $url, PHP_URL_PATH );
		$start = strpos( $path, self::API_ROOT );

		if ( false === $start ) {
			return null;
		}

		$path  = substr( $path, $start + strlen( self::API_ROOT ) );
		$query = array();

		wp_parse_str( (string) wp_parse_url( $url, PHP_URL_QUERY ), $query );
		unset( $query['key'] );
		ksort( $query );

		foreach ( self::requests() as $name => $request ) {
			$expected = $request['query'] ?? array();
			ksort( $expected );

			if ( $request['path'] === $path && $expected === $query ) {
				return $name;
			}
		}

		return null;
	}

	/**
	 * Loads `requests.json`.
	 *
	 * @return array<string, array{path: string, query?: array<string, string>}>
	 */
	private static function requests() {
		if ( null === self::$requests ) {
			$json           = (string) file_get_contents( self::$fixtures_dir . '/requests.json' ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- A local file.
			self::$requests = json_decode( $json, true, 512, JSON_THROW_ON_ERROR );
		}

		return self::$requests;
	}
}
