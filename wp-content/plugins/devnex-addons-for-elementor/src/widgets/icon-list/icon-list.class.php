<?php

namespace Dnetor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Repeater;

/**
 * DnetorIconList
 *
 * @package DEVNEX
 */
class IconList extends DnetorWidgetBase
{
    function get_name()
    {
        return 'dnetor-icon-list';
    }

    function get_title()
    {
        return esc_html__('Icon List', 'dnetor');
    }

    function get_icon()
    {
        return 'dnetor-badge eicon-bullet-list';
    }

    public function get_keywords()
    {
        return ['dnetor', 'icon-list', 'list', 'icon'];
    }

    public function get_style_depends()
    {
        return [DEVNEX_PLUGIN_PREFIX . 'icon-list'];
    }

    protected function register_controls()
    {
        $this->section_content();
        $this->section_content_style();
        $this->section_icon_style();
        $this->section_text_style();
        $this->section_badge_style();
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
            'view',
            [
                'label' => esc_html__('Layout', 'dnetor'),
                'type' => Controls_Manager::CHOOSE,
                'default' => 'column',
                'options' => [
                    'column' => [
                        'title' => esc_html__('Column', 'dnetor'),
                        'icon' => 'eicon-editor-list-ul',
                    ],
                    'inline' => [
                        'title' => esc_html__('Inline', 'dnetor'),
                        'icon' => 'eicon-ellipsis-h',
                    ],
                ],
            ]
        );

        $repeater = new Repeater();

        $repeater->add_control(
            'title',
            [
                'label'       => esc_html__('Text', 'dnetor'),
                'type'        => Controls_Manager::TEXT,
                'label_block' => true,
                'placeholder' => esc_html__('List Item', 'dnetor'),
                'default'     => esc_html__('List Item', 'dnetor'),
                'dynamic'     => [
                    'active' => true,
                ],
            ]
        );


        $repeater->add_control(
            'link',
            [
                'label'       => esc_html__('Link', 'dnetor'),
                'type'        => Controls_Manager::URL,
                'dynamic'     => [
                    'active' => true,
                ],
                'label_block' => true,
                'placeholder' => esc_html__('https://your-link.com', 'dnetor'),
            ]
        );

        $repeater->add_control(
            'list_icon',
            [
                'label'            => esc_html__('Icon', 'dnetor'),
                'type'             => Controls_Manager::ICONS,
                'label_block'      => true,
                'default'          => [
                    'value'   => 'fas fa-check',
                    'library' => 'fa-solid',
                ],
                'fa4compatibility' => 'icon',
            ]
        );

        $repeater->add_control('enable_badge', [
            'label'     => esc_html__('Enable Badge', 'dnetor'),
            'type'      => Controls_Manager::SWITCHER,
            'label_on'  => esc_html__('Show', 'dnetor'),
            'label_off' => esc_html__('Hide', 'dnetor'),
            'default'   => '',
        ]);

        $repeater->add_control(
            'badge_text',
            [
                'label'       => esc_html__('Badge text', 'dnetor'),
                'type'        => Controls_Manager::TEXT,
                'condition' => [
                    'enable_badge' => 'yes',
                ],
            ]
        );

        $repeater->add_control(
            'badge_color',
            [
                'label'     => esc_html__('Text Color', 'dnetor'),
                'type'      => Controls_Manager::COLOR,
                'default'   => '',
                'selectors' => [
                    '{{WRAPPER}} {{CURRENT_ITEM}} .dnetor-icon-list-badge' => 'color: {{VALUE}};',
                ],
                'condition' => [
                    'enable_badge' => 'yes',
                ],
            ]
        );

        $repeater->add_control(
            'badge_background_color',
            [
                'label'     => esc_html__('Background Color', 'dnetor'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} {{CURRENT_ITEM}} .dnetor-icon-list-badge' => 'background-color: {{VALUE}};',
                ],
                'condition' => [
                    'enable_badge' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'list_item',
            [
                'label'   => esc_html__('Items', 'dnetor'),
                'type'    => Controls_Manager::REPEATER,
                'fields' => $repeater->get_controls(),
                'default' => [
                    [
                        'title' => esc_html__('List Item #1', 'dnetor'),
                        'list_icon' => [
                            'value'   => 'fas fa-check',
                            'library' => 'fa-solid',
                        ],
                    ],
                    [
                        'title' => esc_html__('List Item #2', 'dnetor'),
                        'list_icon' => [
                            'value'   => 'fas fa-check',
                            'library' => 'fa-solid',
                        ],
                    ],
                    [
                        'title' => esc_html__('List Item #3', 'dnetor'),
                        'list_icon' => [
                            'value'   => 'fas fa-check',
                            'library' => 'fa-solid',
                        ],
                    ],
                ],
                'title_field' => '{{{ title }}}',
            ]
        );

        $this->end_controls_section();
    }

    private function section_content_style()
    {

        $this->start_controls_section(
            'section_style',
            [
                'label' => esc_html__('List', 'dnetor'),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'alignment',
            [
                'label'        => esc_html__('Alignment', 'dnetor'),
                'type'         => Controls_Manager::CHOOSE,
                'options'      => dnetor_get_text_align(),
                'selectors_dictionary' => [
                    'left' => 'flex-start',
                    'center' => 'center',
                    'right' => 'end',
                ],
                'selectors' => [
                    '{{WRAPPER}} .dnetor-icon-list-item' => 'justify-content: {{VALUE}}',
                ],
                'prefix_class' => 'elementor%s-align-',
            ]
        );

        $this->add_responsive_control(
            'space_between',
            [
                'label'      => esc_html__('Space Between', 'dnetor'),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['px', 'em'],
                'range'      => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                    'em'  => [
                        'min' => 1,
                        'step' => 0.1,
                        'max' => 10,
                    ],
                ],
                'selectors'  => [
                    '{{WRAPPER}} .dnetor-icon-list' => '--dnetor-icon-list-spacing: {{SIZE}}{{UNIT}}',
                    '{{WRAPPER}} .inline .dnetor-icon-list-item:after' => 'left: calc({{SIZE}}{{UNIT}}/2);',
                ],
            ]
        );

        $this->end_controls_section();
    }

    private function section_icon_style()
    {

        $this->start_controls_section(
            'section_icon_style',
            [
                'label' => esc_html__('Icon', 'dnetor'),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'icon_color',
            [
                'label'     => esc_html__('Color', 'dnetor'),
                'type'      => Controls_Manager::COLOR,
                'default'   => '',
                'selectors' => [
                    '{{WRAPPER}} i' => 'color: {{VALUE}};',
                    '{{WRAPPER}} svg' => 'color: {{VALUE}};',
                    '{{WRAPPER}} li:before' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'icon_color_hover',
            [
                'label'     => esc_html__('Hover Color', 'dnetor'),
                'type'      => Controls_Manager::COLOR,
                'default'   => '',
                'selectors' => [
                    '{{WRAPPER}} li:hover i' => 'color: {{VALUE}};',
                    '{{WRAPPER}} li:hover svg' => 'color: {{VALUE}};',
                    '{{WRAPPER}} li:hover:before' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'icon_size',
            [
                'label'     => esc_html__('Size', 'dnetor'),
                'type'      => Controls_Manager::SLIDER,
                'default'   => [
                    'size' => '',
                ],
                'range'     => [
                    'px' => [
                        'min' => 6,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} i'      => 'font-size: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} svg'    => 'width: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} li:before'   => 'font-size: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'icon_margin',
            [
                'label'      => esc_html__('Margin', 'dnetor'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors'  => [
                    '{{WRAPPER}} i' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    '{{WRAPPER}} li:before' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    '{{WRAPPER}} svg' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    '{{WRAPPER}} svg:before' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'icon_divider',
            [
                'label'     => esc_html__('Divider', 'dnetor'),
                'type'      => Controls_Manager::SWITCHER,
                'label_off' => esc_html__('Off', 'dnetor'),
                'label_on'  => esc_html__('On', 'dnetor'),
                'selectors' => [
                    '{{WRAPPER}} .dnetor-list-icon li:after' => 'content: "";',
                ],
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'icon_divider_style',
            [
                'label'     => esc_html__('Style', 'dnetor'),
                'type'      => Controls_Manager::SELECT,
                'options'   => [
                    'solid'  => esc_html__('Solid', 'dnetor'),
                    'double' => esc_html__('Double', 'dnetor'),
                    'dotted' => esc_html__('Dotted', 'dnetor'),
                    'dashed' => esc_html__('Dashed', 'dnetor'),
                ],
                'default'   => 'solid',
                'condition' => [
                    'icon_divider' => 'yes',
                ],
                'selectors' => [
                    '{{WRAPPER}} .list-inline .list-inline-item:not(:last-child):after' => 'border-left-style: {{VALUE}};',
                    '{{WRAPPER}} .list-unstyled .dnetor-icon-list-item:not(:last-child):after' => 'border-bottom-style: {{VALUE}};display: block;',
                ],
            ]
        );


        $this->add_responsive_control(
            'icon_divider_weight',
            [
                'label'     => esc_html__('Weight', 'dnetor'),
                'type'      => Controls_Manager::SLIDER,
                'default'   => [
                    'size' => 1,
                ],
                'range'     => [
                    'px' => [
                        'min' => 1,
                        'max' => 20,
                    ],
                ],
                'condition' => [
                    'icon_divider' => 'yes',
                ],
                'selectors' => [
                    '{{WRAPPER}} li:after' => 'border-width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );


        $this->add_responsive_control(
            'icon_divider_width',
            [
                'label'     => esc_html__('Width', 'dnetor'),
                'type'      => Controls_Manager::SLIDER,
                'default'   => [
                    'unit' => '%',
                ],
                'condition' => [
                    'icon_divider' => 'yes',
                    'view!' => 'inline',
                ],
                'selectors' => [
                    '{{WRAPPER}} li:after' => 'width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'icon_divider_height',
            [
                'label'      => esc_html__('Height', 'dnetor'),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['%', 'px'],
                'default'    => [
                    'unit' => '%',
                ],
                'range'      => [
                    'px' => [
                        'min' => 1,
                        'max' => 100,
                    ],
                    '%'  => [
                        'min' => 1,
                        'max' => 100,
                    ],
                ],
                'condition'  => [
                    'icon_divider' => 'yes',
                    'view'  => 'inline',
                ],
                'selectors'  => [
                    '{{WRAPPER}} li:after' => 'height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'icon_divider_color',
            [
                'label'     => esc_html__('Color', 'dnetor'),
                'type'      => Controls_Manager::COLOR,
                'default'   => '',
                'selectors' => [
                    '{{WRAPPER}} li:after' => 'border-color: {{VALUE}};',
                ],
                'condition' => [
                    'icon_divider' => 'yes',
                ],
            ]
        );

        $this->end_controls_section();
    }

    private function section_text_style()
    {

        $this->start_controls_section(
            'section_text_style',
            [
                'label' => esc_html__('Text', 'dnetor'),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->start_controls_tabs('tab_text');

        $this->start_controls_tab(
            'tab_text_normal',
            [
                'label' => esc_html__('Normal', 'dnetor'),
            ]
        );

        $this->add_control(
            'text_color',
            [
                'label'     => esc_html__('Text Color', 'dnetor'),
                'type'      => Controls_Manager::COLOR,
                'default'   => '',
                'selectors' => [
                    '{{WRAPPER}} .dnetor-title' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'list_icon_title_typography',
                'selector' => '{{WRAPPER}} .dnetor-title',
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab(
            'tabs_text_hover',
            [
                'label' => esc_html__('Hover', 'dnetor'),
            ]
        );

        $this->add_control(
            'text_color_hover',
            [
                'label'     => esc_html__('Text Color', 'dnetor'),
                'type'      => Controls_Manager::COLOR,
                'default'   => '',
                'selectors' => [
                    '{{WRAPPER}} .dnetor-icon-list-item:hover .dnetor-title' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'list_icon_title_typography_hover',
                'selector' => '{{WRAPPER}} .dnetor-icon-list-item:hover .dnetor-title',
            ]
        );

        $this->end_controls_tab();
        $this->end_controls_tabs();

        $this->end_controls_section();
    }


    private function section_badge_style()
    {

        $this->start_controls_section(
            'section_badge_style',
            [
                'label' => esc_html__('Badge', 'dnetor'),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'badge_typography',
                'selector' => '{{WRAPPER}} .dnetor-icon-list-badge',
            ]
        );

        $this->add_responsive_control(
            'badge_spacing',
            [
                'label'      => esc_html__('Spacing', 'dnetor'),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['px', 'em'],
                'range'      => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                    'em'  => [
                        'min' => 1,
                        'step' => 0.1,
                        'max' => 10,
                    ],
                ],
                'selectors'  => [
                    '{{WRAPPER}} .dnetor-icon-list-badge'  => 'margin-left: {{SIZE}}{{UNIT}}',
                ],
            ]
        );

        $this->add_control(
            'badge_border_radius',
            [
                'label' => esc_html__('Border Radius', 'dnetor'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors' => [
                    '{{WRAPPER}} .dnetor-icon-list-badge' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'badge_padding',
            [
                'label'      => esc_html__('Padding', 'dnetor'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .dnetor-icon-list-badge' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();
    }

    protected function render()
    {
        $settings = $this->get_settings_for_display();
        $this->get_render_template('icon-list', $settings);
    }
}
