<?php

namespace Dnetor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Border;

/**
 * DnetorInstagram
 *
 * @package DEVNEX
 */
final class Instagram extends DnetorWidgetBase
{
    function get_name()
    {
        return 'dnetor-instagram';
    }

    function get_title()
    {
        return esc_html__('Instagram', 'dnetor');
    }

    function get_icon()
    {
        return 'dnetor-badge eicon-instagram-gallery';
    }

    function get_keywords()
    {
        return ['instagram', 'title', 'text'];
    }

    public function get_script_depends()
    {
        return array('slick');
    }

    protected function register_controls()
    {
        $this->section_content();
        $this->section_grid();
        $this->section_style();
        $this->section_grid_style();
    }

    private function section_content()
    {
        $this->start_controls_section(
            'content_section',
            [
                'label' => esc_html__('Content', 'dnetor'),
            ]
        );

        $this->add_control(
            'access_token',
            [
                'label'       => esc_html__('Instagram Access Token', 'dnetor'),
                'type'        => Controls_Manager::TEXT,
                'label_block' => true,
                'description' => wp_kses_post('<a href="https://www.youtdne.com/watch?v=X2ndbJAnQKM" target="_blank">Lookup your Access Token</a>', 'dnetor'),
            ]
        );

        $this->add_control(
            'limit',
            [
                'label'   => esc_html__('Item Limit', 'dnetor'),
                'type'    => Controls_Manager::NUMBER,
                'min'     => 1,
                'max'     => 200,
                'step'    => 1,
                'default' => 8,
            ]
        );

        $this->end_controls_section();
    }

    private function section_style()
    {
        $this->start_controls_section('section_style', [
            'tab' => Controls_Manager::TAB_STYLE,
            'label' => esc_html__('Content', 'dnetor'),
        ]);

        $this->add_control(
            'image_heading',
            [
                'label' => esc_html__('Image', 'dnetor'),
                'type' => Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'image_overlay',
            [
                'label'     => esc_html__('Overlay', 'dnetor'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .dnetor-image .image:after' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'     => 'image_border',
                'label'    => esc_html__('Border', 'dnetor'),
                'selector' => '{{WRAPPER}} .dnetor-image',
            ]
        );

        $this->add_responsive_control(
            'image_border_radius',
            [
                'label'      => esc_html__('Border Radius', 'dnetor'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .dnetor-image' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    '{{WRAPPER}} .dnetor-image .image:after' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'icon_heading',
            [
                'label' => esc_html__('Icon', 'dnetor'),
                'type' => Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'icon_color',
            [
                'label'     => esc_html__('Color', 'dnetor'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .dnetor-instagram-icon' => 'color: {{VALUE}};',
                ]
            ]
        );

        $this->add_responsive_control(
            'icon_size',
            [
                'label'      => esc_html__('Font Size', 'dnetor'),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range'      => [
                    'px' => [
                        'min'  => 0,
                        'max'  => 100,
                        'step' => 1,
                    ],
                ],
                'selectors'  => [
                    '{{WRAPPER}} .dnetor-instagram-icon' => 'font-size: {{SIZE}}{{UNIT}};',
                ],
                'separator'  => 'before',
            ]
        );

        $this->end_controls_section();
    }

    private function section_grid()
    {
        register_grid_section($this);
    }

    private function section_grid_style()
    {
        register_grid_style_section($this);
    }

    protected function render()
    {
        $settings = $this->get_settings_for_display();
        $this->get_render_template('instagram', $settings);
    }
}
