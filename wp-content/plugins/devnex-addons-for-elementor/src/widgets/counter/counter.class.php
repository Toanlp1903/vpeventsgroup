<?php

namespace Dnetor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Global_Colors;
use Elementor\Global_Typography;
use Elementor\Group_Control_Typography;

/**
 * DnetorCounter
 *
 * @package DEVNEX
 */
class Counter extends DnetorWidgetBase
{
    function get_name()
    {
        return 'dnetor-counter';
    }

    function get_title()
    {
        return esc_html__('Counter', 'dnetor');
    }

    function get_icon()
    {
        return 'dnetor-badge eicon-counter';
    }

    public function get_keywords()
    {
        return ['dnetor', 'counter'];
    }

    public function get_style_depends()
    {
        return [DEVNEX_PLUGIN_PREFIX . 'counter'];
    }

    public function get_script_depends()
    {
        return ['jquery-numerator', DEVNEX_PLUGIN_PREFIX . 'counter'];
    }

    protected function register_controls()
    {
        $this->section_content();
        $this->section_content_style();
    }

    private function section_content()
    {
        $this->start_controls_section(
            'section_counter',
            [
                'label' => esc_html__('Counter', 'dnetor'),
            ]
        );

        $this->add_control(
            'view',
            [
                'label' => esc_html__('Layout', 'dnetor'),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    'layout_01' => esc_html__('Layout 01', 'dnetor'),
                    'layout_02' => esc_html__('Layout 02', 'dnetor'),
                ],
                'default' => 'layout_01',
            ]
        );

        $this->add_control(
            'starting_number',
            [
                'label' => esc_html__('Starting Number', 'dnetor'),
                'type' => Controls_Manager::NUMBER,
                'default' => 0,
                'dynamic' => [
                    'active' => true,
                ],
            ]
        );

        $this->add_control(
            'ending_number',
            [
                'label' => esc_html__('Ending Number', 'dnetor'),
                'type' => Controls_Manager::NUMBER,
                'default' => 100,
                'dynamic' => [
                    'active' => true,
                ],
            ]
        );

        $this->add_control(
            'prefix',
            [
                'label' => esc_html__('Number Prefix', 'dnetor'),
                'type' => Controls_Manager::TEXT,
                'dynamic' => [
                    'active' => true,
                ],
                'default' => '',
                'placeholder' => 1,
            ]
        );

        $this->add_control(
            'suffix',
            [
                'label' => esc_html__('Number Suffix', 'dnetor'),
                'type' => Controls_Manager::TEXT,
                'dynamic' => [
                    'active' => true,
                ],
                'default' => '',
                'placeholder' => esc_html__('Plus', 'dnetor'),
            ]
        );

        $this->add_control(
            'duration',
            [
                'label' => esc_html__('Animation Duration', 'dnetor'),
                'type' => Controls_Manager::NUMBER,
                'default' => 2000,
                'min' => 100,
                'step' => 100,
            ]
        );

        $this->add_control(
            'title',
            [
                'label' => esc_html__('Title', 'dnetor'),
                'type' => Controls_Manager::TEXT,
                'default' => esc_html__('Cool Number', 'dnetor'),
                'placeholder' => esc_html__('Cool Number', 'dnetor'),
            ]
        );

        $this->end_controls_section();
    }

    private function section_content_style()
    {
        $this->start_controls_section(
            'section_style',
            [
                'label' => esc_html__('Content', 'dnetor'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'align',
            [
                'label' => esc_html__('Alignment', 'dnetor'),
                'type' => Controls_Manager::CHOOSE,
                'options' => dnetor_get_text_align(),
                'prefix_class' => 'elementor%s-align-',
                'conditions' => [
                    'terms'    => [
                        [
                            'name'     => 'view',
                            'operator' => '!=',
                            'value'    => 'nested'
                        ],
                    ]
                ]
            ]
        );

        $this->add_control(
            'number_heading',
            [
                'label' => esc_html__('Number', 'dnetor'),
                'type' => Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'number_color',
            [
                'label' => esc_html__('Text Color', 'dnetor'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .dnetor-counter-number-wrapper' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'number_opacity',
            [
                'label' => esc_html__('Opacity', 'dnetor'),
                'type' => Controls_Manager::SLIDER,
                'default' => [
                    'size' => 0.5,
                ],
                'range' => [
                    'px' => [
                        'max' => 1,
                        'min' => 0.10,
                        'step' => 0.01,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .dnetor-counter-number-wrapper' => 'opacity: {{SIZE}};',
                ],
                'condition' => [
                    'view' => 'nested'
                ]
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'typography_number',
                'selector' => '{{WRAPPER}} .dnetor-counter-number-wrapper',
            ]
        );

        $this->add_control(
            'title_heading',
            [
                'label' => esc_html__('Title', 'dnetor'),
                'type' => Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'title_color',
            [
                'label' => esc_html__('Text Color', 'dnetor'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .dnetor-counter-title' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'typography_title',
                'selector' => '{{WRAPPER}} .dnetor-counter-title',
            ]
        );

        $this->add_responsive_control('title_spacing', [
            'label' => esc_html__('Spacing', 'dnetor'),
            'type' => Controls_Manager::SLIDER,
            'default' => [
                'unit' => 'px',
            ],
            'size_units' => ['px', 'em'],
            'range' => [
                'px' => [
                    'min' => 0,
                    'max' => 100,
                ],
            ],
            'selectors' => [
                '{{WRAPPER}} .dnetor-counter-title' => 'margin-top : {{SIZE}}{{UNIT}}',
            ],
        ]);

        $this->add_control(
            'prefix_heading',
            [
                'label' => esc_html__('Prefix', 'dnetor'),
                'type' => Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'prefix_color',
            [
                'label' => esc_html__('Prefix Color', 'dnetor'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .dnetor-counter-prefix' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'typography_prefix',
                'selector' => '{{WRAPPER}} .dnetor-counter-prefix',
            ]
        );

        $this->add_responsive_control('prefix_spacing', [
            'label' => esc_html__('Spacing', 'dnetor'),
            'type' => Controls_Manager::SLIDER,
            'default' => [
                'unit' => 'px',
            ],
            'size_units' => ['px', 'em'],
            'range' => [
                'px' => [
                    'min' => 0,
                    'max' => 100,
                ],
            ],
            'selectors' => [
                '{{WRAPPER}} .dnetor-counter-prefix' => 'margin-right : {{SIZE}}{{UNIT}}',
            ],
        ]);

        $this->add_control(
            'suffix_heading',
            [
                'label' => esc_html__('Suffix', 'dnetor'),
                'type' => Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'suffix_color',
            [
                'label' => esc_html__('Suffix Color', 'dnetor'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .dnetor-counter-suffix' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'typography_suffix',
                'selector' => '{{WRAPPER}} .dnetor-counter-suffix',
            ]
        );

        $this->add_responsive_control('suffix_spacing', [
            'label' => esc_html__('Spacing', 'dnetor'),
            'type' => Controls_Manager::SLIDER,
            'default' => [
                'unit' => 'px',
            ],
            'size_units' => ['px', 'em'],
            'range' => [
                'px' => [
                    'min' => 0,
                    'max' => 100,
                ],
            ],
            'selectors' => [
                '{{WRAPPER}} .dnetor-counter-suffix' => 'margin-left : {{SIZE}}{{UNIT}}',
            ],
        ]);

        $this->end_controls_section();
    }


    protected function render()
    {
        $settings = $this->get_settings_for_display();
        $this->get_render_template('counter', $settings);
    }
}
