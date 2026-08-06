<?php

namespace Dnetor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Text_Stroke;
use Elementor\Repeater;

class AdvancedInfiniteText extends DnetorWidgetBase
{
    public function get_name()
    {
        return 'dnetor-advanced-infinite-text';
    }

    public function get_title()
    {
        return esc_html__('Advanced Infinite Text', 'dnetor');
    }

    public function get_icon()
    {
        return 'dnetor-badge eicon-testimonial';
    }

    public function get_keywords()
    {
        return array('advanced infinite text', 'dnetor', 'blockquote', 'dnetor advanced infinite text');
    }

    public function get_style_depends()
    {
        return [DEVNEX_PLUGIN_PREFIX . 'infinite-slider', DEVNEX_PLUGIN_PREFIX . 'advanced-infinite-text'];
    }

    protected function register_controls()
    {
        $this->section_content_controls();
        $this->section_slide_controls();
        $this->section_style_controls();
    }

    protected function section_content_controls()
    {
        $this->start_controls_section(
            'section_content',
            [
                'label' => esc_html__('Content', 'dnetor')
            ]
        );

        $repeater = new Repeater();

        $repeater->add_control(
            'text',
            [
                'label' => esc_html__('Text', 'dnetor'),
                'type' => Controls_Manager::TEXTAREA,
                'placeholder' => esc_html__('Enter Your Text', 'dnetor'),
                'default' => esc_html__('Enter Your Text', 'dnetor'),
            ]
        );

        $this->add_control(
            'items',
            [
                'label'       => esc_html__('Content', 'dnetor'),
                'type'        => Controls_Manager::REPEATER,
                'separator'   => 'before',
                'title_field' => '{{ text }}',
                'default'     => [
                    [
                        'text' => esc_html__('Design', 'dnetor'),
                    ],
                    [
                        'text' => esc_html__('Develop', 'dnetor'),
                    ],
                    [
                        'text' => esc_html__('Influencer', 'dnetor'),
                    ],
                    [
                        'text' => esc_html__('Marketing', 'dnetor'),
                    ],
                    [
                        'text' => esc_html__('Education', 'dnetor'),
                    ],
                    [
                        'text' => esc_html__('Healthcare', 'dnetor'),
                    ],
                ],
                'fields'      => $repeater->get_controls(),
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

    function section_style_controls()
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
                'label' => esc_html__('Color', 'dnetor'),
                'type' => Controls_Manager::COLOR,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} .slider-item' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'item_spacing',
            [
                'label' => esc_html__('Spacing', 'dnetor'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px', '%', 'em'],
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

        $this->add_control(
            'icon_size',
            [
                'label' => esc_html__('Icon Size', 'dnetor'),
                'type' => Controls_Manager::SLIDER,
                'range' => [
                    'px' => [
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .slider-separator-icon' => 'font-size: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .slider-separator-icon svg' => 'width: {{SIZE}}{{UNIT}};',
                ],
                'condition' => [
                    'separator_icon[value]!' => '',
                ]
            ]
        );

        $this->add_control(
            'icon_color',
            [
                'label'     => esc_html__('Icon Color', 'dnetor'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .slider-separator-icon' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .slider-separator-icon svg' => 'fill: {{VALUE}};',
                ],
                'condition' => [
                    'separator_icon[value]!' => '',
                ]
            ]
        );

        $this->end_controls_section();
    }

    public function render()
    {
        $settings = $this->get_settings_for_display();
        $this->get_render_template('advanced-infinite-text', $settings);
    }
}
