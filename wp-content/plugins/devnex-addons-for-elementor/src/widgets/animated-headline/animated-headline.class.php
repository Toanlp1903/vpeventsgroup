<?php

namespace Dnetor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;

/**
 * DnetorAnimatedHeadline
 *
 * @package DEVNEX
 */
class AnimatedHeadline extends DnetorWidgetBase
{
    function get_name()
    {
        return 'dnetor-animated-headline';
    }

    function get_title()
    {
        return esc_html__('Animated Headline', 'dnetor');
    }

    function get_icon()
    {
        return 'dnetor-badge eicon-animated-headline';
    }

    public function get_keywords()
    {
        return ['dnetor', 'animated','headline','heading'];
    }

    protected function register_controls()
    {
        $this->section_content();
        $this->section_content_style();
        $this->section_stroke_style();
    }

    public function get_style_depends()
    {
        return [DEVNEX_PLUGIN_PREFIX . 'animated-headline'];
    }

    public function get_script_depends()
    {
        return [DEVNEX_PLUGIN_PREFIX . 'animated-headline'];
    }

    private function section_content()
    {
        $this->start_controls_section(
            'section',
            [
                'label' => esc_html__('Heading', 'dnetor'),
            ]
        );

        $this->add_control(
            'style',
            [
                'label' => esc_html__('Style', 'dnetor' ),
                'type' => Controls_Manager::SELECT,
                'default' => '01',
                'options' => [
                    '01' => esc_html__( 'Style 01', 'dnetor' ),
                    '02' => esc_html__( 'Style 02', 'dnetor' ),
                    '03' => esc_html__( 'Style 03', 'dnetor' ),
                    '04' => esc_html__( 'Style 04', 'dnetor' ),
                ],
            ]
        );

        $this->add_control(
            'text_animated',
            [
                'label' => esc_html__('Text Animated', 'dnetor'),
                'type' => Controls_Manager::TEXT,
                'default' => esc_html__('animated', 'dnetor'),
            ]
        );

        $this->add_control(
            'text_before',
            [
                'label' => esc_html__('Text Before', 'dnetor'),
                'type' => Controls_Manager::TEXT,
                'default' => esc_html__('This page is', 'dnetor'),
            ]
        );

        $this->add_control(
            'text_after',
            [
                'label' => esc_html__('Text After', 'dnetor'),
                'type' => Controls_Manager::TEXT,
                'default' => esc_html__('headline', 'dnetor'),
            ]
        );

        $this->add_control('text_tag', [
            'label' => esc_html__('HTML Tag', 'dnetor'),
            'type' => Controls_Manager::SELECT,
            'options' => dnetor_get_heading_tags(),
            'default' => 'h2',
        ]);

        $this->end_controls_section();
    }

    private function section_content_style()
    {
        $this->start_controls_section('title_style_section', [
            'label' => esc_html__('Heading', 'dnetor'),
            'tab' => Controls_Manager::TAB_STYLE,
        ]);

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'heading_title_typography',
                'selector' => '{{WRAPPER}} .dnetor-animated-headline',
            ]
        );

        $this->add_responsive_control(
            'heading_align',
            [
                'label' => esc_html__('Text Align', 'dnetor'),
                'type' => Controls_Manager::CHOOSE,
                'options' => dnetor_get_text_align(),
                'prefix_class' => 'elementor%s-align-',
                'default' => '',
            ]
        );

        $this->add_responsive_control('heading_max_width', [
            'label' => esc_html__('Max Width', 'dnetor'),
            'type' => Controls_Manager::SLIDER,
            'size_units' => ['px', '%'],
            'range' => [
                '%' => [
                    'min' => 1,
                    'max' => 100,
                ],
                'px' => [
                    'min' => 1,
                    'max' => 2000,
                ],
            ],
            'selectors' => [
                '{{WRAPPER}} .dnetor-animated-headline' => 'max-width: {{SIZE}}{{UNIT}};',
            ],
        ]);

        $this->add_responsive_control('heading_alignment', [
            'label' => esc_html__('Alignment', 'dnetor'),
            'type' => Controls_Manager::CHOOSE,
            'options' => dnetor_get_alignment(),
            'selectors' => [
                '{{WRAPPER}} .elementor-widget-container' => 'display: -webkit-box; display: -ms-flexbox ; display: flex; -webkit-box-pack:{{VALUE}};-ms-flex-pack:{{VALUE}};justify-content:{{VALUE}}',
            ],
            'condition' => [
                'heading_max_width[size]!' => '',
            ],
        ]);

        $this->start_controls_tabs('heading_title_style_tabs');

        $this->start_controls_tab('heading_title_style_normal_tab', [
            'label' => esc_html__('Normal', 'dnetor'),
        ]);

        $this->add_control(
            'title_color',
            [
                'label' => esc_html__('Color', 'dnetor'),
                'type' => Controls_Manager::COLOR,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} .dnetor-animated-headline' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'animated_color',
            [
                'label' => esc_html__('Animated', 'dnetor'),
                'type' => Controls_Manager::COLOR,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} .dnetor-text-animated' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab('heading_title_style_hover_tab', [
            'label' => esc_html__('Hover', 'dnetor'),
        ]);

        $this->add_control(
            'title_color_hover',
            [
                'label' => esc_html__('Color', 'dnetor'),
                'type' => Controls_Manager::COLOR,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} .dnetor-animated-headline:hover' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'animated_color_hover',
            [
                'label' => esc_html__('Animated', 'dnetor'),
                'type' => Controls_Manager::COLOR,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} .dnetor-animated-headline:hover .dnetor-text-animated' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_tab();
        $this->end_controls_tabs();
        $this->end_controls_section();
    }

    private function section_stroke_style()
    {
        $this->start_controls_section('stroke_style_section', [
            'label' => esc_html__('Stroke', 'dnetor'),
            'tab' => Controls_Manager::TAB_STYLE,
        ]);

        $this->add_control(
            'stroke_delay',
            [
                'label' => esc_html__('Duration(s)', 'dnetor'),
                'type'  => Controls_Manager::NUMBER,
                'min'   => 1,
                'max'   => 100,
                'step'  => 1,
                'selectors' => [
                    '{{WRAPPER}} .dnetor-animated-headline' => '--animated-headline-delay: {{VALUE}}s;',
                ],
            ]
        );

        $this->add_responsive_control('stroke_spacing', [
            'label' => esc_html__('Spacing', 'dnetor'),
            'type' => Controls_Manager::SLIDER,
            'size_units' => ['px', '%'],
            'range' => [
                '%' => [
                    'min' => 1,
                    'max' => 100,
                ],
                'px' => [
                    'min' => 1,
                    'max' => 100,
                ],
            ],
            'selectors' => [
                '{{WRAPPER}} .dnetor-svg' => 'bottom: {{SIZE}}{{UNIT}};',
            ],
        ]);

        $this->add_responsive_control('stroke_width', [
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
                    'max' => 100,
                ],
            ],
            'selectors' => [
                '{{WRAPPER}} .dnetor-svg path' => 'stroke-width: {{SIZE}}{{UNIT}};',
            ],
        ]);

        $this->add_control(
            'stroke_color',
            [
                'label' => esc_html__('Color', 'dnetor'),
                'type' => Controls_Manager::COLOR,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} .dnetor-svg path' => 'stroke: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_section();
    }

    protected function render()
    {
        $settings = $this->get_settings_for_display();
        $this->get_render_template('animated-headline', $settings);
    }
}
