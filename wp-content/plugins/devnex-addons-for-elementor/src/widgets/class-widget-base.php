<?php

namespace Dnetor\Widgets;

use Elementor\Widget_Base;
use Elementor\Utils;

/**
 * DnetorWidgetBase
 *
 * @package DEVNEX
 */
abstract class DnetorWidgetBase extends Widget_Base
{
    /**
     * @return array
     */
    public function get_categories()
    {
        return ['dnetor-elements'];
    }

    /**
     * Get render template
     *
     * @param string $tpl_name
     */
    protected function get_render_template($tpl_name, $settings = [])
    {
        $located   = '';
        $tpl_name  = trim(str_replace('.php', '', $tpl_name), DIRECTORY_SEPARATOR);
        $template_name = sprintf('%s.tpl.php', $tpl_name);

        $plugin_template_path = sprintf('%ssrc/widgets/%s/%s', DEVNEX_PATH, $tpl_name, $template_name);

        if (file_exists($plugin_template_path)) {
            $located = $plugin_template_path;
        }

        if ($located) {
            if (!$settings) {
                $settings = $this->get_settings_for_display();
            }

            include $located;
        } else {
            printf(esc_html('Failed to load template with slug "%s" and name "%s".', 'dnetor'), esc_html($tpl_slug), esc_html($tpl_name));
        }
    }


    /**
     * Get render template
     *
     * @param string $tpl_name
     */
    protected function get_view_template($tpl_name)
    {
        $located   = '';
        $tpl_name  = trim(str_replace('.php', '', $tpl_name), DIRECTORY_SEPARATOR);
        $template_name = sprintf('%s.view.php', $tpl_name);

        $plugin_template_path = sprintf('%ssrc/widgets/%s/%s', DEVNEX_PATH, $tpl_name, $template_name);

        if (file_exists($plugin_template_path)) {
            $located = $plugin_template_path;
        }

        if ($located) {
            include $located;
        }
    }
}
