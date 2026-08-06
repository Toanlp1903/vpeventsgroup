<?php

namespace Dnetor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Image_Size;
use Elementor\Repeater;
use Elementor\Utils;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Css_Filter;

class InfiniteImage extends DnetorWidgetBase
{
    public function get_name()
    {
        return 'dnetor-infinite-image';
    }

    public function get_title()
    {
        return esc_html__('Infinite Image', 'dnetor');
    }

    public function get_icon()
    {
        return 'dnetor-badge eicon-slider-push';
    }

    public function get_keywords()
    {
        return array('slider', 'dnetor', 'image', 'dnetor slider');
    }

    public function get_style_depends()
    {
        return [DEVNEX_PLUGIN_PREFIX . 'infinite-slider', DEVNEX_PLUGIN_PREFIX . 'infinite-image'];
    }

    protected function register_controls()
    {
        $this->section_content_slider();
        $this->section_slide_controls();

        $this->section_slide_style();
        $this->section_image_style();
    }

    protected function section_content_slider()
    {
        $this->start_controls_section(
            'section_content',
            [
                'label' => esc_html__('Items', 'dnetor')
            ]
        );

        $repeater = new Repeater();

        $repeater->add_control(
            'image',
            [
                'label' => esc_html__('Choose Image', 'dnetor'),
                'type' => Controls_Manager::MEDIA,
                'default' => [
                    'url' => Utils::get_placeholder_image_src(),
                ],
            ]
        );

        $repeater->add_group_control(
            Group_Control_Image_Size::get_type(),
            [
                'name' => 'image_size',
                'default' => 'medium',
                'separator' => 'none',
                'condition' => [
                    'image[url]!' => '',
                ],
            ]
        );

        $repeater_default = [
            [
                'image' => [
                    'url' => Utils::get_placeholder_image_src(),
                ],
            ],
            [
                'image' => [
                    'url' => Utils::get_placeholder_image_src(),
                ],
            ],
            [
                'image' => [
                    'url' => Utils::get_placeholder_image_src(),
                ],
            ],
            [
                'image' => [
                    'url' => Utils::get_placeholder_image_src(),
                ],
            ],
            [
                'image' => [
                    'url' => Utils::get_placeholder_image_src(),
                ],
            ],
        ];

        $this->add_control(
            'slide_content',
            [
                'label' => esc_html__('Slide Items', 'dnetor'),
                'type' => Controls_Manager::REPEATER,
                'fields' => $repeater->get_controls(),
                'default' => $repeater_default,
            ]
        );

        $this->end_controls_section();
    }

    protected function section_slide_controls()
    {
        $this->start_controls_section(
            'section_slide',
            [
                'label' => esc_html__('Slide', 'dnetor')
            ]
        );

        infinite_slider_control($this);

        $this->end_controls_section();
    }

    private function section_slide_style()
    {
        infinite_slider_style($this);
        section_separator_icon_style($this);
    }

    private function section_image_style()
    {
        $this->start_controls_section(
            'section_image_style',
            [
                'label' => esc_html__('Image', 'dnetor'),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'hover_effect',
            [
                'label'   => esc_html__('Hover Effect', 'dnetor'),
                'type'    => Controls_Manager::SELECT,
                'default' => '',
                'options' => dnetor_get_image_effect(),
            ]
        );

        $this->start_controls_tabs('image_effects');

        $this->start_controls_tab(
            'normal',
            [
                'label' => esc_html__('Normal', 'dnetor'),
            ]
        );

        $this->add_group_control(
            Group_Control_Css_Filter::get_type(),
            [
                'name'     => 'css_filters',
                'selector' => '{{WRAPPER}} .dnetor-image img',
            ]
        );

        $this->add_control(
            'image_opacity',
            [
                'label'     => esc_html__('Opacity', 'dnetor'),
                'type'      => Controls_Manager::SLIDER,
                'range'     => [
                    'px' => [
                        'max'  => 1,
                        'min'  => 0.10,
                        'step' => 0.01,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .dnetor-image img' => 'opacity: {{SIZE}};',
                ],
            ]
        );

        $this->add_control(
            'background_hover_transition_opacity',
            [
                'label'     => esc_html__('Transition Duration', 'dnetor'),
                'type'      => Controls_Manager::SLIDER,
                'default'   => [
                    'size' => 0.3,
                ],
                'range'     => [
                    'px' => [
                        'max'  => 3,
                        'step' => 0.1,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .dnetor-image img' => 'transition-duration: {{SIZE}}s',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab(
            'hover',
            [
                'label' => esc_html__('Hover', 'dnetor'),
            ]
        );

        $this->add_group_control(
            Group_Control_Css_Filter::get_type(),
            [
                'name'     => 'css_filters_hover',
                'selector' => '{{WRAPPER}} .dnetor-image-box-wrapper:hover .dnetor-image img',
            ]
        );

        $this->add_control(
            'image_opacity_hover',
            [
                'label'     => esc_html__('Opacity', 'dnetor'),
                'type'      => Controls_Manager::SLIDER,
                'range'     => [
                    'px' => [
                        'max'  => 1,
                        'min'  => 0.10,
                        'step' => 0.01,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .dnetor-image-box-wrapper:hover .dnetor-image img' => 'opacity: {{SIZE}};',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->add_responsive_control(
            'image_width',
            [
                'label'      => esc_html__('Width', 'dnetor'),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['px', '%'],
                'range'      => [
                    'px' => [
                        'min'  => 0,
                        'max'  => 1000,
                        'step' => 1,
                    ],
                    '%'  => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'selectors'  => [
                    '{{WRAPPER}} .dnetor-image' => 'width: {{SIZE}}{{UNIT}};',
                ],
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
                    '{{WRAPPER}} .dnetor-image img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();
    }

    public function render()
    {
        $settings = $this->get_settings_for_display();
        $this->get_render_template('infinite-image', $settings);
    }
}
