<?php

namespace Dnetor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Image_Size;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Repeater;
use Elementor\Utils;
use Elementor\Group_Control_Border;

class ImageSlider extends DnetorWidgetBase
{
    public function get_name()
    {
        return 'dnetor-image-slider';
    }

    public function get_title()
    {
        return esc_html__('Image Silder', 'dnetor');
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
        return ['swiper', DEVNEX_PLUGIN_PREFIX . 'custom-swiper', DEVNEX_PLUGIN_PREFIX . 'image-slider'];
    }

    public function get_script_depends()
    {
        return ['swiper',  'swiper-config', DEVNEX_PLUGIN_PREFIX . 'slider'];
    }

    protected function register_controls()
    {
        $this->section_content_slider();
        $this->section_slider_options();

        $this->style_image_section_controls();
        register_style_slide_section($this);
        register_style_navigation_section($this);
        register_style_pagination_section($this);
        register_style_scrollbar_section($this);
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
                'default' => 'full',
                'separator' => 'none',
                'condition' => [
                    'image[url]!' => '',
                ],
            ]
        );

        $repeater->add_control(
            'image_link',
            [
                'label' => esc_html__('Link', 'dnetor'),
                'type' => Controls_Manager::URL,
                'dynamic' => [
                    'active' => true,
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

    protected function section_slider_options()
    {
        register_slider_control_section($this);
    }

    function style_image_section_controls()
    {
        $this->start_controls_section('section_style_image', [
            'label' => esc_html__('Image', 'dnetor'),
            'tab' => Controls_Manager::TAB_STYLE,
        ]);

        $this->add_control(
            'hover_effect',
            [
                'label'   => esc_html__('Hover Effect', 'dnetor'),
                'type'    => Controls_Manager::SELECT,
                'default' => '',
                'options' => dnetor_get_image_effect(),
            ]
        );

        $this->add_control(
            'image_overlay',
            [
                'label' => esc_html__('Background Overlay', 'dnetor'),
                'type' => Controls_Manager::COLOR,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} .dnetor-image:before' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Box_Shadow::get_type(),
            [
                'name' => 'image_box_shadow',
                'label' => esc_html__('Box Shadow', 'dnetor'),
                'selector' => '{{WRAPPER}} .dnetor-slider-image',
            ]
        );

        $this->add_responsive_control('image_width', [
            'label' => esc_html__('Width', 'dnetor'),
            'type' => Controls_Manager::SLIDER,
            'size_units' => ['px'],
            'range' => [
                'px' => [
                    'min' => 1,
                    'max' => 1000,
                ],
            ],
            'selectors' => [
                '{{WRAPPER}} .dnetor-slider-image' => 'width: {{SIZE}}{{UNIT}};',
            ],
        ]);

        $this->add_responsive_control('image_height', [
            'label' => esc_html__('Height', 'dnetor'),
            'type' => Controls_Manager::SLIDER,
            'size_units' => ['px'],
            'range' => [
                'px' => [
                    'min' => 1,
                    'max' => 1000,
                ],
            ],
            'selectors' => [
                '{{WRAPPER}} .dnetor-slider-image' => 'width: {{SIZE}}{{UNIT}};',
            ],
        ]);

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name' => 'image_border_type',
                'label' => esc_html__('Border Type', 'dnetor'),
                'selector' => '{{WRAPPER}} .dnetor-slider-image',
                'separator' => 'before',
            ]
        );

        $this->add_responsive_control(
            'image_border_radius',
            [
                'label' => esc_html__('Border Radius', 'dnetor'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .dnetor-slider-image .dnetor-image' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    '{{WRAPPER}} .dnetor-slider-image img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    '{{WRAPPER}} .dnetor-slider-image:before' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'image_margin',
            [
                'label' => esc_html__('Margin', 'dnetor'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .dnetor-slider-image' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();
    }


    public function render()
    {
        $settings = $this->get_settings_for_display();
        $this->get_render_template('image-slider', $settings);
    }
}
