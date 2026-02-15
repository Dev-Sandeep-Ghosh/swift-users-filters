<?php
/**
 * SUF_USER_FILTER_Admin_Filter Class
 *
 * Handles the admin functionality.
 *
 * @package WordPress
 * @subpackage Plugin name
 * @since 1.0
 */

// Exit if accessed directly
if ( !defined( 'ABSPATH' ) ) exit;

if ( !class_exists( 'SUF_USER_FILTER_Admin_Filter' ) ) {

	/**
	 *  The SUF_USER_FILTER_Admin_Filter Class
	 */
	class SUF_USER_FILTER_Admin_Filter {

		function __construct() {
				add_filter('pre_get_users',array( $this, 'filter_users_by_job_role_section')  );
		}
		function filter_users_by_job_role_section($query){
				include_once( SUF_USER_FILTER_DIR . '/inc/admin/query_filters.'. SUF_USER_FILTER_PREFIX .'.php' );
		}
		/*
		######## #### ##       ######## ######## ########   ######
		##        ##  ##          ##    ##       ##     ## ##    ##
		##        ##  ##          ##    ##       ##     ## ##
		######    ##  ##          ##    ######   ########   ######
		##        ##  ##          ##    ##       ##   ##         ##
		##        ##  ##          ##    ##       ##    ##  ##    ##
		##       #### ########    ##    ######## ##     ##  ######
		*/


		/*
		######## ##     ## ##    ##  ######  ######## ####  #######  ##    ##  ######
		##       ##     ## ###   ## ##    ##    ##     ##  ##     ## ###   ## ##    ##
		##       ##     ## ####  ## ##          ##     ##  ##     ## ####  ## ##
		######   ##     ## ## ## ## ##          ##     ##  ##     ## ## ## ##  ######
		##       ##     ## ##  #### ##          ##     ##  ##     ## ##  ####       ##
		##       ##     ## ##   ### ##    ##    ##     ##  ##     ## ##   ### ##    ##
		##        #######  ##    ##  ######     ##    ####  #######  ##    ##  ######
		*/


	}
	add_action( 'plugins_loaded', function() {
		if(current_user_can( 'administrator' ))
			SUF_USER_FILTER()->admin->filter = new SUF_USER_FILTER_Admin_Filter;
	} );
}



