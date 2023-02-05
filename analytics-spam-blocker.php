<?php
/*
Plugin Name: Analytics Spam Blocker
Plugin URI: https://ajdg.solutions/product/analytics-spam-blocker/?mtm_campaign=spamblocker
Author: Arnan de Gans
Author URI: https://www.arnan.me/?mtm_campaign=spamblocker
Description: Prevent referrer spam from affecting your website analytics. Easily create a local blocklist and report new domains to stay on top of the issue.
Text Domain: analytics-spam-blocker
Domain Path: /languages/
Version: 3.1
License: GPLv3
*/

/* ------------------------------------------------------------------------------------
*  COPYRIGHT NOTICE
*  Copyright 2016-2023 Arnan de Gans. All Rights Reserved.

*  COPYRIGHT NOTICES AND ALL THE COMMENTS SHOULD REMAIN INTACT.
*  By using this code you agree to indemnify Arnan de Gans from any
*  liability that might arise from its use.
------------------------------------------------------------------------------------ */

defined('ABSPATH') or die();

/*--- Version ---------------------------------------*/
define("ASB_DATABASE", 1);
/*-----------------------------------------------------------*/

/*--- Load Files --------------------------------------------*/
$plugin_folder = plugin_dir_path(__FILE__);
require_once($plugin_folder.'/analytics-spam-blocker-functions.php');
require_once($plugin_folder.'/analytics-spam-blocker-api.php');
/*-----------------------------------------------------------*/

/*--- Core --------------------------------------------------*/
register_activation_hook(__FILE__, 'asb_activate');
register_deactivation_hook(__FILE__, 'asb_deactivate');
add_action('ajdg_api_stats_update', 'ajdg_api_stats_update');
load_plugin_textdomain('analytics-spam-blocker', false, 'analytics-spam-blocker/language');
/*-----------------------------------------------------------*/

/*--- Back end ----------------------------------------------*/
if(is_admin()) {
	asb_check_config();
	/*--- Dashboard ---------------------------------------------*/
	add_action('admin_menu', 'spamblocker_dashboard_menu');
	add_action("admin_enqueue_scripts", 'spamblocker_dashboard_scripts');
	add_action("admin_print_styles", 'spamblocker_dashboard_styles');
	add_action('admin_notices', 'spamblocker_notifications_dashboard');
	add_filter('plugin_action_links_' . plugin_basename( __FILE__ ), 'asb_action_links');
	/*--- Actions -----------------------------------------------*/
	if(isset($_POST['asb_report_submit'])) add_action('init', 'asb_report_submit');
	/*--- Updates -----------------------------------------------*/
	if(get_option("ajdg_spamblocker_updates", "Y")) {
		include_once($plugin_folder.'/library/update-api.php');
		$plugin_file = 'analytics-spam-blocker/analytics-spam-blocker.php';
		$plugin_slug = 'analytics-spam-blocker';
		add_filter('site_transient_update_plugins', function($transient) use ($plugin_file, $plugin_slug) {
        	return ajdg_get_update_information($transient, $plugin_file, $plugin_slug);
    	});
		add_filter('plugins_api', function($result, $action, $args) use ($plugin_file, $plugin_slug) {
        	return ajdg_get_plugin_information($result, $action, $args, $plugin_file, $plugin_slug);
    	}, 10, 3);
		add_filter('all_plugins', function($plugin_data) use ($plugin_file, $plugin_slug) {
        	return ajdg_complete_plugin_information($plugin_data, $plugin_file, $plugin_slug);
    	}, 10, 1);
	}
}
/*-----------------------------------------------------------*/

/*-------------------------------------------------------------
 Name:      asb_dashboard_menu
 Purpose:   Add pages to admin menus
-------------------------------------------------------------*/
function spamblocker_dashboard_menu() {
	add_management_page(__('Analytics Spam Blocker', 'analytics-spam-blocker'), __('Analytics Spam Blocker', 'analytics-spam-blocker'), 'manage_options', 'analytics-spam-blocker', 'spamblocker_dashboard');
}

/*-------------------------------------------------------------
 Name:      asb_info
 Purpose:   Admin general info page
-------------------------------------------------------------*/
function spamblocker_dashboard() {
	$status = $action = '';
	$status = (isset($_GET['status'])) ? esc_attr($_GET['status']) : '';
	$action = (isset($_GET['action'])) ? esc_attr($_GET['action']) : '';

	$current_user = wp_get_current_user();

	if($action == 'update-db') asb_check_upgrade();
	if($action == 'update-server') asb_updates();
	?>

	<div class="wrap">
		<h1><?php _e('Analytics Spam Blocker', 'analytics-spam-blocker'); ?></h1>

		<?php
		if($status > 0) asb_status($status);
		include("analytics-spam-blocker-dashboard.php");
		?>

		<br class="clear" />
	</div>
<?php
}
