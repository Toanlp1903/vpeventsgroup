<?php

namespace Dnetor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Utils;
use Elementor\Repeater;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Border;

/**
 * DnetorClientLogo
 *
 * @package DEVNEX
 */
class ClientLogo extends DnetorWidgetBase
{
    function get_name()
    {
        return 'dnetor-client-logo';
    }

    function get_title()
    {
        return esc_html__('Client Logo', 'dnetor');
    }

    function get_icon()
    {
        return 'dnetor-badge eicon-logo';
    }

    public function get_keywords()
    {
        return ['dnetor', 'logo', 'client', 'client logo'];
    }

    public function get_style_depends()
    {
        return [DEVNEX_PLUGIN_PREFIX . 'infinite-slider', DEVNEX_PLUGIN_PREFIX . 'client-logo'];
    }

    protected function register_controls()
    {
        $this->section_content();
        $this->section_grid();
        $this->register_style_slide_section();
        $this->section_content_style();
        $this->section_grid_style();
    }

    private function section_content()
    {
        $this->start_controls_section(
            'section_content',
            [
                'label' => esc_html__('Content', 'dnetor'),
            ]
        );

        $this->add_control('effect', [
            'label' => esc_html__('Hover Effect', 'dnetor'),
            'type' => Controls_Manager::SELECT,
            'options' => [
                '' => esc_html__('None', 'dnetor'),
                'gray' => esc_html__('Gray', 'dnetor'),
                'fade' => esc_html__('Fade', 'dnetor'),
            ],
            'default' => '',
        ]);

        $this->add_control(
            'slide_effect',
            [
                'label' => esc_html__('Slider Effect', 'dnetor'),
                'type' => Controls_Manager::SWITCHER,
                'label_on'  => esc_html__('Yes', 'dnetor'),
                'label_off' => esc_html__('No', 'dnetor'),
                'default'   => '',
            ]
        );

        infinite_slider_control($this, [
            'slide_effect' => 'yes'
        ]);

        $repeater = new Repeater();

        $repeater->add_control(
            'logo',
            [
                'label' => esc_html__('Logo', 'dnetor'),
                'type' => Controls_Manager::MEDIA,
                'default' => [
                    'url' => Utils::get_placeholder_image_src(),
                ],
            ]
        );

        $repeater->add_control(
            'link',
            [
                'label' => esc_html__('Link', 'dnetor'),
                'type' => Controls_Manager::URL,
                'placeholder' => esc_html__('https://your-link.com', 'dnetor'),
                'show_external' => true,
                'default' => [
                    'url' => '',
                    'is_external' => true,
                    'nofollow' => true,
                ],
                'separator' => 'after',
            ]
        );

        $this->add_control(
            'items',
            [
                'label'   => esc_html__('Items', 'dnetor'),
                'type'    => Controls_Manager::REPEATER,
                'default' => [
                    [
                        'logo' => ['url' => Utils::get_placeholder_image_src()],
                    ],
                    [
                        'logo' => ['url' => Utils::get_placeholder_image_src()],
                    ],
                    [
                        'logo' => ['url' => Utils::get_placeholder_image_src()],
                    ],
                ],
                'fields'      => $repeater->get_controls(),
            ]
        );

        $this->end_controls_section();
    }

    private function section_grid()
    {
        register_grid_section($this, ['slide_effect!' => 'yes']);
    }

    function register_style_slide_section()
    {
        infinite_slider_style($this, ['slide_effect' => 'yes']);
        section_separator_icon_style($this);
    }

    private function section_content_style()
    {
        $this->start_controls_section(
            'section_content_style',
            [
                'label' => esc_html__('Content', 'dnetor'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'item_width',
            [
                'label' => esc_html__('Width', 'dnetor'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px', '%'],
                'range' => [
                    '%' => [
                        'min' => 1,
                        'max' => 100,
                    ],
                    'px' => [
                        'min' => 1,
                        'max' => 1000,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .dnetor-client-logo-item' => 'width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->start_controls_tabs('client_logo_tabs', ['condition' => [
            'effect!' => ''
        ]]);

        $this->start_controls_tab(
            'client_logo_tab_normal',
            [
                'label' => esc_html__('Normal', 'dnetor'),
            ]
        );

        $this->add_control(
            'client_logo_gray',
            [
                'label' => esc_html__('Gray', 'dnetor'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['%'],
                'default' => ['unit' => '%'],
                'range' => [
                    '%' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .dnetor-client-logo-effect-gray' => '-webkit-filter: gray({{SIZE}}{{UNIT}}); filter: gray({{SIZE}}{{UNIT}});',
                ],
                'condition' => [
                    'effect' => 'gray',
                ],
            ]
        );

        $this->add_control(
            'client_logo_opacity',
            [
                'label' => esc_html__('Opacity', 'dnetor'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['%'],
                'default' => ['unit' => '%'],
                'selectors' => [
                    '{{WRAPPER}} .dnetor-client-logo-effect-gray,{{WRAPPER}} .dnetor-client-logo-effect-fade' => 'opacity : {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab(
            'client_logo_tab_hover',
            [
                'label' => esc_html__('Hover', 'dnetor'),
            ]
        );

        $this->add_control(
            'client_logo_gray_hover',
            [
                'label' => esc_html__('Gray', 'dnetor'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['%'],
                'default' => ['unit' => '%'],
                'range' => [
                    '%' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .dnetor-client-logo-effect-gray:hover' => '-webkit-filter: gray({{SIZE}}{{UNIT}}); filter: gray({{SIZE}}{{UNIT}});',
                ],
                'condition' => [
                    'effect' => 'gray',
                ],
            ]
        );

        $this->add_control(
            'client_logo_opacity_hover',
            [
                'label' => esc_html__('Opacity', 'dnetor'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['%'],
                'default' => ['unit' => '%'],
                'range' => [
                    '%' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .dnetor-client-logo-effect-gray:hover,{{WRAPPER}} .dnetor-client-logo-effect-fade:hover' => 'opacity : {{SIZE}}{{UNIT}};',
                ],
                'condition' => [
                    'effect!' => '',
                ],
            ]
        );


        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->end_controls_section();
    }

    private function section_grid_style()
    {
        register_grid_style_section($this, ['slide_effect!' => 'yes']);
    }

    protected function render()
    {
        $settings = $this->get_settings_for_display();
        $this->get_render_template('client-logo', $settings);
    }
}
