<?php
/**
 * Plugin loading tests.
 *
 * @package UCF_Degree_CPT
 */

/**
 * The plugin loads into WordPress and registers its post type.
 */
class Test_UCF_Degree_Plugin extends WP_UnitTestCase {

	/**
	 * The degree post type is registered.
	 *
	 * @return void
	 */
	public function test_registers_the_degree_post_type() {
		$this->assertTrue( post_type_exists( 'degree' ) );
	}
}
