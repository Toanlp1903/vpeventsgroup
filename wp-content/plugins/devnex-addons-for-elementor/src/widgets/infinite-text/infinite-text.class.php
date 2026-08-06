<?php

namespace Dnetor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Text_Stroke;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Image_Size;
use Elementor\Repeater;
use Elementor\Utils;

class InfiniteText extends DnetorWidgetBase
{
    public function get_name()
    {
        return 'dnetor-infinite-text';
    }

    public function get_title()
    {
        return esc_html__('Infinite Text', 'dnetor');
    }

    public function get_icon()
    {
        return 'dnetor-badge eicon-testimonial';
    }

    public function get_keywords()
    {
        return array('infinite text', 'dnetor', 'blockquote', 'dnetor infinite text');
    }

    public function get_style_depends()
    {
        return [DEVNEX_PLUGIN_PREFIX . 'infinite-slider', DEVNEX_PLUGIN_PREFIX . 'infinite-text'];
    }

    protected function register_controls()
    {
        $this->section_content_controls();
        $this->section_style_controls();
    }

    protected function section_content_controls()
    {
        $this->start_controls_section(
            'section_layout',
            [
                'label' => esc_html__('Content', 'dnetor')
            ]
        );

        $this->add_control(
            'text',
            [
                'label' => esc_html__('Text', 'dnetor'),
                'type' => Controls_Manager::TEXTAREA,
                'placeholder' => esc_html__('Enter your Text', 'dnetor'),
                'default' => esc_html__('Add Your Text Here', 'dnetor'),
            ]
        );

        $this->add_control('transition_type', [
            'label' => esc_html__('Transition Type', 'dnetor'),
            'type' => Controls_Manager::SELECT,
            'options' => [
                'right_to_left' => esc_html__('Right To Left', 'dnetor'),
                'left_to_right' => esc_html__('Left To Right', 'dnetor'),
            ],
            'default' => 'right_to_left',
        ]);

        $this->add_control(
            'transition_duration',
            [
                'label' => esc_html__('Duration(s)', 'dnetor'),
                'type'  => Controls_Manager::NUMBER,
                'min'   => 5,
                'max'   => 100,
                'step'  => 1,
                'selectors' => [
                    '{{WRAPPER}} .slider-wrapper' => '--animation-duration: {{VALUE}};',
                ],
            ]
        );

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

        $this->end_controls_section();
    }

    function section_style_controls()
    {
        $this->start_controls_section(
            'section_content_style',
            [
                'label' => esc_html__('Content', 'dnetor'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'item_spacing',
            [
                'label' => esc_html__('Spacing', 'dnetor'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px', '%', 'em'],
                'range' => [
                    'px' => [
                        'min' => 1,
                        'max' => 500,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .slider-item' => 'margin-right: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'slide_blur_width',
            [
                'label' => esc_html__('Blur Effect Width', 'dnetor'),
                'type' => Controls_Manager::SLIDER,
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 1000,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .slider-wrapper:before' => 'width: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .slider-wrapper:after' => 'width: {{SIZE}}{{UNIT}};'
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
                    '{{WRAPPER}} .slider-wrapper' => '--blur_effect_color: {{VALUE}};',
                ],
                'condition' => [
                    'blur_effect' => 'true'
                ]
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'text_typography',
                'selector' => '{{WRAPPER}} .slider-item',
            ]
        );

        $this->add_group_control(
            Group_Control_Text_Stroke::get_type(),
            [
                'name' => 'text_stroke',
                'selector' => '{{WRAPPER}} .slider-item'
            ]
        );

        $this->add_control(
            'text_color',
            [
                'label' => esc_html__('Text Color', 'dnetor'),
                'type' => Controls_Manager::COLOR,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} .slider-item' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'background_color',
            [
                'label' => esc_html__('Background Color', 'dnetor'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .slider-wrapper' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_section();
    }

    public function render()
    {
        $settings = $this->get_settings_for_display();
        $this->get_render_template('infinite-text', $settings);
    }
}
