<?php

namespace Dnetor\Widgets;

use Dnetor\Controls\Groups\TextGradient;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Text_Shadow;
use Elementor\Group_Control_Text_Stroke;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;

/**
 * DnetorHeading
 *
 * @package DEVNEX
 */
class Heading extends DnetorWidgetBase
{
    function get_name()
    {
        return 'dnetor-heading';
    }

    function get_title()
    {
        return esc_html__('Heading', 'dnetor');
    }

    function get_icon()
    {
        return 'dnetor-badge eicon-t-letter';
    }

    function get_keywords()
    {
        return ['dnetor', 'heading', 'title', 'text'];
    }

    public function get_style_depends()
    {
        return [DEVNEX_PLUGIN_PREFIX . 'heading'];
    }

    protected function register_controls()
    {
        $this->section_heading_content();
        $this->section_description_content();
        $this->section_sub_title_content();
        $this->section_divider_content();

        $this->section_wrapper_style();
        $this->section_heading_style();
        $this->section_description_style();
        $this->section_sub_title_style();
        $this->section_hightlight_style();
        $this->section_divider_style();
    }

    private function section_heading_content()
    {
        $this->start_controls_section(
            'section_title',
            [
                'label' => esc_html__('Heading', 'dnetor'),
            ]
        );

        $this->add_control(
            'heading_title',
            [
                'label' => esc_html__('Text', 'dnetor'),
                'type' => Controls_Manager::TEXTAREA,
                'placeholder' => esc_html__('Enter your title', 'dnetor'),
                'default' => esc_html__('Add Your Heading Text Here', 'dnetor'),
                'description' => esc_html__('Wrap any words with &lt;mark&gt;&lt;/mark&gt; tag to make them highlight.', 'dnetor'),
            ]
        );

        $this->add_control(
            'heading_title_link',
            [
                'label' => esc_html__('Link', 'dnetor'),
                'type' => Controls_Manager::URL,
                'dynamic' => [
                    'active' => true,
                ],
                'default' => [
                    'url' => '',
                ],
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'heading_title_tag',
            [
                'label' => esc_html__('HTML Tag', 'dnetor'),
                'type' => Controls_Manager::SELECT,
                'options' => dnetor_get_heading_tags(),
                'default' => 'h2',
            ]
        );

        $this->end_controls_section();
    }

    private function section_description_content()
    {
        $this->start_controls_section('description_section', [
            'label' => esc_html__('Description', 'dnetor'),
        ]);

        $this->add_control('heading_description', [
            'label' => esc_html__('Text', 'dnetor'),
            'type' => Controls_Manager::WYSIWYG,
        ]);

        $this->end_controls_section();
    }

    private function section_sub_title_content()
    {
        $this->start_controls_section('sub_title_section', [
            'label' => esc_html__('Sub Heading', 'dnetor'),
        ]);

        $this->add_control('heading_sub_title_text', [
            'label' => esc_html__('Text', 'dnetor'),
            'type' => Controls_Manager::TEXTAREA,
            'dynamic' => [
                'active' => true,
            ],
        ]);

        $this->add_control('heading_sub_title_tag', [
            'label' => esc_html__('HTML Tag', 'dnetor'),
            'type' => Controls_Manager::SELECT,
            'options' => dnetor_get_heading_tags(),
            'default' => 'span',
        ]);

        $this->end_controls_section();
    }

    private function section_divider_content()
    {
        $this->start_controls_section('divider_section', [
            'label' => esc_html__('Divider', 'dnetor'),
        ]);

        $this->add_control('heading_divider_enable', [
            'label' => esc_html__('Divider', 'dnetor'),
            'type' => Controls_Manager::SWITCHER,
        ]);

        $this->add_control('heading_divider_position', [
            'label' => esc_html__('Position', 'dnetor'),
            'type' => Controls_Manager::SELECT,
            'options' => [
                'before' => esc_html__('Before Heading', 'dnetor'),
                'after' => esc_html__('After Heading', 'dnetor'),
            ],
            'default' => 'after',
            'condition' => [
                'heading_divider_enable' => 'yes',
            ],
        ]);

        $this->end_controls_section();
    }

    private function section_wrapper_style()
    {
        $this->start_controls_section('wrapper_style_section', [
            'tab' => Controls_Manager::TAB_STYLE,
            'label' => esc_html__('Wrapper', 'dnetor'),
        ]);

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
            'default' => [
                'unit' => 'px',
            ],
            'tablet_default' => [
                'unit' => 'px',
            ],
            'mobile_default' => [
                'unit' => 'px',
            ],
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
                '{{WRAPPER}} .dnetor-heading' => 'max-width: {{SIZE}}{{UNIT}};',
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

        $this->end_controls_section();
    }

    private function section_heading_style()
    {
        $this->start_controls_section('title_style_section', [
            'label' => esc_html__('Heading', 'dnetor'),
            'tab' => Controls_Manager::TAB_STYLE,
            'condition' => [
                'heading_title!' => '',
            ],
        ]);

        $this->add_responsive_control('heading_title_margin', [
            'label' => esc_html__('Margin', 'dnetor'),
            'type' => Controls_Manager::DIMENSIONS,
            'size_units' => ['px', 'em'],
            'selectors' => [
                '{{WRAPPER}} .dnetor-heading-title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
            ],
        ]);

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'heading_title_typography',
                'selector' => '{{WRAPPER}} .dnetor-heading-title',
            ]
        );

        $this->add_group_control(
            Group_Control_Text_Stroke::get_type(),
            [
                'name' => 'heading_title_text_stroke',
                'selector' => '{{WRAPPER}} .dnetor-heading-title',
            ]
        );

        $this->add_group_control(Group_Control_Text_Shadow::get_type(), [
            'name' => 'heading_title_text_shadow',
            'selector' => '{{WRAPPER}} .dnetor-heading-title',
        ]);

        $this->start_controls_tabs('heading_title_style_tabs');

        $this->start_controls_tab('heading_title_style_normal_tab', [
            'label' => esc_html__('Normal', 'dnetor'),
        ]);

        $this->add_group_control(TextGradient::get_type(), [
            'name' => 'heading_title_text_color',
            'selector' => '{{WRAPPER}} .dnetor-heading-title, {{WRAPPER}} .dnetor-heading-title a',
        ]);

        $this->end_controls_tab();

        $this->start_controls_tab('heading_title_style_hover_tab', [
            'label' => esc_html__('Hover', 'dnetor'),
        ]);

        $this->add_group_control(TextGradient::get_type(), [
            'name' => 'heading_title_text_color_hover',
            'selector' => '{{WRAPPER}} .dnetor-heading-title:hover, {{WRAPPER}} .dnetor-heading-title a:hover',
        ]);

        $this->end_controls_tab();
        $this->end_controls_tabs();
        $this->end_controls_section();
    }

    private function section_description_style()
    {
        $this->start_controls_section('description_style_section', [
            'label' => esc_html__('Description', 'dnetor'),
            'tab' => Controls_Manager::TAB_STYLE,
            'condition' => [
                'heading_description!' => '',
            ],
        ]);

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'heading_description_typography',
                'selector' => '{{WRAPPER}} .dnetor-heading-description',
            ]
        );

        $this->add_group_control(TextGradient::get_type(), [
            'name' => 'heading_description_text_color',
            'selector' => '{{WRAPPER}} .dnetor-heading-description',
        ]);

        $this->add_responsive_control('heading_description_spacing_hover', [
            'label' => esc_html__('Spacing', 'dnetor'),
            'type' => Controls_Manager::SLIDER,
            'default' => [
                'unit' => 'px',
            ],
            'size_units' => ['px', 'em'],
            'range' => [
                'px' => [
                    'min' => 0,
                    'max' => 200,
                ],
            ],
            'selectors' => [
                '{{WRAPPER}} .dnetor-heading-description' => 'margin-top : {{SIZE}}{{UNIT}}',
            ],
        ]);

        $this->end_controls_section();
    }

    private function section_sub_title_style()
    {
        $this->start_controls_section('sub_title_style_section', [
            'label' => esc_html__('Sub Heading', 'dnetor'),
            'tab' => Controls_Manager::TAB_STYLE,
            'condition' => [
                'heading_sub_title_text!' => '',
            ],
        ]);

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'heading_sub_title_typography',
                'selector' => '{{WRAPPER}} .dnetor-heading-subtitle',
            ]
        );

        $this->add_group_control(TextGradient::get_type(), [
            'name' => 'heading_sub_title_text_color',
            'selector' => '{{WRAPPER}} .dnetor-heading-subtitle',
        ]);

        $this->add_responsive_control('heading_sub-title_spacing', [
            'label' => esc_html__('Spacing', 'dnetor'),
            'type' => Controls_Manager::SLIDER,
            'default' => [
                'unit' => 'px',
            ],
            'size_units' => ['px', 'em'],
            'range' => [
                'px' => [
                    'min' => 0,
                    'max' => 200,
                ],
            ],
            'selectors' => [
                '{{WRAPPER}} .dnetor-heading-subtitle' => 'margin-bottom : {{SIZE}}{{UNIT}}',
            ],
        ]);

        $this->add_control(
            'heading_sub_title_background_color',
            [
                'label' => esc_html__('Background Color', 'dnetor'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .dnetor-heading-subtitle' => 'background-color: {{VALUE}} !important; background-image: none',
                ],
                'separator' => 'before',
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'      => 'sub_title_border',
                'label'     => esc_html__('Border', 'dnetor'),
                'selector'  => '{{WRAPPER}} .dnetor-heading-subtitle',
            ]
        );

        $this->add_responsive_control(
            'heading_sub_title_border_radius',
            [
                'label' => esc_html__('Border Radius', 'dnetor'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors' => [
                    '{{WRAPPER}} .dnetor-heading-subtitle' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'heading_sub_title_padding',
            [
                'label' => esc_html__('Padding', 'dnetor'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors' => [
                    '{{WRAPPER}} .dnetor-heading-subtitle' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();
    }

    private function section_hightlight_style()
    {
        $this->start_controls_section('heading_mark_style_section', [
            'label' => esc_html__('Highlight Words', 'dnetor'),
            'tab' => Controls_Manager::TAB_STYLE,
            'condition' => [
                'heading_title!' => '',
            ],
        ]);

        $this->start_controls_tabs('heading_mark_style_tabs');

        $this->start_controls_tab('heading_mark_style_normal_tab', [
            'label' => esc_html__('Normal', 'dnetor'),
        ]);

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'heading_mark_typography',
                'selector' => '{{WRAPPER}} .dnetor-heading-title mark',
            ]
        );

        $this->add_group_control(TextGradient::get_type(), [
            'name' => 'heading_mark_text_color',
            'selector' => '{{WRAPPER}} .dnetor-heading-title mark',
        ]);

        $this->add_control('heading_border_enable', [
            'label' => esc_html__('Border', 'dnetor'),
            'type' => Controls_Manager::SWITCHER,
            'selectors' => [
                '{{WRAPPER}} .dnetor-heading-title mark:before' => 'content: "";',
            ],
        ]);

        $this->add_group_control(Group_Control_Background::get_type(), [
            'name' => 'heading_mark_border',
            'selector' => '{{WRAPPER}} .dnetor-heading-title mark:before',
            'condition' => [
                'heading_border_enable' => 'yes',
            ],
        ]);

        $this->add_responsive_control('heading_mark_border_spacing', [
            'label' => esc_html__('Border Spacing', 'dnetor'),
            'type' => Controls_Manager::SLIDER,
            'default' => [
                'unit' => 'px',
            ],
            'size_units' => ['px', 'em'],
            'range' => [
                'px' => [
                    'min' => 0,
                    'max' => 200,
                ],
            ],
            'selectors' => [
                '{{WRAPPER}} .dnetor-heading-title mark:before' => 'top: calc(100% + {{SIZE}}{{UNIT}});',
            ],
            'condition' => [
                'heading_border_enable' => 'yes',
            ],
        ]);

        $this->add_responsive_control('heading_border_width', [
            'label' => esc_html__('Border Width', 'dnetor'),
            'type' => Controls_Manager::SLIDER,
            'default' => [
                'unit' => 'px',
            ],
            'size_units' => ['px', 'em'],
            'range' => [
                'px' => [
                    'min' => 0,
                    'max' => 50,
                ],
            ],
            'selectors' => [
                '{{WRAPPER}} .dnetor-heading-title mark:before' => 'height: {{SIZE}}{{UNIT}};',
            ],
            'condition' => [
                'heading_border_enable' => 'yes',
            ],
        ]);

        $this->end_controls_tab();

        $this->start_controls_tab('heading_mark_style_hover_tab', [
            'label' => esc_html__('Hover', 'dnetor'),
        ]);

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'heading_mark_typography_hover',
                'selector' => '{{WRAPPER}} .dnetor-heading-title mark:hover',
            ]
        );

        $this->add_group_control(TextGradient::get_type(), [
            'name' => 'heading_mark_text_color_hover',
            'selector' => '{{WRAPPER}} .dnetor-heading-title mark:hover',
        ]);

        $this->add_control('heading_border_enable_hover', [
            'label' => esc_html__('Border', 'dnetor'),
            'type' => Controls_Manager::SWITCHER,
            'selectors' => [
                '{{WRAPPER}} .dnetor-heading-title mark:hover:before' => 'content: "";',
            ],
        ]);

        $this->add_group_control(Group_Control_Background::get_type(), [
            'name' => 'heading_mark_background_hover',
            'selector' => '{{WRAPPER}} .dnetor-heading-title mark:hover:before',
            'condition' => [
                'heading_border_enable_hover' => 'yes',
            ],
        ]);

        $this->add_responsive_control('heading_mark_border_spacing_hover', [
            'label' => esc_html__('Border Spacing', 'dnetor'),
            'type' => Controls_Manager::SLIDER,
            'default' => [
                'unit' => 'px',
            ],
            'size_units' => ['px', 'em'],
            'range' => [
                'px' => [
                    'min' => 0,
                    'max' => 200,
                ],
            ],
            'selectors' => [
                '{{WRAPPER}} .dnetor-heading-title mark:hover:before' => 'top: calc(100% + {{SIZE}}{{UNIT}});',
            ],
            'condition' => [
                'heading_border_enable_hover' => 'yes',
            ],
        ]);

        $this->add_responsive_control('heading_mark_border_width_hover', [
            'label' => esc_html__('Border Width', 'dnetor'),
            'type' => Controls_Manager::SLIDER,
            'default' => [
                'unit' => 'px',
            ],
            'size_units' => ['px', 'em'],
            'range' => [
                'px' => [
                    'min' => 0,
                    'max' => 50,
                ],
            ],
            'selectors' => [
                '{{WRAPPER}} .dnetor-heading-title mark:hover:before' => 'height: {{SIZE}}{{UNIT}};',
            ],
            'condition' => [
                'heading_border_enable_hover' => 'yes',
            ],
        ]);

        $this->end_controls_tab();
        $this->end_controls_tabs();
        $this->end_controls_section();
    }

    private function section_divider_style()
    {
        $this->start_controls_section('heading_divider_style_section', [
            'label' => esc_html__('Divider', 'dnetor'),
            'tab' => Controls_Manager::TAB_STYLE,
            'condition' => [
                'heading_divider_enable' => 'yes',
            ],
        ]);


        $this->add_group_control(Group_Control_Background::get_type(), [
            'name' => 'heading_divider_border',
            'selector' => '{{WRAPPER}} .dnetor-heading-divider',
            'condition' => [
                'heading_divider_enable' => 'yes',
            ],
            'fields_options' => [
                'background' => [
                    'default' => 'classic',
                ]
            ],
        ]);

        $this->add_responsive_control('heading_divicer_spacing', [
            'label' => esc_html__('Spacing', 'dnetor'),
            'type' => Controls_Manager::SLIDER,
            'default' => [
                'unit' => 'px',
            ],
            'size_units' => ['px', 'em'],
            'range' => [
                'px' => [
                    'min' => 0,
                    'max' => 200,
                ],
            ],
            'selectors' => [
                '{{WRAPPER}} .dnetor-heading-divider-after .dnetor-heading-divider' => 'margin-top : {{SIZE}}{{UNIT}}',
                '{{WRAPPER}} .dnetor-heading-divider-before .dnetor-heading-divider' => 'margin-bottom : {{SIZE}}{{UNIT}}',
            ],
        ]);

        $this->add_responsive_control('heading_divicer_width', [
            'label' => esc_html__('Width', 'dnetor'),
            'type' => Controls_Manager::SLIDER,
            'default' => [
                'unit' => 'px',
            ],
            'tablet_default' => [
                'unit' => 'px',
            ],
            'mobile_default' => [
                'unit' => 'px',
            ],
            'size_units' => ['px', '%', 'em'],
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
                '{{WRAPPER}} .dnetor-heading-divider' => 'width: {{SIZE}}{{UNIT}};',
            ],
            'condition' => [
                'heading_divider_enable' => 'yes',
            ],
        ]);

        $this->add_responsive_control('heading_divicer_height', [
            'label' => esc_html__('Height', 'dnetor'),
            'type' => Controls_Manager::SLIDER,
            'default' => [
                'unit' => 'px',
            ],
            'tablet_default' => [
                'unit' => 'px',
            ],
            'mobile_default' => [
                'unit' => 'px',
            ],
            'size_units' => ['px', '%', 'em'],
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
                '{{WRAPPER}} .dnetor-heading-divider' => 'height: {{SIZE}}{{UNIT}};',
            ],
            'condition' => [
                'heading_divider_enable' => 'yes',
            ],
        ]);

        $this->end_controls_section();
    }

    protected function render()
    {
        $settings = $this->get_settings_for_display();
        $this->get_render_template('heading', $settings);
    }
}
