<?php

namespace Dnetor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Background;

/**
 * DnetorButton
 *
 * @package DEVNEX
 */
class MailChimp extends DnetorWidgetBase
{
    public static function is_enabled()
    {
        return function_exists('_mc4wp_load_plugin');
    }

    function get_name()
    {
        return 'dnetor-mailchimp';
    }

    function get_title()
    {
        return esc_html__('MailChimp', 'dnetor');
    }

    function get_icon()
    {
        return 'dnetor-badge eicon-mailchimp';
    }

    public function get_keywords()
    {
        return ['mailchimp'];
    }

    protected function register_controls()
    {
        $this->section_content();
        $this->section_content_style();
        $this->section_field_style();
        $this->section_button_style();
    }

    private function section_content()
    {
        $this->start_controls_section(
            'section_content',
            [
                'label' => esc_html__('Button', 'dnetor')
            ]
        );

        $this->add_control('layout', [
            'label'        => esc_html__('Layout', 'dnetor'),
            'type'         => Controls_Manager::SELECT,
            'default'      => '01',
            'options'      => [
                '01'  => esc_html__('Layout 01', 'dnetor'),
            ],
        ]);

        $this->add_control('form_id', [
            'label'       => esc_html__('Mailchimp Id', 'dnetor'),
            'description' => esc_html__('Input the id of form. Leave blank to show default form.', 'dnetor'),
            'type'        => Controls_Manager::TEXT,
        ]);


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
            'wrapper_max_width',
            [
                'label' => esc_html__('Max Width', 'dnetor'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'max' => 1000,
                        'min' => 0,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .dnetor-mailchimp' => 'max-width: {{SIZE}}{{UNIT}}; -webkit-box-flex:{{SIZE}}{{UNIT}}; -ms-flex:70px; flex:{{SIZE}}{{UNIT}}',
                ],
            ]
        );

        $this->add_responsive_control('wrapper_alignment', [
            'label' => esc_html__('Alignment', 'dnetor'),
            'type' => Controls_Manager::CHOOSE,
            'options' => [
                'flex-start' => [
                    'title' => esc_html__('Left', 'dnetor'),
                    'icon' => 'eicon-h-align-left',
                ],
                'center' => [
                    'title' => esc_html__('Center', 'dnetor'),
                    'icon' => 'eicon-h-align-center',
                ],
                'flex-end' => [
                    'title' => esc_html__('Right', 'dnetor'),
                    'icon' => 'eicon-h-align-right',
                ],
            ],
            'selectors' => [
                '{{WRAPPER}} .elementor-widget-container' => 'display: -webkit-box; display: -ms-flexbox ; display: flex; -webkit-box-pack:{{VALUE}};-ms-flex-pack:{{VALUE}};justify-content:{{VALUE}}',
            ],
        ]);

        $this->end_controls_section();
    }

    private function section_field_style()
    {
        $this->start_controls_section('form_field_style_section', [
            'label' => esc_html__('Field', 'dnetor'),
            'tab'   => Controls_Manager::TAB_STYLE,
        ]);

        $this->start_controls_tabs('field_colors_tabs');

        $this->start_controls_tab('field_colors_normal_tab', [
            'label' => esc_html__('Normal', 'dnetor'),
        ]);

        $this->add_control('field_text_color', [
            'label'     => esc_html__('Text Color', 'dnetor'),
            'type'      => Controls_Manager::COLOR,
            'selectors' => [
                '{{WRAPPER}} input[type="email"]' => 'color: {{VALUE}};',
            ],
        ]);

        $this->add_control('field_border_color', [
            'label'     => esc_html__('Border Color', 'dnetor'),
            'type'      => Controls_Manager::COLOR,
            'selectors' => [
                '{{WRAPPER}} input[type="email"]' => 'border-color: {{VALUE}};',
            ],
        ]);

        $this->add_control('field_background_color', [
            'label'     => esc_html__('Background Color', 'dnetor'),
            'type'      => Controls_Manager::COLOR,
            'selectors' => [
                '{{WRAPPER}} input[type="email"]' => 'background-color: {{VALUE}};',
            ],
        ]);

        $this->add_control('field_placeholder_color', [
            'label'     => esc_html__('Placeholder Color', 'dnetor'),
            'type'      => Controls_Manager::COLOR,
            'selectors' => [
                '{{WRAPPER}} input::-webkit-input-placeholder' => 'color: {{VALUE}};',
                '{{WRAPPER}} input:-moz-placeholder' => 'color: {{VALUE}};',
                '{{WRAPPER}} input::-moz-placeholder' => 'color: {{VALUE}};',
                '{{WRAPPER}} input:-ms-input-placeholder' => 'color: {{VALUE}};',
            ],
        ]);

        $this->end_controls_tab();

        $this->start_controls_tab('field_colors_focus_tab', [
            'label' => esc_html__('Focus', 'dnetor'),
        ]);

        $this->add_control('field_text_focus_color', [
            'label'     => esc_html__('Text Color', 'dnetor'),
            'type'      => Controls_Manager::COLOR,
            'selectors' => [
                '{{WRAPPER}} input[type="email"]:focus' => 'color: {{VALUE}};',
            ],
        ]);

        $this->add_control('field_border_focus_color', [
            'label'     => esc_html__('Border Color', 'dnetor'),
            'type'      => Controls_Manager::COLOR,
            'selectors' => [
                '{{WRAPPER}} input[type="email"]:focus' => 'border-color: {{VALUE}};',
            ],
        ]);

        $this->add_control('field_background_focus_color', [
            'label'     => esc_html__('Background Color', 'dnetor'),
            'type'      => Controls_Manager::COLOR,
            'selectors' => [
                '{{WRAPPER}} input[type="email"]:focus' => 'background-color: {{VALUE}};',
            ],
        ]);

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->add_responsive_control('field_padding', [
            'label'      => esc_html__('Padding', 'dnetor'),
            'type'       => Controls_Manager::DIMENSIONS,
            'size_units' => ['px', '%'],
            'separator' => 'before',
            'selectors'  => [
                '{{WRAPPER}} input[type="email"]' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
            ],
        ]);

        $this->add_responsive_control('field_border_width', [
            'label'       => esc_html__('Border Width', 'dnetor'),
            'type'        => Controls_Manager::DIMENSIONS,
            'placeholder' => '1',
            'size_units'  => ['px'],
            'selectors'   => [
                '{{WRAPPER}} input[type="email"]' => 'border-width: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
            ],
        ]);

        $this->add_responsive_control('field_border_radius', [
            'label'       => esc_html__('Border Radius', 'dnetor'),
            'type'        => Controls_Manager::DIMENSIONS,
            'placeholder' => '5',
            'size_units'  => ['px', '%'],
            'selectors'   => [
                '{{WRAPPER}} input[type="email"]' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
            ],
        ]);

        $this->end_controls_section();
    }

    private function section_button_style()
    {
        $this->start_controls_section('form_button_style_section', [
            'label' => esc_html__('Button', 'dnetor'),
            'tab'   => Controls_Manager::TAB_STYLE,
        ]);

        $this->start_controls_tabs('button_colors_tabs');

        $this->start_controls_tab('button_colors_normal_tab', [
            'label' => esc_html__('Normal', 'dnetor'),
        ]);

        $this->add_control('button_text_color', [
            'label'     => esc_html__('Text Color', 'dnetor'),
            'type'      => Controls_Manager::COLOR,
            'selectors' => [
                '{{WRAPPER}} input[type="submit"]' => 'color: {{VALUE}};',
            ],
        ]);

        $this->add_control('button_border_color', [
            'label'     => esc_html__('Border Color', 'dnetor'),
            'type'      => Controls_Manager::COLOR,
            'selectors' => [
                '{{WRAPPER}} input[type="submit"]' => 'border-color: {{VALUE}};',
            ],
        ]);

        $this->add_control('button_background_color', [
            'label'     => esc_html__('Background Color', 'dnetor'),
            'type'      => Controls_Manager::COLOR,
            'selectors' => [
                '{{WRAPPER}} input[type="submit"]' => 'background-color: {{VALUE}};',
            ],
        ]);

        $this->add_control('button_icon_color', [
            'label'     => esc_html__('Icon Color', 'dnetor'),
            'type'      => Controls_Manager::COLOR,
            'selectors' => [
                '{{WRAPPER}} label:after' => 'color: {{VALUE}};',
            ],
        ]);

        $this->end_controls_tab();

        $this->start_controls_tab('button_colors_hover_tab', [
            'label' => esc_html__('Hover', 'dnetor'),
        ]);

        $this->add_control('button_text_hover_color', [
            'label'     => esc_html__('Text Color', 'dnetor'),
            'type'      => Controls_Manager::COLOR,
            'selectors' => [
                '{{WRAPPER}} input[type="submit"]:hover' => 'color: {{VALUE}};',
            ],
        ]);

        $this->add_control('button_border_hover_color', [
            'label'     => esc_html__('Border Color', 'dnetor'),
            'type'      => Controls_Manager::COLOR,
            'selectors' => [
                '{{WRAPPER}} input[type="submit"]:hover' => 'border-color: {{VALUE}};',
            ],
        ]);

        $this->add_control('button_background_hover_color', [
            'label'     => esc_html__('Background Color', 'dnetor'),
            'type'      => Controls_Manager::COLOR,
            'selectors' => [
                '{{WRAPPER}} input[type="submit"]:hover' => 'background-color: {{VALUE}};',
            ],
        ]);

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->add_responsive_control('button_margin', [
            'label'      => esc_html__('Margin', 'dnetor'),
            'type'       => Controls_Manager::DIMENSIONS,
            'size_units' => ['px', '%'],
            'separator' => 'before',
            'selectors'  => [
                '{{WRAPPER}} input[type="submit"]' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
            ],
        ]);

        $this->add_responsive_control('button_padding', [
            'label'      => esc_html__('Padding', 'dnetor'),
            'type'       => Controls_Manager::DIMENSIONS,
            'size_units' => ['px', '%'],
            'selectors'  => [
                '{{WRAPPER}} input[type="submit"]' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
            ],
        ]);

        $this->add_responsive_control('button_border_width', [
            'label'       => esc_html__('Border Width', 'dnetor'),
            'type'        => Controls_Manager::DIMENSIONS,
            'placeholder' => '1',
            'size_units'  => ['px'],
            'selectors'   => [
                '{{WRAPPER}} input[type="submit"]' => 'border-width: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
            ],
        ]);

        $this->add_responsive_control('button_border_radius', [
            'label'       => esc_html__('Border Radius', 'dnetor'),
            'type'        => Controls_Manager::DIMENSIONS,
            'placeholder' => '5',
            'size_units'  => ['px', '%'],
            'selectors'   => [
                '{{WRAPPER}} input[type="submit"]' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
            ],
        ]);

        $this->end_controls_section();
    }

    protected function render()
    {
        $settings = $this->get_settings_for_display();
        $this->get_render_template('mailchimp', $settings);
    }
}
