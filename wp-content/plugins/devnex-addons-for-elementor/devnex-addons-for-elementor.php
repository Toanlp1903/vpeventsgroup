<?php
/**
 * Plugin Name: Devnex Addons For Elementor
 * Plugin URI: https://wordpress.org/plugins/devnex-addons-for-elementor
 * Description: Devnex Addons For Elementor is one of the Best Elementor Addons.
 * Version: 1.0.8
 * Author: Devnex
 * Author URI: http://devnex.net/
 * Text Domain: dnetor
 * Domain Path: /languages/
 * License: GPLv2 or later
 * Elementor tested up to: 3.16.1
 * Elementor Pro tested up to: 3.16.0
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}

if (!class_exists('Dnetor_Addon_For_Elementor')) {
    class Dnetor_Addon_For_Elementor
    {

        public function __construct()
        {
            $this->define_constants();
            $this->load_textdomain();

            add_action('plugins_loaded', array($this, 'required_once'));

            if (!did_action('elementor/loaded')) {
                add_action('admin_notices', array($this, 'required_elementor_active'));
                return;
            }
        }

        /**
         *  Define constant
         **/
        private function define_constants()
        {
            define('DEVNEX_VERSION', '1.0.0');
            define('DNETOR_PLUGIN_FILE', __FILE__);
            define('DEVNEX_PLUGIN_PREFIX', 'devnex-');
            define('DEVNEX_PATH', plugin_dir_path(__FILE__));
            define('DEVNEX_URI', trailingslashit(plugin_dir_url(__FILE__)));
        }

        public function load_textdomain()
        {
            $languages = DEVNEX_PATH . 'languages/' . 'devnex-addons-for-elementor-' . get_locale() . '.mo';
            if (file_exists($languages)) {
                load_textdomain('dnetor', $languages);
            }
        }

        /**
         *  Required Once
         **/
        public function required_once()
        {
            require_once DEVNEX_PATH . 'src/helpers/core.php';
            require_once DEVNEX_PATH . 'src/helpers/function.php';
            require_once DEVNEX_PATH . 'src/helpers/layout.php';

            require_once DEVNEX_PATH . 'src/class-controls-manager.php';
            require_once DEVNEX_PATH . 'src/class-widgets-manager.php';
            require_once DEVNEX_PATH . 'src/class-assets-manager.php';
        }

        /**
         *  Elementor Active
         **/
        function required_elementor_active()
        {
            if (!current_user_can('activate_plugins')) {
                return;
            }

            $plugin = 'elementor/elementor.php';
            $installed_plugins = get_plugins();

            if (isset($installed_plugins[$plugin])) {
                if (!is_plugin_active($plugin)) {
                    $activation_url = wp_nonce_url('plugins.php?action=activate&amp;plugin=' . $plugin . '&amp;plugin_status=all&amp;paged=1&amp;s', 'activate-plugin_' . $plugin);
                    $message = sprintf(esc_html('%1$sDevnex Addons For Elementor%2$s requires %1$sElementor%2$s plugin to be active. Please activate Elementor to continue.', 'dnetor'), "<strong>", "</strong>");
                    $button_text = esc_html__('Activate Elementor', 'dnetor');
                    $button = '<p><a href="' . esc_url($activation_url) . '" class="button-primary">' . esc_html($button_text) . '</a></p>';
                    printf('<div class="error"><p>%1$s</p>%2$s</div>', wp_kses_post($message), wp_kses_post($button));
                }
            }
        }
    }

    new Dnetor_Addon_For_Elementor();
}
