<?php

namespace Dnetor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Repeater;
use Elementor\Utils;

/**
 * DnetorImageBox
 *
 * @package DEVNEX
 */
class HorizontalAccordion extends DnetorWidgetBase
{
    function get_name()
    {
        return 'dnetor-horizontal-accordion';
    }

    function get_title()
    {
        return esc_html__('Horizontal Accordion', 'dnetor');
    }

    function get_icon()
    {
        return 'dnetor-badge eicon-accordion';
    }

    public function get_keywords()
    {
        return ['dnetor', 'horizontal accordion', 'toggle', 'faq', 'faq schema', 'collapsible'];
    }

    public function get_style_depends()
    {
        return [DEVNEX_PLUGIN_PREFIX . 'horizontal-accordion'];
    }

    public function get_script_depends()
    {
        return [DEVNEX_PLUGIN_PREFIX . 'horizontal-accordion'];
    }

    protected function register_controls()
    {
        $this->section_items();

        $this->style_heading_section();
        $this->style_content_section();
    }

    private function section_items()
    {
        $this->start_controls_section(
            'section_items',
            [
                'label' => esc_html__('Items', 'dnetor'),
            ]
        );

        $repeater = new Repeater();

        $repeater->add_control('header', [
            'label' => esc_html__('Header', 'dnetor'),
            'type' => Controls_Manager::TEXT,
            'dynamic' => [
                'active' => true,
            ],
        ]);

        $repeater->add_control('title', [
            'label' => esc_html__('Title', 'dnetor'),
            'type' => Controls_Manager::TEXT,
            'dynamic' => [
                'active' => true,
            ],
        ]);

        $repeater->add_control(
            'description',
            [
                'label' => esc_html__('Description', 'dnetor'),
                'type' => Controls_Manager::TEXTAREA,
                'dynamic' => [
                    'active' => true,
                ],
                'rows' => 10,
            ]
        );

        $repeater->add_control('image', [
            'label'   => esc_html__('Choose Image', 'dnetor-elementor'),
            'type'    => Controls_Manager::MEDIA,
            'dynamic' => [
                'active' => true,
            ],
            'default' => [
                'url' => Utils::get_placeholder_image_src(),
            ],
        ]);

        $repeater->add_control(
            'item_background_color',
            [
                'label' => esc_html__('Background Color', 'dnetor'),
                'type' => Controls_Manager::COLOR,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} {{CURRENT_ITEM}}' => 'background-color: {{VALUE}} !important;',
                ],
            ]
        );

        $this->add_control('items', [
            'label'       => esc_html__('Items', 'dnetor-elementor'),
            'type'        => Controls_Manager::REPEATER,
            'fields'      => $repeater->get_controls(),
            'default'     => [
                [
                    'header' => esc_html__('1. Target audience', 'dnetor-elementor'),
                    'title' => esc_html__('Up to 20% cash back', 'dnetor-elementor'),
                    'description' => esc_html__('It is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout. The point of using Lorem Ipsum is that it has a more-or-less normal.', 'dnetor-elementor'),
                ],
                [
                    'header' => esc_html__('2. High conversation rate', 'dnetor-elementor'),
                    'title' => esc_html__('High coversation rate', 'dnetor-elementor'),
                    'description' => esc_html__('It is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout. The point of using Lorem Ipsum is that it has a more-or-less normal.', 'dnetor-elementor'),
                ],
                [
                    'header' => esc_html__('3. Save more every day', 'dnetor-elementor'),
                    'title' => esc_html__('Save more every day', 'dnetor-elementor'),
                    'description' => esc_html__('It is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout. The point of using Lorem Ipsum is that it has a more-or-less normal.', 'dnetor-elementor'),
                ]
            ],
            'title_field' => '{{{ header }}}',
        ]);

        $this->end_controls_section();
    }

    private function style_heading_section()
    {
        $this->start_controls_section(
            'section_style_heading',
            [
                'label' => esc_html__('Heading', 'dnetor'),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'heading_color',
            [
                'label' => esc_html__('Color', 'dnetor'),
                'type' => Controls_Manager::COLOR,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} .dnetor-horizontal-accordion-header a' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'heading_color_hover',
            [
                'label' => esc_html__('Color Hover', 'dnetor'),
                'type' => Controls_Manager::COLOR,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} .dnetor-horizontal-accordion-header a:hover' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'heading_typography',
                'selector' => '{{WRAPPER}} .dnetor-horizontal-accordion-header, {{WRAPPER}} .dnetor-horizontal-accordion-header a',
            ]
        );

        $this->end_controls_section();
    }

    private function style_content_section()
    {
        $this->start_controls_section(
            'section_style_content',
            [
                'label' => esc_html__('Content', 'dnetor'),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'content_padding',
            [
                'label' => esc_html__('Padding', 'dnetor'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .dnetor-horizontal-accordion-content' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'heading_title',
            [
                'label' => esc_html__('Title', 'dnetor'),
                'type' => Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_responsive_control(
            'title_spacing',
            [
                'label' => esc_html__('Spacing', 'dnetor'),
                'type' => Controls_Manager::SLIDER,
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .dnetor-horizontal-accordion-title' => 'margin-bottom: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'title_color',
            [
                'label' => esc_html__('Color', 'dnetor'),
                'type' => Controls_Manager::COLOR,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} .dnetor-horizontal-accordion-title' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'title_color_hover',
            [
                'label' => esc_html__('Color Hover', 'dnetor'),
                'type' => Controls_Manager::COLOR,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} .dnetor-horizontal-accordion-title:hover' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'title_typography',
                'selector' => '{{WRAPPER}} .dnetor-horizontal-accordion-title, {{WRAPPER}} .dnetor-horizontal-accordion-title a',
            ]
        );

        $this->add_control(
            'heading_description',
            [
                'label' => esc_html__('Description', 'dnetor'),
                'type' => Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'description_color',
            [
                'label' => esc_html__('Color', 'dnetor'),
                'type' => Controls_Manager::COLOR,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} .dnetor-horizontal-accordion-description' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'description_typography',
                'selector' => '{{WRAPPER}} .dnetor-horizontal-accordion-description',
            ]
        );

        $this->add_control(
            'heading_image',
            [
                'label' => esc_html__('Image', 'dnetor'),
                'type' => Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_responsive_control('image_width', [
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
                    'max' => 1000,
                ],
            ],
            'selectors' => [
                '{{WRAPPER}} .dnetor-horizontal-accordion-thumbnail img' => 'width: {{SIZE}}{{UNIT}};',
            ],
        ]);

        $this->end_controls_section();
    }

    protected function render()
    {
        $settings = $this->get_settings_for_display();
        $this->get_render_template('horizontal-accordion', $settings);
    }
}
