<?php
/**
 * Plugin Name: Swift User Filter
 * Plugin URL: https://wordpress.org/plugin-url/
 * Description: This plugin helps the admin to filter the users with various ranges of filters.
 * Version: 1.0
 * Author: Sandeep Ghosh
 * Author URI: https://sandeepghosh.com
 * Developer: Sandeep Ghosh
 * Developer E-Mail: contact@sandeepghosh.com
 * Text Domain: swift-user-filter
 * Domain Path: /languages
 *
 * Copyright: © 2009-2019 Plugin author name.
 * License: GNU General Public License v3.0
 * License URI: http://www.gnu.org/licenses/gpl-3.0.html
 */

// Exit if accessed directly
if (!defined('ABSPATH'))
	exit;

/**
 * Basic plugin definitions
 *
 * @package Swift User Filter
 * @since 1.0
 *  SUF_USER_FILTER will be prefix for everyfile, GLOBAL VARIABLE, Class
 */

if (!defined('SUF_USER_FILTER_VERSION')) {
	define('SUF_USER_FILTER_VERSION', '1.0'); // Version of plugin
}

if (!defined('SUF_USER_FILTER_FILE')) {
	define('SUF_USER_FILTER_FILE', __FILE__); // Plugin File
}

if (!defined('SUF_USER_FILTER_DIR')) {
	define('SUF_USER_FILTER_DIR', dirname(__FILE__)); // Plugin dir
}

if (!defined('SUF_USER_FILTER_URL')) {
	define('SUF_USER_FILTER_URL', plugin_dir_url(__FILE__)); // Plugin url
}

if (!defined('SUF_USER_FILTER_PLUGIN_BASENAME')) {
	define('SUF_USER_FILTER_PLUGIN_BASENAME', plugin_basename(__FILE__)); // Plugin base name
}

if (!defined('SUF_USER_FILTER_META_PREFIX')) {
	define('SUF_USER_FILTER_META_PREFIX', 'suf_user_filter_'); // Plugin metabox prefix
}

if (!defined('SUF_USER_FILTER_PREFIX')) {
	define('SUF_USER_FILTER_PREFIX', 'suf_user_filter'); // Plugin prefix
}

/**
 * Initialize the main class
 */

global $pagenow;
if (is_admin() && $pagenow == "users.php") {
	require_once(SUF_USER_FILTER_DIR . '/inc/admin/class.' . SUF_USER_FILTER_PREFIX . '.admin.php');
	require_once(SUF_USER_FILTER_DIR . '/inc/admin/class.' . SUF_USER_FILTER_PREFIX . '.admin.action.php');
	require_once(SUF_USER_FILTER_DIR . '/inc/admin/class.' . SUF_USER_FILTER_PREFIX . '.admin.filter.php');
	require_once(SUF_USER_FILTER_DIR . '/inc/lib/class.' . SUF_USER_FILTER_PREFIX . '.lib.php');
	//Initialize all the things.
	require_once(SUF_USER_FILTER_DIR . '/inc/class.' . SUF_USER_FILTER_PREFIX . '.php');
}

