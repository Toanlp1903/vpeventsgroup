<?php

namespace Dnetor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Repeater;
use Elementor\Group_Control_Text_Stroke;

class RadialProgress extends DnetorWidgetBase
{
    public function get_name()
    {
        return 'dnetor-radial-progress';
    }

    public function get_title()
    {
        return esc_html__('Radial Progress', 'dnetor');
    }

    public function get_icon()
    {
        return 'dnetor-badge eicon-counter-circle';
    }

    public function get_keywords()
    {
        return array('radial progress', 'dnetor', 'blockquote', 'dnetor radial progress');
    }

    public function get_style_depends()
    {
        return [DEVNEX_PLUGIN_PREFIX . 'radial-progress'];
    }

    public function get_script_depends()
    {
        return [DEVNEX_PLUGIN_PREFIX . 'radial-progress'];
    }

    protected function register_controls()
    {
        $this->section_content_controls();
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

        $this->add_control(
            'layout',
            [
                'label'     => esc_html__('Layout', 'dnetor'),
                'type'      => Controls_Manager::SELECT,
                'default'   => '01',
                'options'   => [
                    '01' => esc_html__('Layout 01', 'dnetor'),
                    '02' => esc_html__('Layout 02', 'dnetor'),
                ],
            ]
        );

        $this->add_control(
            'progress_number',
            [
                'label' => esc_html__('Progress Number', 'dnetor'),
                'type' => Controls_Manager::NUMBER,
                'default' => 100,
                'min'   => 0,
                'max'   => 100,
            ]
        );

        $this->add_control(
            'progress_text',
            [
                'label' => esc_html__('Progress Text', 'dnetor'),
                'type' => Controls_Manager::TEXT,
                'default' => esc_html__('Performance', 'dnetor'),
                'dynamic' => [
                    'active' => true,
                ],
            ]
        );


        $this->add_control(
            'progress_delay',
            [
                'label' => esc_html__('Delay (milliseconds)', 'dnetor'),
                'type'  => Controls_Manager::NUMBER,
                'min' => 0,
                'step' => 1,
                'default' => 0,
            ]
        );

        $this->add_control(
            'progress_speed',
            [
                'label' => esc_html__('Speed (milliseconds)', 'dnetor'),
                'type'  => Controls_Manager::NUMBER,
                'min' => 0,
                'step' => 1,
                'default' => 1000,
            ]
        );

        $this->end_controls_section();
    }

    function section_style_controls()
    {
        $this->section_content_style();
        $this->section_progress_style();
    }

    public function section_content_style()
    {
        $this->start_controls_section(
            'section_content_style',
            [
                'label' => esc_html__('Content', 'dnetor'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'text_align',
            [
                'label' => esc_html__('Text align', 'dnetor'),
                'type' => Controls_Manager::CHOOSE,
                'options' => dnetor_get_text_align(),
                'selectors' => [
                    '{{WRAPPER}} .dnetor-radial-progress' => 'text-align: {{VALUE}}',
                ],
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
                'label' => esc_html__('Color', 'dnetor'),
                'type' => Controls_Manager::COLOR,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} .dnetor-progress-number' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'number_typography',
                'selector' => '{{WRAPPER}} .dnetor-progress-number',
            ]
        );

        $this->add_control(
            'text_heading',
            [
                'label' => esc_html__('Text', 'dnetor'),
                'type' => Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'text_color',
            [
                'label' => esc_html__('Color', 'dnetor'),
                'type' => Controls_Manager::COLOR,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} .dnetor-progress-text' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'text_typography',
                'selector' => '{{WRAPPER}} .dnetor-progress-text',
            ]
        );

        $this->add_responsive_control(
            'text_spacing',
            [
                'label' => esc_html__('Spacing', 'dnetor'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .dnetor-progress-text' => 'margin-top: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();
    }
    public function section_progress_style()
    {
        $this->start_controls_section(
            'section_progress_style',
            [
                'label' => esc_html__('Progress', 'dnetor'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'progess_full_width',
            [
                'label' => esc_html__('Width', 'dnetor'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px', '%'],
                'range' => [
                    'px' => [
                        'min' => 100,
                        'max' => 500,
                    ],
                    '%' => [
                        'min' => 1,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .radial-progress-inner' => 'width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'progess_size',
            [
                'label' => esc_html__('Progress Size', 'dnetor'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 1,
                        'max' => 4,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .radial-progress-circle-bg, {{WRAPPER}} .radial-progress-circle' => 'stroke-width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'progress_color',
            [
                'label' => esc_html__('Progress Color', 'dnetor'),
                'type' => Controls_Manager::COLOR,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} .radial-progress-circle' => 'stroke: {{VALUE}};',
                ],
            ]
        );
        $this->add_control(
            'background_color',
            [
                'label' => esc_html__('Background Color', 'dnetor'),
                'type' => Controls_Manager::COLOR,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} .radial-progress-circle-bg' => 'stroke: {{VALUE}};',
                    '{{WRAPPER}} .radial-progress-circle' => 'fill: {{VALUE}};',
                ],
            ]
        );


        $this->end_controls_section();
    }

    public function render()
    {
        $settings = $this->get_settings_for_display();
        $this->get_render_template('radial-progress', $settings);
    }
}
