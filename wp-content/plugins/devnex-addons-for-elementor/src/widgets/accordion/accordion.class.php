<?php

namespace Dnetor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Background;
use Elementor\Icons_Manager;
use Elementor\Repeater;

/**
 * DnetorImageBox
 *
 * @package DEVNEX
 */
class Accordion extends DnetorWidgetBase
{
    function get_name()
    {
        return 'dnetor-accordion';
    }

    function get_title()
    {
        return esc_html__('Accordion', 'dnetor');
    }

    function get_icon()
    {
        return 'dnetor-badge eicon-accordion';
    }

    public function get_keywords()
    {
        return ['dnetor', 'accordion', 'toggle', 'faq', 'faq schema', 'collapsible'];
    }

    public function get_style_depends()
    {
        return [DEVNEX_PLUGIN_PREFIX . 'accordion'];
    }

    public function get_script_depends()
    {
        return [DEVNEX_PLUGIN_PREFIX . 'accordion'];
    }

    protected function register_controls()
    {
        $this->section_content();
        $this->section_items();

        $this->section_item_style();
        $this->section_content_style();
        $this->section_tabs_style();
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
            'type',
            [
                'label'       => esc_html__('Accordion Type', 'dnetor'),
                'type'        => Controls_Manager::SELECT,
                'default'     => 'accordion',
                'label_block' => false,
                'options'     => [
                    'accordion' => esc_html__('Accordion', 'dnetor'),
                    'toggle'    => esc_html__('Toggle', 'dnetor'),
                ],
            ]
        );

        $this->add_control(
            'toggle_speed',
            [
                'label'       => esc_html__('Speed (ms)', 'dnetor'),
                'type'        => Controls_Manager::NUMBER,
                'label_block' => false,
                'default'     => 300,
            ]
        );

        $this->end_controls_section();
    }

    private function section_items()
    {
        $this->start_controls_section(
            'section_items',
            [
                'label' => esc_html__('Items', 'dnetor'),
            ]
        );

        $this->add_control(
            'item_icon_show',
            [
                'label' => esc_html__('Enable Tab Icon', 'dnetor'),
                'type' => Controls_Manager::SWITCHER,
                'default' => 'yes',
                'return_value' => 'yes',
            ]
        );

        $this->start_controls_tabs('tab_icons_repeater');

        $this->start_controls_tab(
            'opened_tab',
            [
                'label' => esc_html__('Opened Tab', 'dnetor'),
                'condition' => [
                    'item_icon_show' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'title_icon_opened',
            [
                'label' => esc_html__('Icon', 'dnetor'),
                'type' => Controls_Manager::ICONS,
                'default' => [
                    'value' => 'fas fa-minus',
                    'library' => 'fa-solid',
                ],
                'condition' => [
                    'item_icon_show' => 'yes',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab(
            'closed_tab',
            [
                'label' => esc_html__('Closed Tab', 'dnetor'),
                'condition' => [
                    'item_icon_show' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'title_icon_closed',
            [
                'label' => esc_html__('Icon', 'dnetor'),
                'type' => Controls_Manager::ICONS,
                'default' => [
                    'value' => 'fas fa-plus',
                    'library' => 'fa-solid',
                ],
                'condition' => [
                    'item_icon_show' => 'yes',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $repeater = new Repeater();

        $repeater->add_control(
            'default_active',
            [
                'label' => esc_html__('Active as Default', 'dnetor'),
                'type' => Controls_Manager::SWITCHER,
                'default' => 'no',
                'return_value' => 'yes',
            ]
        );

        $repeater->add_control(
            'tab_title',
            [
                'label' => esc_html__('Tab Title', 'dnetor'),
                'label_block' => true,
                'type' => Controls_Manager::TEXT,
                'default' => esc_html__('Tab Title', 'dnetor'),
                'dynamic' => ['active' => true],
                'separator' => 'before',
                'ai' => [
                    'active' => false,
                ],
            ]
        );


        $repeater->add_control(
            'content_type',
            [
                'label' => esc_html__('Content Type', 'dnetor'),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    'content' => esc_html__('Content', 'dnetor'),
                    'template' => esc_html__('Saved Templates', 'dnetor'),
                ],
                'default' => 'content',
            ]
        );

        $repeater->add_control(
            'templates',
            [
                'label'   => esc_html__('Choose Template', 'dnetor'),
                'type'    => Controls_Manager::SELECT,
                'options' => dnetor_get_page_templates(),
                'condition' => [
                    'content_type' => 'template',
                ],
            ]
        );

        $repeater->add_control(
            'content',
            [
                'name' => 'tab_content',
                'label' => esc_html__('Tab Content', 'dnetor'),
                'type' => Controls_Manager::WYSIWYG,
                'default' => esc_html__('Lorem ipsum dolor sit amet, consectetur adipisicing elit. Optio, neque qui velit', 'dnetor'),
                'dynamic' => ['active' => true],
                'condition' => [
                    'content_type' => 'content',
                ],
            ]
        );

        $this->add_control(
            'tabs',
            [
                'type'        => Controls_Manager::REPEATER,
                'seperator'   => 'before',
                'default'     => [
                    ['tab_title' => esc_html__('Accordion Tab Title 1', 'dnetor')],
                    ['tab_title' => esc_html__('Accordion Tab Title 2', 'dnetor')],
                    ['tab_title' => esc_html__('Accordion Tab Title 3', 'dnetor')],
                ],
                'fields' => $repeater->get_controls(),
                'title_field' => '{{tab_title}}',
            ]
        );

        $this->add_control(
            'title_tag',
            [
                'label'   => esc_html__('Title Tag', 'dnetor'),
                'type'    => Controls_Manager::SELECT,
                'default' => 'span',
                'options' => dnetor_get_heading_tags(),
            ]
        );

        $this->end_controls_section();
    }

    private function section_item_style()
    {
        $this->start_controls_section(
            'section_style_item',
            [
                'label' => esc_html__('Item', 'dnetor'),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'item_spacing',
            [
                'label'      => esc_html__('Spacing', 'dnetor'),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range'      => [
                    'px' => [
                        'min'  => 0,
                        'max'  => 100,
                        'step' => 1,
                    ],
                ],
                'selectors'  => [
                    '{{WRAPPER}} .dnetor-accordion-item + .dnetor-accordion-item'   => 'margin-top: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'item_border_radius',
            [
                'label'      => esc_html__('Border Radius', 'dnetor'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .dnetor-accordion-item' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                    '{{WRAPPER}} .dnetor-accordion-header' => 'border-top-left-radius:  {{TOP}}{{UNIT}} !important; border-top-right-radius: {{RIGHT}}{{UNIT}} !important;',
                    '{{WRAPPER}} .dnetor-accordion-content' => 'border-bottom-right-radius:  {{BOTTOM}}{{UNIT}} !important; border-bottom-left-radius: {{LEFT}}{{UNIT}} !important;',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Box_Shadow::get_type(),
            [
                'name'     => 'item_box_shadow',
                'label'    => esc_html__('Box Shadow', 'dnetor'),
                'selector' => '{{WRAPPER}} .dnetor-accordion-item',
            ]
        );

        $this->end_controls_section();
    }

    private function section_content_style()
    {
        $this->start_controls_section(
            'section_style_content',
            [
                'label' => esc_html__('Content', 'dnetor'),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_group_control(
            Group_Control_Background::get_type(),
            [
                'name'     => 'accordion_content_bg',
                'types'    => ['classic', 'gradient'],
                'selector' => '{{WRAPPER}} .dnetor-accordion-content',
            ]
        );

        $this->add_control(
            'accordion_content_text_color',
            [
                'label'     => esc_html__('Text Color', 'dnetor'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .dnetor-accordion-content' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'content_typography',
                'selector' => '{{WRAPPER}} .dnetor-accordion-content',
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'     => 'content_border',
                'label'    => esc_html__('Border', 'dnetor'),
                'selector' => '{{WRAPPER}} .dnetor-accordion-content',
            ]
        );

        $this->add_responsive_control(
            'content_padding',
            [
                'label'      => esc_html__('Padding', 'dnetor'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .dnetor-accordion-content' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'separator'   => 'before',
            ]
        );

        $this->add_responsive_control(
            'content_margin',
            [
                'label'      => esc_html__('Margin', 'dnetor'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .dnetor-accordion-content' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();
    }

    private function section_tabs_style()
    {
        $this->start_controls_section(
            'section_style_tabs',
            [
                'label' => esc_html__('Tabs', 'dnetor'),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'tab_title_typography',
                'selector' => '{{WRAPPER}} .dnetor-accordion-title',
            ]
        );
        $this->add_responsive_control(
            'tab_icon_size',
            [
                'label'      => esc_html__('Icon Size', 'dnetor'),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range'      => [
                    'px' => [
                        'min'  => 0,
                        'max'  => 100,
                        'step' => 1,
                    ],
                ],
                'selectors'  => [
                    '{{WRAPPER}} .dnetor-accordion-header .accordion-icon'   => 'font-size: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .dnetor-accordion-header .accordion-icon svg'   => 'width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );
        $this->add_responsive_control(
            'tab_icon_gap',
            [
                'label'      => esc_html__('Icon Gap', 'dnetor'),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range'      => [
                    'px' => [
                        'min'  => 0,
                        'max'  => 100,
                        'step' => 1,
                    ],
                ],
                'selectors'  => [
                    '{{WRAPPER}} .dnetor-accordion-header .accordion-icon'   => 'margin-left: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'tab_distance',
            [
                'label'      => esc_html__('Distance', 'dnetor'),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['px', 'em', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .dnetor-accordion-item + .dnetor-accordion-item' => 'margin-top: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'tab_padding',
            [
                'label'      => esc_html__('Padding', 'dnetor'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .dnetor-accordion-header' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->add_responsive_control(
            'tab_margin',
            [
                'label'      => esc_html__('Margin', 'dnetor'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .dnetor-accordion-header' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->start_controls_tabs('header_tabs');
        $this->start_controls_tab('header_normal', ['label' => esc_html__('Normal', 'dnetor')]);

        $this->add_group_control(
            Group_Control_Background::get_type(),
            [
                'name'     => 'tab_bgtype',
                'types'    => ['classic', 'gradient'],
                'selector' => '{{WRAPPER}} .dnetor-accordion-header',
            ]
        );

        $this->add_control(
            'tab_text_color',
            [
                'label'     => esc_html__('Text Color', 'dnetor'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .dnetor-accordion-title' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'tab_icon_color',
            [
                'label'     => esc_html__('Icon Color', 'dnetor'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .dnetor-accordion-header .accordion-icon' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .dnetor-accordion-header .accordion-icon-svg svg' => 'color: {{VALUE}}; fill: {{VALUE}};',
                    '{{WRAPPER}} .dnetor-accordion-header svg' => 'fill: {{VALUE}};',
                ]
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'     => 'tab_border',
                'label'    => esc_html__('Border', 'dnetor'),
                'selector' => '{{WRAPPER}} .dnetor-accordion-header',
            ]
        );

        $this->add_group_control(
            Group_Control_Box_Shadow::get_type(),
            [
                'name'     => 'tab_box_shadow',
                'label'    => esc_html__('Box Shadow', 'dnetor'),
                'selector' => '{{WRAPPER}} .dnetor-accordion-header',
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab(
            'header_hover',
            [
                'label' => esc_html__('Hover', 'dnetor'),
            ]
        );

        $this->add_group_control(
            Group_Control_Background::get_type(),
            [
                'name'     => 'tab_bgtype_hover',
                'types'    => ['classic', 'gradient'],
                'selector' => '{{WRAPPER}} .dnetor-accordion-header:hover',
            ]
        );

        $this->add_control(
            'tab_text_color_hover',
            [
                'label'     => esc_html__('Text Color', 'dnetor'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .dnetor-accordion-header:hover .dnetor-accordion-title' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'tab_icon_color_hover',
            [
                'label'     => esc_html__('Icon Color', 'dnetor'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .dnetor-accordion-header:hover .accordion-icon' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .dnetor-accordion-header:hover .accordion-icon svg' => 'color: {{VALUE}}; fill: {{VALUE}}',
                    '{{WRAPPER}} .dnetor-accordion-header:hover svg.accordion-icon' => 'fill: {{VALUE}}',
                ]
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'     => 'tab_border_hover',
                'label'    => esc_html__('Border', 'dnetor'),
                'selector' => '{{WRAPPER}} .dnetor-accordion-header:hover',
            ]
        );

        $this->add_group_control(
            Group_Control_Box_Shadow::get_type(),
            [
                'name'     => 'tab_box_shadow_hover',
                'label'    => esc_html__('Box Shadow', 'dnetor'),
                'selector' => '{{WRAPPER}} .dnetor-accordion-header:hover',
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab(
            'header_active',
            [
                'label' => esc_html__('Active', 'dnetor'),
            ]
        );

        $this->add_group_control(
            Group_Control_Background::get_type(),
            [
                'name'     => 'tab_bgtype_active',
                'types'    => ['classic', 'gradient'],
                'selector' => '{{WRAPPER}} .dnetor-accordion-header.item-active',
            ]
        );

        $this->add_control(
            'tab_text_color_active',
            [
                'label'     => esc_html__('Text Color', 'dnetor'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .dnetor-accordion-header.item-active'                           => 'color: {{VALUE}};',
                    '{{WRAPPER}} .dnetor-accordion-header.item-active .dnetor-accordion-title' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'tab_icon_color_active',
            [
                'label'     => esc_html__('Icon Color', 'dnetor'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .dnetor-accordion-header.item-active .accordion-icon' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .dnetor-accordion-header.item-active .accordion-icon svg' => 'color: {{VALUE}};fill: {{VALUE}}',
                    '{{WRAPPER}} .dnetor-accordion-header.item-active svg.accordion-icon' => 'fill: {{VALUE}}',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'     => 'tab_border_active',
                'label'    => esc_html__('Border', 'dnetor'),
                'selector' => '{{WRAPPER}} .dnetor-accordion-header.item-active',
            ]
        );

        $this->add_group_control(
            Group_Control_Box_Shadow::get_type(),
            [
                'name'     => 'tab_box_shadow_active',
                'label'    => esc_html__('Box Shadow', 'dnetor'),
                'selector' => '{{WRAPPER}} .dnetor-accordion-header.item-active',
            ]
        );

        $this->end_controls_tab();
        $this->end_controls_tabs();
        $this->end_controls_section();
    }

    protected function print_toggle_icon()
    {
        $settings = $this->get_settings_for_display();
        $accordion_icon_migrated = isset($settings['__fa4_migrated']['icon_new']);
        $accordion_icon_is_new = empty($settings['dnetor_accordion_icon']);
        if ($accordion_icon_is_new || $accordion_icon_migrated) {
            if ('svg' === $settings['icon_new']['library']) {
                echo '<span class="fa-toggle fa-toggle-svg dnetor-svg">';
                Icons_Manager::render_icon($settings['icon_new']);
                echo '</span>';
            } else {
                Icons_Manager::render_icon($settings['icon_new'], ['aria-hidden' => 'true', 'class' => "fa-toggle"]);
            }
        } else {
            echo '<i class="' . esc_attr($settings['dnetor_accordion_icon']) . ' fa-toggle"></i>';
        }
    }

    protected function render()
    {
        $settings = $this->get_settings_for_display();
        $this->get_render_template('accordion', $settings);
    }
}
