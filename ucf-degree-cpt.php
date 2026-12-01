<?php
/**
 * Plugin Name: UCF Degree Custom Post Type
 * Description: Provides a degree program custom post type, career paths and program type taxonomies and related meta fields.
 * Version: 3.4.0
 * Requires at least: 7.1
 * Requires PHP: 8.4
 * Author: UCF Web Communications
 * License: GPL-3.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-3.0.html
 * Update URI: https://packagist.org/packages/ucf/ucf-degree-cpt-plugin
 * Text Domain: ucf_degree
 *
 * @package UCF_Degree_CPT
 */

if ( ! defined( 'WPINC' ) ) {
	die;
}

define( 'UCF_DEGREE__MIN_WP_VERSION', '7.1' );
define( 'UCF_DEGREE__MIN_PHP_VERSION', '8.4' );

/**
 * Whether this site meets the plugin's minimum WordPress and PHP versions.
 *
 * WordPress refuses to activate the plugin below its `Requires at least` and `Requires PHP`, but
 * Composer can still update the files under an already-active plugin. This keeps that case from
 * loading code the site can't run.
 *
 * @return bool
 */
function ucf_degree_requirements_met() {
	global $wp_version;

	return version_compare( $wp_version, UCF_DEGREE__MIN_WP_VERSION, '>=' )
		&& version_compare( PHP_VERSION, UCF_DEGREE__MIN_PHP_VERSION, '>=' );
}

/**
 * Explains why the plugin didn't load.
 *
 * @return string
 */
function ucf_degree_requirements_message() {
	global $wp_version;

	return sprintf(
		/* translators: 1: required WordPress version, 2: required PHP version, 3: site's WordPress version, 4: site's PHP version. */
		__( 'UCF Degree Custom Post Type requires WordPress %1$s and PHP %2$s or newer. This site runs WordPress %3$s and PHP %4$s, so the plugin has not loaded.', 'ucf_degree' ),
		UCF_DEGREE__MIN_WP_VERSION,
		UCF_DEGREE__MIN_PHP_VERSION,
		$wp_version,
		PHP_VERSION
	);
}

/**
 * Shows the requirements message to users who can manage plugins.
 *
 * @return void
 */
function ucf_degree_requirements_notice() {
	if ( ! current_user_can( 'activate_plugins' ) ) {
		return;
	}

	printf( '<div class="notice notice-error"><p>%s</p></div>', esc_html( ucf_degree_requirements_message() ) );
}

if ( ! ucf_degree_requirements_met() ) {
	add_action( 'admin_notices', 'ucf_degree_requirements_notice' );

	if ( defined( 'WP_CLI' ) && WP_CLI ) {
		WP_CLI::warning( ucf_degree_requirements_message() );
	}

	return;
}

define( 'UCF_DEGREE__PLUGIN_URL', plugins_url( basename( __DIR__ ) ) );
define( 'UCF_DEGREE__PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'UCF_DEGREE__STATIC_URL', UCF_DEGREE__PLUGIN_URL . '/static' );
define( 'UCF_DEGREE__PLUGIN_FILE', __FILE__ );

require_once __DIR__ . '/includes/ucf-degree-program-type-tax.php';
require_once __DIR__ . '/includes/ucf-degree-career-path-tax.php';
require_once __DIR__ . '/includes/ucf-degree-interest-tax.php';
require_once __DIR__ . '/includes/ucf-degree-posttype.php';
require_once __DIR__ . '/includes/class-ucf-degree-blocks.php';
require_once __DIR__ . '/api/ucf-degree-api.php';
require_once __DIR__ . '/api/ucf-degree-search-api.php';
require_once __DIR__ . '/includes/ucf-degree-utils.php';
require_once __DIR__ . '/includes/ucf-degree-search-custom-filters.php';
require_once __DIR__ . '/admin/ucf-degree-admin.php';
require_once __DIR__ . '/admin/ucf-degree-config.php';
require_once __DIR__ . '/admin/ucf-degree-messages.php';

require_once __DIR__ . '/common/ucf-degree-common.php';
require_once __DIR__ . '/common/ucf-degree-list-common.php';
require_once __DIR__ . '/common/ucf-degree-career-paths-common.php';
require_once __DIR__ . '/common/ucf-degree-program-types-common.php';

require_once __DIR__ . '/shortcodes/ucf-degree-list-shortcode.php';
require_once __DIR__ . '/shortcodes/ucf-degree-career-paths-shortcode.php';

require_once __DIR__ . '/layouts/ucf-degree-list-classic.php';
require_once __DIR__ . '/layouts/ucf-degree-list-twocol.php';

if ( defined( 'WP_CLI' ) && WP_CLI ) {
	require_once __DIR__ . '/includes/ucf-degree-wpcli.php';
	require_once __DIR__ . '/importers/degree-importer.php';
	require_once __DIR__ . '/importers/degree-interests-importer.php';

	WP_CLI::add_command( 'degrees', 'UCF_Degree_Commands' );
	WP_CLI::add_command( 'interests', 'UCF_Degree_Interests_Commands' );
}

if ( ! function_exists( 'ucf_degree_plugin_activation' ) ) {
	/**
	 * Registers the taxonomies and post type, adds the plugin's options and flushes rewrite rules.
	 *
	 * @return void
	 */
	function ucf_degree_plugin_activation() {
		UCF_Degree_ProgramType::register_programtype();
		UCF_Degree_CareerPath::register_careerpath();
		UCF_Degree_PostType::register_degree_posttype();
		UCF_Degree_Config::add_options();
		flush_rewrite_rules();
	}

	register_activation_hook( UCF_DEGREE__PLUGIN_FILE, 'ucf_degree_plugin_activation' );
}

if ( ! function_exists( 'ucf_degree_plugin_deactivation' ) ) {
	/**
	 * Removes the plugin's options and flushes rewrite rules.
	 *
	 * @return void
	 */
	function ucf_degree_plugin_deactivation() {
		UCF_Degree_Config::delete_options();
		flush_rewrite_rules();
	}

	register_deactivation_hook( UCF_DEGREE__PLUGIN_FILE, 'ucf_degree_plugin_deactivation' );
}

if ( ! function_exists( 'ucf_degree_init' ) ) {
	/**
	 * Hooks the plugin's registration, REST, admin and save actions.
	 *
	 * @return void
	 */
	function ucf_degree_init() {
		add_action( 'init', array( 'UCF_Degree_ProgramType', 'register_programtype' ), 10, 0 );
		add_action( 'init', array( 'UCF_Degree_CareerPath', 'register_careerpath' ), 10, 0 );
		add_action( 'init', array( 'UCF_Degree_Interest', 'register_interest' ), 10, 0 );
		add_action( 'init', array( 'UCF_Degree_PostType', 'register_degree_posttype' ), 10, 0 );
		add_action( 'init', array( 'UCF_Degree_Blocks', 'register' ), 10, 0 );

		if ( UCF_Degree_Config::rest_api_enabled() && UCF_Degree_Config::get_option_or_default( 'rest_api' ) ) {
			add_action( 'ucf_degree_post_type_args', array( 'UCF_Degree_API', 'add_rest_route_to_args' ) );
			add_action( 'rest_api_init', array( 'UCF_Degree_API', 'register_rest_routes' ) );
			add_action( 'rest_api_init', array( 'UCF_Degree_Search_API', 'register_rest_routes' ) );

			add_action( 'posts_orderby', array( 'UCF_Degree_Search_Custom_Filters', 'order_by_tax_orderby' ), 15, 2 );
		}

		if ( ! shortcode_exists( 'career-paths' ) ) {
			add_shortcode( 'career-paths', array( 'UCF_Degree_Career_Paths_List_Shortcode', 'shortcode' ) );
		}

		add_action( 'admin_notices', array( 'UCF_Degree_Messages', 'enqueue_admin_notices' ) );
		add_action( 'admin_enqueue_scripts', array( 'UCF_Degree_Admin', 'enqueue_admin_scripts' ) );

		// Actions for the Search Service writebacks.
		if ( ! defined( 'WP_CLI' ) ) {
			add_action( 'save_post_degree', array( 'UCF_Degree_Common', 'on_save_post' ), 99, 1 );
		}
	}

	add_action( 'plugins_loaded', 'ucf_degree_init' );
}
