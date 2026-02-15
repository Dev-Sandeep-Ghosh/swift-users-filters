<?php
/**
 * SUF_USER_FILTER_Admin_Action Class
 *
 * Handles the admin functionality.
 *
 * @package WordPress
 * @package Plugin name
 * @since 1.0
 */

// Exit if accessed directly
if ( !defined( 'ABSPATH' ) ) exit;
if ( !class_exists( 'SUF_USER_FILTER_Admin_Action' ) ) {
	
	/**
	 *  The SUF_USER_FILTER_Admin_Action Class
	 */
	class SUF_USER_FILTER_Admin_Action {

		function __construct()  {
			if(current_user_can( 'administrator' )){
				add_action( 'admin_init', array( $this, 'SUF_USER_FILTER_action__admin_init' ) );
				add_action( 'manage_users_extra_tablenav', array( $this, 'SUF_USER_FILTER_render_custom_filter_html' ) );
			}
		}

		/*
		   ###     ######  ######## ####  #######  ##    ##  ######
		  ## ##   ##    ##    ##     ##  ##     ## ###   ## ##    ##
		 ##   ##  ##          ##     ##  ##     ## ####  ## ##
		##     ## ##          ##     ##  ##     ## ## ## ##  ######
		######### ##          ##     ##  ##     ## ##  ####       ##
		##     ## ##    ##    ##     ##  ##     ## ##   ### ##    ##
		##     ##  ######     ##    ####  #######  ##    ##  ######
		*/

		/**
		 * Action: admin_init
		 *
		 * - Register admin min js and admin min css
		 *
		 */
		function SUF_USER_FILTER_action__admin_init() {
			// wp_register_script( SUF_USER_FILTER_PREFIX . '_admin_js', SUF_USER_FILTER_URL . 'assets/js/admin.min.js', array( 'jquery' ), SUF_USER_FILTER_VERSION, true );
			// wp_register_style( SUF_USER_FILTER_PREFIX . '_admin_css', SUF_USER_FILTER_URL . 'assets/css/admin.min.css', array(), SUF_USER_FILTER_VERSION );
			wp_register_script( SUF_USER_FILTER_PREFIX . '_admin_js', SUF_USER_FILTER_URL . 'assets/js/admin.js', array( 'jquery' ), SUF_USER_FILTER_VERSION, true );
			wp_register_style( SUF_USER_FILTER_PREFIX . '_admin_css', SUF_USER_FILTER_URL . 'assets/css/admin.css', array(), SUF_USER_FILTER_VERSION );
			$yspl_local_array = array(
				    'plugin_prefix' => SUF_USER_FILTER_PREFIX
			);
			wp_localize_script(SUF_USER_FILTER_PREFIX . '_admin_js', 'yspl_usr_fltr_obj', $yspl_local_array );
			wp_enqueue_script( SUF_USER_FILTER_PREFIX . '_admin_js' );
			wp_enqueue_style(  SUF_USER_FILTER_PREFIX . '_admin_css' );
		}
		/**
		 * admin panel add filter and export button
		*/
		function SUF_USER_FILTER_render_custom_filter_html() {	 
				include_once( SUF_USER_FILTER_DIR . '/inc/admin/html_filter_model_'. SUF_USER_FILTER_PREFIX .'.php' );
		}
		/****
		 * 
		 * 
		 * **/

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
			SUF_USER_FILTER()->admin->action = new SUF_USER_FILTER_Admin_Action;
	} );
}



