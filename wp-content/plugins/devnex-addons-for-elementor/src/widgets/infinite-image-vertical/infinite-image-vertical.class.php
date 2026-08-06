<?php

namespace Dnetor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Image_Size;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Css_Filter;
use Elementor\Repeater;
use Elementor\Utils;

class InfiniteImageVertical extends DnetorWidgetBase
{
    public function get_name()
    {
        return 'dnetor-infinite-image-vertical';
    }

    public function get_title()
    {
        return esc_html__('Infinite Image Vertical', 'dnetor');
    }

    public function get_icon()
    {
        return 'dnetor-badge eicon-slider-push';
    }

    public function get_keywords()
    {
        return array('slider vertical', 'dnetor', 'image', 'dnetor infinite slider');
    }

    public function get_style_depends()
    {
        return [DEVNEX_PLUGIN_PREFIX . 'infinite-image-vertical'];
    }

    protected function register_controls()
    {
        $this->section_content_slider();
        $this->section_slide_controls();

        $this->section_slider_style();
        section_separator_icon_style($this);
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
                'default' => 'full',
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

        $this->add_control('transition_type', [
            'label' => esc_html__('Transition Type', 'dnetor'),
            'type' => Controls_Manager::SELECT,
            'options' => [
                'bottom_to_top' => esc_html__('Bottom To Top', 'dnetor'),
                'top_to_bottom' => esc_html__('Top To Bottom', 'dnetor'),
            ],
            'default' => 'bottom_to_top',
        ]);

        $this->add_control(
            'blur_effect',
            [
                'label' => esc_html__('Blur Effect', 'dnetor'),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => esc_html__('Yes', 'dnetor'),
                'label_off' => esc_html__('No', 'dnetor'),
                'return_value' => 'true',
                'default' => '',
            ]
        );

        $this->add_control(
            'transition_duration',
            [
                'label' => esc_html__('Duration(s)', 'dnetor'),
                'type'  => Controls_Manager::NUMBER,
                'min'   => 1,
                'max'   => 100,
                'step'  => 1,
                'selectors' => [
                    '{{WRAPPER}} .slide-vertical-wrapper' => '--vertical-animation-duration: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'separator_icon',
            [
                'label' => esc_html__('Separator Icon', 'dnetor'),
                'type' => Controls_Manager::ICONS,
            ]
        );

        $this->end_controls_section();
    }

    private function section_slider_style()
    {
        $this->start_controls_section(
            'section_slider_style',
            [
                'label' => esc_html__('Slider', 'dnetor'),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'slider_height',
            [
                'label' => esc_html__('Height', 'dnetor'),
                'type' => Controls_Manager::SLIDER,
                'range' => [
                    'px' => [
                        'min' => 400,
                        'max' => 1000,
                    ],
                    'vh' => [
                        'min' => 10,
                        'max' => 100,
                    ],
                ],
                'size_units' => ['px', 'vh'],
                'selectors' => [
                    '{{WRAPPER}} .slide-vertical-wrapper' => 'height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'slide_blur_height',
            [
                'label' => esc_html__('Blur Effect Height', 'dnetor'),
                'type' => Controls_Manager::SLIDER,
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 1000,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .slide-vertical-wrapper:before' => 'height: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .slide-vertical-wrapper:after' => 'height: {{SIZE}}{{UNIT}};'
                ],
                'condition' => [
                    'blur_effect' => 'true'
                ]
            ]
        );

        $this->add_control(
            'blur_effect_color',
            [
                'label' => esc_html__('Blur Effect Color', 'dnetor'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .slide-vertical-wrapper' => '--blur_effect_color: {{VALUE}};',
                ],
                'condition' => [
                    'blur_effect' => 'true'
                ]
            ]
        );

        $this->add_responsive_control(
            'slide_item_spacing',
            [
                'label' => esc_html__('Spacing', 'dnetor'),
                'type' => Controls_Manager::SLIDER,
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 500,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .slider-item' => 'margin-bottom: {{SIZE}}{{UNIT}};'
                ],
            ]
        );

        $this->add_control(
            'slide_background',
            [
                'label' => esc_html__('Background Color', 'dnetor'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .slider-item' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Box_Shadow::get_type(),
            [
                'name'     => 'slide_item_border_shadow',
                'label'    => esc_html__('Box Shadow', 'dnetor'),
                'selector' => '{{WRAPPER}} .slider-item',
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'      => 'slide_border',
                'label'     => esc_html__('Border', 'dnetor'),
                'selector'  => '{{WRAPPER}} .slider-item',
            ]
        );

        $this->add_responsive_control(
            'slide_border_radius',
            [
                'label'      => esc_html__('Border Radius', 'dnetor'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .slider-item' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'slide_padding',
            [
                'label' => esc_html__('Padding', 'dnetor'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors' => [
                    '{{WRAPPER}} .slider-item' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'slide_margin',
            [
                'label' => esc_html__('Margin', 'dnetor'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors' => [
                    '{{WRAPPER}} .slider-item' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();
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
                    '{{WRAPPER}} .slider-item-wrap' => 'width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Box_Shadow::get_type(),
            [
                'name' => 'image_box_shadow',
                'label' => esc_html__('Box Shadow', 'dnetor'),
                'selector' => '{{WRAPPER}} .dnetor-image',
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
        $this->get_render_template('infinite-image-vertical', $settings);
    }
}
