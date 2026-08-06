<?php

namespace Dnetor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Image_Size;
use Elementor\Group_Control_Typography;
use Elementor\Utils;

/**
 * DnetorImageComparison
 *
 * @package DEVNEX
 */
class ImageComparison extends DnetorWidgetBase
{
    function get_name()
    {
        return 'dnetor-image-comparison';
    }

    function get_title()
    {
        return esc_html__('Image Comparison', 'dnetor');
    }

    function get_icon()
    {
        return 'dnetor-badge eicon-image-before-after';
    }

    public function get_keywords()
    {
        return ['dnetor', 'image', 'comparison', 'image comparison'];
    }

    public function get_style_depends()
    {
        return ['twentytwenty'];
    }

    public function get_script_depends()
    {
        return ['jquery-event-move', 'twentytwenty', DEVNEX_PLUGIN_PREFIX . 'image-comparison'];
    }

    protected function register_controls()
    {
        $this->section_content();
        $this->section_content_style();
        $this->section_title_style();
        $this->section_handler_style();
    }

    private function section_content()
    {
        $this->start_controls_section(
            'section_content',
            [
                'label' => esc_html__('Content', 'dnetor'),
            ]
        );

        $this->add_control(
            'before_image',
            [
                'label'   => esc_html__('Before Image', 'dnetor'),
                'type'    => Controls_Manager::MEDIA,
                'default' => [
                    'url' => Utils::get_placeholder_image_src(),
                ],
            ]
        );

        $this->add_control(
            'after_image',
            [
                'label'   => esc_html__('After Image', 'dnetor'),
                'type'    => Controls_Manager::MEDIA,
                'default' => [
                    'url' => Utils::get_placeholder_image_src(),
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Image_Size::get_type(),
            [
                'name'      => 'thumbnail',
                'default'   => 'full',
                'separator' => 'none',
            ]
        );

        $this->add_control(
            'start_amount',
            [
                'label'   => esc_html__('Start Amount', 'dnetor'),
                'type'    => Controls_Manager::NUMBER,
                'min'     => 0,
                'max'     => 1,
                'step'    => 0.1,
                'default' => 0.5,
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'image_comparison_direction',
            [
                'label'   => esc_html__('Direction', 'dnetor'),
                'type'    => Controls_Manager::SELECT,
                'default' => 'horizontal',
                'options' => [
                    'horizontal' => esc_html__('Horizontal', 'dnetor'),
                    'vertical'   => esc_html__('Vertical', 'dnetor'),
                ],
            ]
        );

        $this->add_control(
            'image_comparison_handler_move',
            [
                'label'   => esc_html__('Action Move', 'dnetor'),
                'type'    => Controls_Manager::SELECT,
                'default' => 'handle',
                'options' => [
                    'hover'  => esc_html__('Hover', 'dnetor'),
                    'handle' => esc_html__('Handle Only', 'dnetor'),
                    'click'  => esc_html__('Click', 'dnetor'),
                ],
            ]
        );

        $this->add_control(
            'hover_effect',
            [
                'label'        => esc_html__('Hover Animation', 'dnetor'),
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => esc_html__('Show', 'dnetor'),
                'label_off'    => esc_html__('Hide', 'dnetor'),
                'return_value' => 'yes',
                'default'      => 'no',
            ]
        );

        $this->add_control(
            'before_title',
            [
                'label'       => esc_html__('Before Label', 'dnetor'),
                'type'        => Controls_Manager::TEXT,
                'placeholder' => esc_html__('Before', 'dnetor'),
                'condition'   => [
                    'hover_effect' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'after_title',
            [
                'label'       => esc_html__('After Label', 'dnetor'),
                'type'        => Controls_Manager::TEXT,
                'placeholder' => esc_html__('After', 'dnetor'),
                'condition'   => [
                    'hover_effect' => 'yes',
                ],
            ]
        );

        $this->end_controls_section();
    }

    private function section_content_style()
    {
        $this->start_controls_section(
            'section_content_style',
            [
                'label' => esc_html__('Content', 'dnetor'),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );
        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'     => 'content_border',
                'label'    => esc_html__('Border', 'dnetor'),
                'selector' => '{{WRAPPER}} .dnetor-image-comparison',
            ]
        );

        $this->add_responsive_control(
            'content_border_radius',
            [
                'label'     => esc_html__('Border Radius', 'dnetor'),
                'type'      => Controls_Manager::DIMENSIONS,
                'selectors' => [
                    '{{WRAPPER}} .dnetor-image-comparison' => 'border-radius: {{TOP}}px {{RIGHT}}px {{BOTTOM}}px {{LEFT}}px;',
                ],
                'separator' => 'after',
            ]
        );
        $this->add_control(
            'background_overlay_color',
            [
                'label'     => esc_html__('Overlay Background Color', 'dnetor'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .twentytwenty-overlay:hover' => 'background: {{VALUE}};',
                ],
            ]
        );
        $this->end_controls_section();
    }

    private function section_title_style()
    {

        $this->start_controls_section(
            'label_style_section',
            [
                'label'      => esc_html__('Label', 'dnetor'),
                'tab'        => Controls_Manager::TAB_STYLE,
                'conditions' => [
                    'relation' => 'or',
                    'terms'    => [
                        [
                            'name'     => 'after_title',
                            'operator' => '!=',
                            'value'    => ''
                        ],
                        [
                            'name'     => 'before_title',
                            'operator' => '!=',
                            'value'    => ''
                        ]
                    ]
                ]
            ]
        );

        $this->add_control(
            'title_color',
            [
                'label'      => esc_html__('Color', 'dnetor'),
                'type'       => Controls_Manager::COLOR,
                'selectors'  => [
                    '{{WRAPPER}} .twentytwenty-before-label::before' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .twentytwenty-after-label::before'  => 'color: {{VALUE}};',
                ],
                'separator'  => 'before',
                'conditions' => [
                    'relation' => 'and',
                    'terms'    => [
                        [
                            'name'     => 'after_title',
                            'operator' => '!=',
                            'value'    => ''
                        ],
                        [
                            'name'     => 'before_title',
                            'operator' => '!=',
                            'value'    => ''
                        ]
                    ]
                ]
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'       => 'title_typography',
                'label'      => esc_html__('Typography', 'dnetor'),
                'selector'   => '{{WRAPPER}} .twentytwenty-before-label::before,{{WRAPPER}} .twentytwenty-after-label::before',
                'separator'  => 'before',
                'conditions' => [
                    'relation' => 'and',
                    'terms'    => [
                        [
                            'name'     => 'after_title',
                            'operator' => '!=',
                            'value'    => ''
                        ],
                        [
                            'name'     => 'before_title',
                            'operator' => '!=',
                            'value'    => ''
                        ]
                    ]
                ]
            ]
        );

        $this->add_control(
            'title_gap',
            [
                'label'      => esc_html__('Spacing', 'dnetor'),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range'      => [
                    'px' => [
                        'min'  => 0,
                        'max'  => 1000,
                        'step' => 1,
                    ],
                ],
                'selectors'  => [
                    '{{WRAPPER}} .twentytwenty-horizontal .twentytwenty-before-label::before' => 'left: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .twentytwenty-horizontal .twentytwenty-after-label::before'  => 'right: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .twentytwenty-vertical .twentytwenty-before-label::before'   => 'top: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .twentytwenty-vertical .twentytwenty-after-label::before'    => 'bottom: {{SIZE}}{{UNIT}};',
                ],
                'conditions' => [
                    'relation' => 'or',
                    'terms'    => [
                        [
                            'name'     => 'after_title',
                            'operator' => '!=',
                            'value'    => ''
                        ],
                        [
                            'name'     => 'before_title',
                            'operator' => '!=',
                            'value'    => ''
                        ]
                    ]
                ]
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'       => 'title_border',
                'label'      => esc_html__('Border', 'dnetor'),
                'selector'   => '{{WRAPPER}} .twentytwenty-before-label::before,{{WRAPPER}} .twentytwenty-after-label::before',
                'conditions' => [
                    'relation' => 'and',
                    'terms'    => [
                        [
                            'name'     => 'after_title',
                            'operator' => '!=',
                            'value'    => ''
                        ],
                        [
                            'name'     => 'before_title',
                            'operator' => '!=',
                            'value'    => ''
                        ]
                    ]
                ]
            ]
        );

        $this->add_responsive_control(
            'title_border_radius',
            [
                'label'      => esc_html__('Border Radius', 'dnetor'),
                'type'       => Controls_Manager::DIMENSIONS,
                'selectors'  => [
                    '{{WRAPPER}} .twentytwenty-before-label::before' => 'border-radius: {{TOP}}px {{RIGHT}}px {{BOTTOM}}px {{LEFT}}px;',
                    '{{WRAPPER}} .twentytwenty-after-label::before'  => 'border-radius: {{TOP}}px {{RIGHT}}px {{BOTTOM}}px {{LEFT}}px;',
                ],
                'separator'  => 'after',
                'conditions' => [
                    'relation' => 'and',
                    'terms'    => [
                        [
                            'name'     => 'after_title',
                            'operator' => '!=',
                            'value'    => ''
                        ],
                        [
                            'name'     => 'before_title',
                            'operator' => '!=',
                            'value'    => ''
                        ]
                    ]
                ]
            ]
        );

        $this->add_group_control(
            Group_Control_Background::get_type(),
            [
                'name'       => 'title_background',
                'label'      => esc_html__('Background', 'dnetor'),
                'types'      => ['classic', 'gradient'],
                'selector'   => '{{WRAPPER}} .twentytwenty-before-label::before,{{WRAPPER}} .twentytwenty-after-label::before',
                'conditions' => [
                    'relation' => 'and',
                    'terms'    => [
                        [
                            'name'     => 'after_title',
                            'operator' => '!=',
                            'value'    => ''
                        ],
                        [
                            'name'     => 'before_title',
                            'operator' => '!=',
                            'value'    => ''
                        ]
                    ]
                ]
            ]
        );

        $this->add_responsive_control(
            'title_padding',
            [
                'label'      => esc_html__('Padding', 'dnetor'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors'  => [
                    '{{WRAPPER}} .twentytwenty-before-label::before' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    '{{WRAPPER}} .twentytwenty-after-label::before'  => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'conditions' => [
                    'relation' => 'and',
                    'terms'    => [
                        [
                            'name'     => 'after_title',
                            'operator' => '!=',
                            'value'    => ''
                        ],
                        [
                            'name'     => 'before_title',
                            'operator' => '!=',
                            'value'    => ''
                        ]
                    ]
                ]
            ]
        );

        $this->end_controls_section();
    }

    private function section_handler_style()
    {

        $this->start_controls_section(
            'handler_style_section',
            [
                'label' => esc_html__('Handler', 'dnetor'),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'separator_style',
            [
                'label' => esc_html__('Separator', 'dnetor'),
                'type'  => Controls_Manager::HEADING,
            ]
        );

        $this->add_control(
            'separator_color',
            [
                'label'     => esc_html__('Background Color', 'dnetor'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .twentytwenty-handle::before' => 'background: {{VALUE}};box-shadow:0 3px 0 {{VALUE}}, 0px 0px 12px rgb(51 51 51 / 50%);-webkit-box-shadow:0 3px 0 {{VALUE}}, 0px 0px 12px rgb(51 51 51 / 50%);',
                    '{{WRAPPER}} .twentytwenty-handle::after'  => 'background: {{VALUE}};box-shadow:0 3px 0 {{VALUE}}, 0px 0px 12px rgb(51 51 51 / 50%);-webkit-box-shadow:0 3px 0 {{VALUE}}, 0px 0px 12px rgb(51 51 51 / 50%);',
                ],
            ]
        );

        $this->add_control(
            'handler_style',
            [
                'label'     => esc_html__('Handle', 'dnetor'),
                'type'      => Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'handler_color',
            [
                'label'     => esc_html__('Color', 'dnetor'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .twentytwenty-handle .twentytwenty-left-arrow'  => 'border-right-color: {{VALUE}};',
                    '{{WRAPPER}} .twentytwenty-handle .twentytwenty-right-arrow' => 'border-left-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'handler_border_color',
            [
                'label'     => esc_html__('Border Color', 'dnetor'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .twentytwenty-handle' => 'border-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'handler_border_radius',
            [
                'label'     => esc_html__('Border Radius', 'dnetor'),
                'type'      => Controls_Manager::DIMENSIONS,
                'selectors' => [
                    '{{WRAPPER}} .twentytwenty-handle' => 'border-radius: {{TOP}}px {{RIGHT}}px {{BOTTOM}}px {{LEFT}}px;',
                ],
                'separator' => 'after',
            ]
        );

        $this->add_group_control(
            Group_Control_Background::get_type(),
            [
                'name'     => 'handler_background',
                'label'    => esc_html__('Background', 'dnetor'),
                'types'    => ['classic', 'gradient'],
                'selector' => '{{WRAPPER}} .twentytwenty-handle',
            ]
        );

        $this->end_controls_section();
    }

    protected function render()
    {
        $settings = $this->get_settings_for_display();
        $this->get_render_template('image-comparison', $settings);
    }

    protected function content_template()
    {
        $this->get_view_template('image-comparison');
    }
}
