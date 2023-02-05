<?php
/* ------------------------------------------------------------------------------------
*  COPYRIGHT AND TRADEMARK NOTICE
*  Copyright 2012-2023 Arnan de Gans. All Rights Reserved.

*  COPYRIGHT NOTICES AND ALL THE COMMENTS SHOULD REMAIN INTACT.
*  By using this code you agree to indemnify Arnan de Gans from any
*  liability that might arise from its use.
------------------------------------------------------------------------------------ */

/*-------------------------------------------------------------
 AJdG Solutions Update Library for non-license updates
---------------------------------------------------------------
 Changelog:
---------------------------------------------------------------
1.0 - 29 January 2023
	* Inherit all basic functions from Update Library 2.2.3 for licensed updates
	* Stripped all license code from library
-------------------------------------------------------------*/

if(!function_exists('ajdg_get_update_information')) {
	/*-------------------------------------------------------------
 	Name:      ajdg_get_update_information
 	Purpose:   Tell WordPress if there is an update
	-------------------------------------------------------------*/
	function ajdg_get_update_information($transient, $plugin_file, $plugin_slug) {
		if(empty($transient->checked)) return $transient;

		$data = ajdg_update_check($plugin_file, $plugin_slug);
		if($data) {
			$plugins = get_plugins();
			if(version_compare($plugins[$plugin_file]['Version'], $data['version'], '<')
				AND version_compare(get_bloginfo('version'), $data['requires_wp'], '>=')
				AND version_compare(PHP_VERSION, $data['requires_php'], '>=')) {

				$result = new stdClass();
				$result->id = $plugin_file; // Not required?
				$result->slug = $data['slug'];
				$result->plugin = $plugin_file;
				$result->new_version = $data['version'];
				$result->tested = $data['tested'];
				$result->requires = $data['requires_wp'];
				$result->requires_php = $data['requires_php'];
				$result->package = $data['download_url'];
				$result->url = $data['plugin_url'];
				$result->upgrade_notice = "<strong>Update Summary:</strong> ".$data['upgrade_note'];
				$result->icons = array('1x' => $data['icons']['low'], '2x' => $data['icons']['high']);
				$result->banners = array('low' => $data['banners']['low'], 'high' => $data['banners']['high']);
				$result->banners_rtl = array('low' => $data['banners']['low'], 'high' => $data['banners']['high']); // Same as banners

				$transient->response[$result->plugin] = $result;
			}
		}

		return $transient;
	}

	/*-------------------------------------------------------------
		Name:      ajdg_complete_plugin_information
		Purpose:   Add slug and id to plugin_data for Plugin Details popup
	-------------------------------------------------------------*/
	function ajdg_complete_plugin_information($plugin_data, $plugin_file, $plugin_slug) {
		if(!array_key_exists('id', $plugin_data[$plugin_file])) {
			$plugin_data[$plugin_file]['id'] = $plugin_file; // Maybe redundant
		}
		if(!array_key_exists('slug', $plugin_data[$plugin_file])) {
			$plugin_data[$plugin_file]['slug'] = $plugin_slug;
		}

		return $plugin_data;
	}

	/*-------------------------------------------------------------
		Name:      ajdg_get_plugin_information
		Purpose:   Grab plugin_information from transient data for Plugin details popup
	-------------------------------------------------------------*/
	function ajdg_get_plugin_information($result, $action, $args, $plugin_file, $plugin_slug) {
		if($action == 'plugin_information' AND $args->slug == $plugin_slug) {
			$data = ajdg_update_check($plugin_file, $plugin_slug);

			if($data) {
				$result = new stdClass();
				$result->name = $data['name'];
				$result->slug = $data['slug'];
				$result->version = $data['version'];
				$result->tested = $data['tested'];
				$result->requires = $data['requires_wp'];
				$result->requires_php = $data['requires_php'];
				$result->download_link = $data['download_url'];
				$result->last_updated = $data['release_date'];
				$result->active_installs = $data['active_installs'];
				$result->author = $data['author'];
				$result->homepage = $data['plugin_url'];
				$result->donate_link = $data['donate_link'];
				$result->banners = array('low' => $data['banners']['low'], 'high' => $data['banners']['high']);
				$result->sections = array(
					'description' => stripslashes($data['sections']['description']),
					'changelog' => $data['sections']['changelog']
				);
			}
		}

		return $result;
	}

	/*-------------------------------------------------------------
		Name:		ajdg_update_check
		Purpose:	Download plugin data from ajdg.solutions
		Caution:	Possibly shared between plugins
	-------------------------------------------------------------*/
	function ajdg_update_check($plugin_file, $plugin_slug) {
		$data = get_site_transient('ajdg_update_'.$plugin_slug);

		if(!$data) {
			$registration = get_option('ajdg_activate_'.$plugin_slug, false);
			if(!$registration) {
				// Prepare for registration
				$registration = md5(strtolower($plugin_slug.get_option('siteurl')));
				update_option('ajdg_activate_'.$plugin_slug, array('status' => 1, 'instance' => $registration, 'activated' => time(), 'deactivated' => 0, 'type' => '', 'key' => '', 'email' => '', 'version' => '', 'created' => ''));
			} else {
				// Without a license we just need the instance
				$registration = $registration['instance'];
			}

			$plugins = get_plugins();
			$plugin_version = $plugins[$plugin_file]['Version'];

			$request = array('slug' => $plugin_slug, 'instance' => $registration, 'platform' => '', 'action' => 'basic_check', 'et' => microtime(true));
			$args = array('headers' => array('Accept' => 'multipart/form-data'), 'body' => array('r' => serialize($request)), 'user-agent' => $plugin_slug.'/'.$plugin_version.';', 'sslverify' => false, 'timeout' => 5);

			$response = wp_remote_post('https://ajdg.solutions/api/updates/8/', $args);

			if(!is_wp_error($response)) {
				$data = json_decode($response['body'], 1);

				if(!is_array($data)) $data = array();

				$data['slug'] = (array_key_exists('slug', $data)) ? $data['slug'] : '';
				$data['name'] = (array_key_exists('name', $data)) ? $data['name'] : '';
				$data['release_date'] = (array_key_exists('release_date', $data)) ? $data['release_date'] : '';
				$data['version'] = (array_key_exists('version', $data)) ? $data['version'] : 0;
				$data['tested'] = (array_key_exists('tested', $data)) ? $data['tested'] : '4.9';
				$data['requires_wp'] = (array_key_exists('requires_wp', $data)) ? $data['requires_wp'] : '4.9';
				$data['requires_php'] = (array_key_exists('requires_php', $data)) ? $data['requires_php'] : '5.6';
				$data['author'] = (array_key_exists('author', $data)) ? $data['author'] : '';
				$data['donate_link'] = (array_key_exists('donate_link', $data)) ? $data['donate_link'] : '';
				$data['plugin_url'] = (array_key_exists('plugin_url', $data)) ? $data['plugin_url'] : '';
				$data['download_url'] = (array_key_exists('download_url', $data)) ? $data['download_url'] : '';
				$data['active_installs'] = (array_key_exists('active_installs', $data)) ? $data['active_installs'] : 0;
				$data['upgrade_note'] = (array_key_exists('upgrade_note', $data)) ? $data['upgrade_note'] : '';

				if(array_key_exists('icons', $data)) {
					$data['icons']['low'] = (array_key_exists('low', $data['icons'])) ? $data['icons']['low'] : '';
					$data['icons']['high'] = (array_key_exists('high', $data['icons'])) ? $data['icons']['high'] : '';
				} else {
					$data['icons'] = array('low' => '', 'high' => '');
				}

				if(array_key_exists('banners', $data)) {
					$data['banners']['low'] = (array_key_exists('low', $data['banners'])) ? $data['banners']['low'] : '';
					$data['banners']['high'] = (array_key_exists('high', $data['banners'])) ? $data['banners']['high'] : '';
				} else {
					$data['banners'] = array('low' => '', 'high' => '');
				}

				if(array_key_exists('sections', $data)) {
					$data['sections']['description'] = (array_key_exists('description', $data['sections'])) ? $data['sections']['description'] : '';
					$data['sections']['changelog'] = (array_key_exists('changelog', $data['sections'])) ? $data['sections']['changelog'] : '';
				} else {
					$data['sections'] = array('description' => 'Visit <a href="https://ajdg.solutions/" target="_blank">ajdg.solutions</a>.', 'changelog' => 'Visit <a href="https://ajdg.solutions/" target="_blank">ajdg.solutions</a>.');
				}

				$data['created'] = (array_key_exists('created', $data)) ? $data['created'] : 0;

				// Store response
				set_site_transient('ajdg_update_'.$plugin_slug, $data, 172800); // 48 hours
//				set_site_transient('ajdg_update_'.$plugin_slug, $data, 60); // 1 Minute for DEBUG
			}
		}

		return $data;
	}
}
?>
