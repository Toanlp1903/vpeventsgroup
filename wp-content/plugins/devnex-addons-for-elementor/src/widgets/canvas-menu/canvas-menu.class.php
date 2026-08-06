<?php

namespace Dnetor\Widgets;

use Elementor\Utils;
use Elementor\Controls_Manager;

/**
 * DnetorCanvasMenu
 *
 * @package DEVNEX
 */
class CanvasMenu extends DnetorWidgetBase
{
    function get_name()
    {
        return 'dnetor-canvas-menu';
    }

    function get_title()
    {
        return esc_html__('Canvas Menu', 'dnetor');
    }

    function get_icon()
    {
        return 'dnetor-badge eicon-nav-menu';
    }

    public function get_keywords()
    {
        return ['dnetor', 'canvas', 'menu', 'canvas-menu'];
    }

    public function get_style_depends()
    {
        return [DEVNEX_PLUGIN_PREFIX . 'canvas-menu'];
    }

    public function get_script_depends()
    {
        return [DEVNEX_PLUGIN_PREFIX . 'canvas-menu'];
    }

    private function get_option_menus()
    {
        $options = array();
        foreach (wp_get_nav_menus() as $menu) {
            $options[$menu->slug] = $menu->name;
        }

        return $options;
    }

    protected function register_controls()
    {
        $this->section_content();
        $this->section_icon_style();
    }

    private function section_content()
    {
        $this->start_controls_section(
            'section_content',
            [
                'label' => esc_html__('Content', 'dnetor'),
            ]
        );

        $menus = $this->get_option_menus();
        if (!empty($menus)) {
            $this->add_control(
                'menu',
                [
                    'label' => esc_html__('Menu', 'dnetor'),
                    'type' => Controls_Manager::SELECT,
                    'options' => $menus,
                    'default' => array_keys($menus)[0],
                ]
            );
        } else {
            $this->add_control(
                'menu',
                [
                    'type' => Controls_Manager::RAW_HTML,
                    'raw' => esc_html('No menus available on your site.', 'dnetor'),
                ]
            );
        }

        $this->end_controls_section();
    }

    private function section_icon_style()
    {
        $this->start_controls_section(
            'section_icon_style',
            [
                'label' => esc_html__('Icon', 'dnetor'),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'icon_color',
            [
                'label' => esc_html__('Color', 'dnetor'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .dnetor-canvas-menu-icon' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_section();
    }

    protected function render()
    {
        $settings = $this->get_settings_for_display();
        $this->get_render_template('canvas-menu', $settings);
    }
}
