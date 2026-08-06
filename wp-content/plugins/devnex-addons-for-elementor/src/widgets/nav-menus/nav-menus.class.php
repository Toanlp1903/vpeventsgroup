<?php

namespace Dnetor\Widgets;

use Elementor\Utils;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;

/**
 * DnetorNavMenu
 *
 * @package DEVNEX
 */
class NavMenus extends DnetorWidgetBase
{
    function get_name()
    {
        return 'dnetor-nav-menus';
    }

    function get_title()
    {
        return esc_html__('Nav Menus', 'dnetor');
    }

    function get_icon()
    {
        return 'dnetor-badge eicon-nav-menu';
    }

    public function get_keywords()
    {
        return ['dnetor', 'nav', 'menu', 'nav-menus'];
    }

    private function get_option_menus()
    {
        $options = [];
        foreach (wp_get_nav_menus() as $menu) {
            $options[$menu->slug] = $menu->name;
        }
        return $options;
    }

    protected function register_controls()
    {
        $this->section_content();
        $this->section_style();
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
                    'raw' => '<strong>' . esc_html__('Your site does not have any menus set up.', 'dnetor') . '</strong>',
                ]
            );
        }

        $this->end_controls_section();
    }

    private function section_style()
    {
        $this->start_controls_section(
            'section_content_style',
            [
                'label' => esc_html__('Content', 'dnetor'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'menu_typography',
                'selector' => '{{WRAPPER}} .site-menu > ul > .menu-item>a',
            ]
        );

        $this->add_control(
            'color',
            [
                'label' => esc_html__('Color', 'financer-framework'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .site-menu > ul > .menu-item > a' => 'color: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'hover_color',
            [
                'label' => esc_html__('Hover Color', 'financer-framework'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .site-menu > ul > .menu-item:hover > a' => 'color: {{VALUE}};',
                ]
            ]
        );

        $this->end_controls_section();
    }

    protected function render()
    {
        $settings = $this->get_settings_for_display();
        $this->get_render_template('nav-menus', $settings);
    }
}
