<?php
/**
 * SUF_USER_FILTER Class
 *
 * Handles the plugin functionality.
 *
 * @package WordPress
 * @package Plugin name
 * @since 1.0
 */

// Exit if accessed directly
if ( !defined( 'ABSPATH' ) ) exit;


if ( !class_exists( 'SUF_USER_FILTER' ) ) {

	/**
	 * The main SUF_USER_FILTER class
	 */
	class SUF_USER_FILTER {

		private static $_instance = null;

		var $admin = null,
		    $front = null,
		    $lib   = null;

		public static function instance() {

			if ( is_null( self::$_instance ) )
				self::$_instance = new self();

			return self::$_instance;
		}

		function __construct() {

			add_action( 'plugins_loaded', array( $this, 'action__plugins_loaded' ), 1 );

			# Register plugin activation hook
			register_activation_hook( SUF_USER_FILTER_FILE, array( $this, 'action__plugin_activation' ) );

		}

		/**
		 * Action: plugins_loaded
		 *
		 * -
		 *
		 * @return [type] [description]
		 */
		function action__plugins_loaded() {

			# Load Paypal SDK on int action

			# Action to load custom post type
			add_action( 'init', array( $this, 'action__init' ) );

			global $wp_version;

			# Set filter for plugin's languages directory
			$SUF_USER_FILTER_lang_dir = dirname( SUF_USER_FILTER_PLUGIN_BASENAME ) . '/languages/';
			$SUF_USER_FILTER_lang_dir = apply_filters( 'SUF_USER_FILTER_languages_directory', $SUF_USER_FILTER_lang_dir );

			# Traditional WordPress plugin locale filter.
			$get_locale = get_locale();

			if ( $wp_version >= 4.7 ) {
				$get_locale = get_user_locale();
			}

			# Traditional WordPress plugin locale filter
			$locale = apply_filters( 'plugin_locale',  $get_locale, 'swift-user-filter' );
			$mofile = sprintf( '%1$s-%2$s.mo', 'swift-user-filter', $locale );

			# Setup paths to current locale file
			$mofile_global = WP_LANG_DIR . '/plugins/' . basename( SUF_USER_FILTER_DIR ) . '/' . $mofile;

			if ( file_exists( $mofile_global ) ) {
				# Look in global /wp-content/languages/plugin-name folder
				load_textdomain( 'swift-user-filter', $mofile_global );
			} else {
				# Load the default language files
				load_plugin_textdomain( 'swift-user-filter', false, $SUF_USER_FILTER_lang_dir );
			}
		}

		/**
		 * Action: init
		 *
		 * - If license found then action run
		 *
		 */
		function action__init() {

			flush_rewrite_rules();

			# Post Type: Here you add your post type

		}

		/**
		 * register_activation_hook
		 *
		 * - When active plugin
		 *
		 */
		function action__plugin_activation() {

		}

	}
}

function SUF_USER_FILTER() {
	return SUF_USER_FILTER::instance();
}

SUF_USER_FILTER();



