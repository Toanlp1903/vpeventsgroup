<?php
if (!defined('ABSPATH')) {
	exit; // Exit if accessed directly.
}

/**
 * Get plugin dir
 *
 * @param string $file
 *
 * @return string
 */
function dnetor_get_plugin_dir($file = '')
{
	return plugin_dir_path(DNETOR_PLUGIN_FILE) . $file;
}


/**
 * Get plugin url
 *
 * @param string $file
 *
 * @return string
 */
function dnetor_get_plugin_url($file = '')
{
	return trailingslashit(plugins_url('/', DNETOR_PLUGIN_FILE)) . $file;
}

/**
 * Get assets url
 *
 * @param $file
 *
 * @return string
 */
function dnetor_get_asset_url($file)
{
	if (!file_exists(dnetor_get_plugin_dir($file)) || (defined('SCRIPT_DEBUG') && SCRIPT_DEBUG)) {
		$normal_file = preg_replace('/(.*)(\.min)((\.css)|(\.js))$/', '$1$3', $file);;
		if ($normal_file != $file) {
			if (file_exists(dnetor_get_plugin_dir($normal_file))) {
				return dnetor_get_plugin_url($normal_file);
			}
		}
	}

	return dnetor_get_plugin_url($file);
}


/**
 * Get plugin version
 *
 * @return string
 */
function dnetor_get_plugin_version()
{
	if (!function_exists('get_plugin_data')) {
		require_once(ABSPATH . 'wp-admin/includes/plugin.php');
	}

	$plugin_data = get_plugin_data(DEVNEX_PATH . 'devnex-addons-for-elementor.php');

	return isset($plugin_data['Version']) ? $plugin_data['Version'] : '1.0.0';
}
