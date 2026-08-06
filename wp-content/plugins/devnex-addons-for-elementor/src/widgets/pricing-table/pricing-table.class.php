<?php

namespace Dnetor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Image_Size;
use Elementor\Icons_Manager;
use Elementor\Repeater;
use Elementor\Utils;

/**
 * DnetorPricingTable
 *
 * @package DEVNEX
 */
class PricingTable extends DnetorWidgetBase
{
    function get_name()
    {
        return 'dnetor-pricing-table';
    }

    function get_title()
    {
        return esc_html__('Pricing Table', 'dnetor');
    }

    function get_icon()
    {
        return 'dnetor-badge eicon-price-table';
    }

    public function get_keywords()
    {
        return ['dnetor', 'pricing', 'table', 'pricing table'];
    }

    public function get_style_depends()
    {
        return [DEVNEX_PLUGIN_PREFIX . 'pricing-table'];
    }

    protected function register_controls()
    {
        $this->section_content();
        $this->section_price();
        $this->section_items();
        $this->section_button();
        $this->section_featured();

        $this->section_content_style();
        $this->section_title_style();
        $this->section_price_style();
        $this->section_items_style();
        $this->section_featured_style();
        $this->section_icon_style();
        $this->section_image_style();
        $this->button_section_style();
    }

    private function section_content()
    {
        $this->start_controls_section(
            'section_content',
            [
                'label' => esc_html__('Content', 'dnetor'),
            ]
        );

        $this->add_responsive_control(
            'content_align',
            [
                'label' => esc_html__('Alignment', 'dnetor'),
                'type' => Controls_Manager::CHOOSE,
                'options' => dnetor_get_text_align(),
                'prefix_class' => 'elementor%s-align-',
                'default' => 'left',
            ]
        );

        $this->add_control(
            "layout",
            [
                'label' => esc_html__('Layout', 'dnetor'),
                'type' => Controls_Manager::SELECT,
                'default' => '01',
                'options' => [
                    '01' => esc_html__('Layout 01', 'dnetor'),
                    '02' => esc_html__('Layout 02', 'dnetor'),
                    '03' => esc_html__('Layout 03', 'dnetor'),
                ],
            ]
        );

        $this->add_control(
            'type',
            [
                'label' => esc_html__('Type', 'dnetor'),
                'type' => Controls_Manager::SELECT,
                'default' => 'default',
                'label_block' => false,
                'options' => [
                    'default' => esc_html__('Default', 'dnetor'),
                    'icon' => esc_html__('Icon', 'dnetor'),
                    'image' => esc_html__('Image', 'dnetor'),
                ],
            ]
        );

        $this->add_control(
            'pricing_icon',
            [
                'label' => esc_html__('Icon', 'dnetor'),
                'type' => Controls_Manager::ICONS,
                'default' => [
                    'value' => 'fas fa-snowflake',
                    'library' => 'fa-solid',
                ],
                'condition' => [
                    'type' => 'icon',
                ],
            ]
        );

        $this->add_control(
            'image',
            [
                'label' => esc_html__('Choose Image', 'dnetor'),
                'type' => Controls_Manager::MEDIA,
                'default' => [
                    'url' => Utils::get_placeholder_image_src(),
                ],
                'condition' => [
                    'type' => 'image',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Image_Size::get_type(),
            [
                'name' => 'thumbnail',
                'default' => 'full',
                'condition' => [
                    'type' => 'image',
                ],
            ]
        );

        $this->add_control(
            'title',
            [
                'label' => esc_html__('Title', 'dnetor'),
                'type' => Controls_Manager::TEXT,
                'default' => esc_html__('Enter the title', 'dnetor'),
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'sub_title',
            [
                'label' => esc_html__('Sub Title', 'dnetor'),
                'type' => Controls_Manager::TEXT,
                'default' => esc_html__('The sub title', 'dnetor'),
            ]
        );

        $this->add_control(
            'checkout_description',
            [
                'label' => esc_html__('Description', 'dnetor'),
                'type' => Controls_Manager::TEXT,
                'default' => esc_html__('No credit card required', 'dnetor'),
            ]
        );

        $this->end_controls_section();
    }

    private function section_price()
    {

        $this->start_controls_section(
            'section_price',
            [
                'label' => esc_html__('Price', 'dnetor'),
            ]
        );

        $this->add_control(
            'price',
            [
                'label' => esc_html__('Price', 'dnetor'),
                'type' => Controls_Manager::TEXT,
                'default' => esc_html__('99', 'dnetor'),
            ]
        );

        $this->add_control(
            'currency',
            [
                'label' => esc_html__('Price Currency', 'dnetor'),
                'type' => Controls_Manager::TEXT,
                'default' => esc_html__('$', 'dnetor'),
            ]
        );

        $this->add_control(
            'price_period',
            [
                'label' => esc_html__('Price Period', 'dnetor'),
                'type' => Controls_Manager::TEXT,
                'default' => esc_html__('month', 'dnetor'),
            ]
        );

        $this->add_control(
            'position',
            [
                'label' => esc_html__('Postion Currency', 'dnetor'),
                'type' => Controls_Manager::SELECT,
                'default' => 'left',
                'label_block' => false,
                'options' => [
                    'left' => esc_html__('Left', 'dnetor'),
                    'right' => esc_html__('Right', 'dnetor'),
                ],
            ]
        );

        $this->add_control(
            'price_description',
            [
                'label' => esc_html__('Price Description', 'dnetor'),
                'type' => Controls_Manager::TEXT,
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

        $repeater = new Repeater();

        $repeater->add_control(
            'item_icon',
            [
                'label' => esc_html__('Icon', 'dnetor'),
                'type' => Controls_Manager::ICONS,
                'default' => [
                    'value' => 'fas fa-check',
                    'library' => 'fa-solid',
                ],
            ]
        );

        $repeater->add_control(
            'item_text',
            [
                'label' => esc_html__('Text', 'dnetor'),
                'type' => Controls_Manager::TEXT,
            ]
        );

        $repeater->add_control(
            'item_icon_color',
            [
                'label' => esc_html__('Icon Color', 'dnetor'),
                'type' => Controls_Manager::COLOR,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} {{CURRENT_ITEM}} .dnetor-icon' => 'color: {{VALUE}} !important; fill: {{VALUE}} !important;',
                ],
            ]
        );

        $repeater->add_control(
            'item_text_color',
            [
                'label' => esc_html__('Text Color', 'dnetor'),
                'type' => Controls_Manager::COLOR,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} {{CURRENT_ITEM}} .dnetor-text' => 'color: {{VALUE}} !important;',
                ],
            ]
        );

        $this->add_control(
            'items',
            [
                'type' => Controls_Manager::REPEATER,
                'default' => [
                    ['item_text' => esc_html__('Feature Item #1', 'dnetor')],
                    ['item_text' => esc_html__('Feature Item #2', 'dnetor')],
                    ['item_text' => esc_html__('Feature Item #3', 'dnetor')],
                ],
                'fields' => $repeater->get_controls(),
                'title_field' => '{{item_text}}',
            ]
        );

        $this->end_controls_section();
    }

    private function section_button()
    {
        register_button_content($this);
    }

    private function section_featured()
    {

        $this->start_controls_section(
            'section_featured',
            [
                'label' => esc_html__('Featured', 'dnetor'),
            ]
        );

        $this->add_control(
            'enable_featured',
            [
                'label' => esc_html__('Enable Featured', 'dnetor'),
                'type' => Controls_Manager::SWITCHER,
                'return_value' => 'yes',
                'default' => 'no',
            ]
        );

        $this->add_control(
            'featured_layout',
            [
                'label' => esc_html__('Layout', 'dnetor'),
                'type' => Controls_Manager::SELECT,
                'default' => '01',
                'options' => [
                    '01' => esc_html__('Layout 01', 'dnetor'),
                    '02' => esc_html__('Layout 02', 'dnetor'),
                ],
                'condition' => [
                    'enable_featured' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'featured_text',
            [
                'label' => esc_html__('Text', 'dnetor'),
                'type' => Controls_Manager::TEXT,
                'default' => esc_html__('Featured', 'dnetor'),
                'selectors' => [
                    '{{WRAPPER}} .dnetor-pricing-featured:before' => 'content: "{{VALUE}}";',
                ],
                'condition' => [
                    'enable_featured' => 'yes',
                ],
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

        $this->add_responsive_control('content_alignment', [
            'label' => esc_html__('Alignment', 'dnetor'),
            'type' => Controls_Manager::CHOOSE,
            'options' => dnetor_get_text_align(),
            'selectors' => [
                '{{WRAPPER}} .dnetor-pricing-table' => 'text-align: {{VALUE}};',
            ],
        ]);

        $this->add_group_control(
            Group_Control_Background::get_type(),
            [
                'name'     => 'content_box_background',
                'types'    => ['classic', 'gradient'],
                'selector' => '{{WRAPPER}} .dnetor-pricing-table',
            ]
        );

        $this->add_group_control(
            Group_Control_Box_Shadow::get_type(),
            [
                'name' => 'content_box_shadow',
                'selector' => '{{WRAPPER}} .dnetor-pricing-table',
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name' => 'content_border',
                'label' => esc_html__('Border Type', 'dnetor'),
                'selector' => '{{WRAPPER}} .dnetor-pricing-table',
            ]
        );

        $this->add_responsive_control(
            'content_border_radius',
            [
                'label' => esc_html__('Border Radius', 'dnetor'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors' => [
                    '{{WRAPPER}} .dnetor-pricing-table' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'content_padding',
            [
                'label' => esc_html__('Padding', 'dnetor'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors' => [
                    '{{WRAPPER}} .dnetor-pricing-table' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'content_margin',
            [
                'label' => esc_html__('Margin', 'dnetor'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors' => [
                    '{{WRAPPER}} .dnetor-pricing-table' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();
    }

    private function section_title_style()
    {
        $this->start_controls_section(
            'section_title_style',
            [
                'label' => esc_html__('Title', 'dnetor'),
                'tab' => Controls_Manager::TAB_STYLE,
                'condition' => [
                    'title!' => '',
                ],
            ]
        );

        $this->add_control(
            'title_heading',
            [
                'label' => esc_html__('Title', 'dnetor'),
                'type' => Controls_Manager::HEADING,
                'condition' => [
                    'title!' => '',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'title_typography',
                'selector' => '{{WRAPPER}} .dnetor-pricing-table-title',
                'condition' => [
                    'title!' => '',
                ],
            ]
        );

        $this->add_control(
            'title_color',
            [
                'label' => esc_html__('Color', 'dnetor'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .dnetor-pricing-table-title' => 'color: {{VALUE}};',
                ],
                'condition' => [
                    'title!' => '',
                ],
            ]
        );

        $this->add_responsive_control(
            'title_margin',
            [
                'label' => esc_html__('Margin', 'dnetor'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors' => [
                    '{{WRAPPER}} .dnetor-pricing-table-title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'condition' => [
                    'title!' => '',
                ]
            ]
        );

        $this->add_responsive_control(
            'title_border_radius',
            [
                'label' => esc_html__('Border Radius', 'dnetor'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors' => [
                    '{{WRAPPER}} .dnetor-pricing-table-title' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'condition' => [
                    'layout' => '03'
                ]
            ]
        );

        $this->add_responsive_control(
            'title_padding',
            [
                'label' => esc_html__('Padding', 'dnetor'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors' => [
                    '{{WRAPPER}} .dnetor-pricing-table-title' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'condition' => [
                    'layout' => '03'
                ]
            ]
        );

        $this->add_control(
            'subtitle_heading',
            [
                'label' => esc_html__('Subtitle', 'dnetor'),
                'type' => Controls_Manager::HEADING,
                'condition' => [
                    'sub_title!' => '',
                ],
                'separator' => 'before'
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'subtitle_typography',
                'selector' => '{{WRAPPER}} .dnetor-pricing-table-subtitle',
                'condition' => [
                    'sub_title!' => '',
                ],
            ]
        );

        $this->add_control(
            'subtitle_color',
            [
                'label' => esc_html__('Color', 'dnetor'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .dnetor-pricing-table-subtitle' => 'color: {{VALUE}};',
                ],
                'condition' => [
                    'sub_title!' => '',
                ],
            ]
        );

        $this->add_responsive_control(
            'subtitle_margin',
            [
                'label' => esc_html__('Margin', 'dnetor'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors' => [
                    '{{WRAPPER}} .dnetor-pricing-table-subtitle' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'condition' => [
                    'sub_title!' => '',
                ],
            ]
        );

        $this->add_control(
            'checkout_description_heading',
            [
                'label' => esc_html__('Description', 'dnetor'),
                'type' => Controls_Manager::HEADING,
                'separator' => 'before',
                'condition' => [
                    'checkout_description!' => '',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'checkout_description_typography',
                'selector' => '{{WRAPPER}} .dnetor-pricing-checkout-description',
                'condition' => [
                    'checkout_description!' => '',
                ],
            ]
        );

        $this->add_control(
            'checkout_description_color',
            [
                'label' => esc_html__('Color', 'dnetor'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .dnetor-pricing-checkout-description' => 'color: {{VALUE}};',
                ],
                'condition' => [
                    'checkout_description!' => '',
                ],
            ]
        );

        $this->add_responsive_control(
            'checkout_description_margin',
            [
                'label' => esc_html__('Margin', 'dnetor'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors' => [
                    '{{WRAPPER}} .dnetor-pricing-checkout-description' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'condition' => [
                    'checkout_description!' => '',
                ],
            ]
        );

        $this->end_controls_section();
    }

    private function section_price_style()
    {
        $this->start_controls_section(
            'section_price_style',
            [
                'label' => esc_html__('Price', 'dnetor'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'price_heading',
            [
                'label' => esc_html__('Price', 'dnetor'),
                'type' => Controls_Manager::HEADING,
                'condition' => [
                    'price!' => '',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'price_color_typography',
                'selector' => '{{WRAPPER}} .dnetor-price-number',
                'condition' => [
                    'currency!' => '',
                ],
            ]
        );

        $this->add_control(
            'price_color',
            [
                'label' => esc_html__('Color', 'dnetor'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .dnetor-price-number' => 'color: {{VALUE}};',
                ],
                'condition' => [
                    'price!' => '',
                ],
            ]
        );

        $this->add_control(
            'currency_heading',
            [
                'label' => esc_html__('Currency', 'dnetor'),
                'type' => Controls_Manager::HEADING,
                'separator' => 'before',
                'condition' => [
                    'currency!' => '',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'currency_typography',
                'selector' => '{{WRAPPER}} .dnetor-price-currency',
                'condition' => [
                    'currency!' => '',
                ],
            ]
        );

        $this->add_control(
            'currency_color',
            [
                'label' => esc_html__('Color', 'dnetor'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .dnetor-price-currency' => 'color: {{VALUE}};',
                ],
                'condition' => [
                    'currency!' => '',
                ],
            ]
        );

        $this->add_control(
            'price_period_heading',
            [
                'label' => esc_html__('Period', 'dnetor'),
                'type' => Controls_Manager::HEADING,
                'separator' => 'before',
                'condition' => [
                    'price_period!' => '',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'price_preiod_typography',
                'selector' => '{{WRAPPER}} .dnetor-price-period',
                'condition' => [
                    'price_period!' => '',
                ],
            ]
        );

        $this->add_control(
            'pricing_period_color',
            [
                'label' => esc_html__('Color', 'dnetor'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .dnetor-price-period' => 'color: {{VALUE}};',
                ],
                'condition' => [
                    'price_description_color!' => '',
                ],
            ]
        );

        $this->add_control(
            'price_description_heading',
            [
                'label' => esc_html__('Description', 'dnetor'),
                'type' => Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'price_description_typography',
                'selector' => '{{WRAPPER}} .dnetor-pricing-price-description',
            ]
        );

        $this->add_control(
            'price_description_color',
            [
                'label' => esc_html__('Color', 'dnetor'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .dnetor-pricing-price-description' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'price_padding',
            [
                'label' => esc_html__('Padding', 'dnetor'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors' => [
                    '{{WRAPPER}} .dnetor-pricing-table-price' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'separator' => 'before',
            ]
        );

        $this->add_responsive_control(
            'price_margin',
            [
                'label' => esc_html__('Margin', 'dnetor'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors' => [
                    '{{WRAPPER}} .dnetor-pricing-table-price' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();
    }

    private function section_items_style()
    {
        $this->start_controls_section(
            'section_items_style',
            [
                'label' => esc_html__('Items', 'dnetor'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'icon_size',
            [
                'label' => esc_html__('Icon Size', 'dnetor'),
                'type' => Controls_Manager::SLIDER,
                'range' => [
                    'px' => [
                        'max' => 50,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .dnetor-pricing-table-item .dnetor-icon' => 'font-size: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'item_typography',
                'selector' => '{{WRAPPER}} .dnetor-pricing-table-item .dnetor-text',
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name' => 'item_border',
                'label' => esc_html__('Border Type', 'dnetor'),
                'selector' => '{{WRAPPER}} .dnetor-pricing-table-item',
            ]
        );

        $this->add_responsive_control(
            'item_padding',
            [
                'label' => esc_html__('Item Padding', 'dnetor'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors' => [
                    '{{WRAPPER}} .dnetor-pricing-table-item' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'item_margin',
            [
                'label' => esc_html__('Item Margin', 'dnetor'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors' => [
                    '{{WRAPPER}} .dnetor-pricing-table-item' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'item_list_padding',
            [
                'label' => esc_html__('Padding', 'dnetor'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors' => [
                    '{{WRAPPER}} .dnetor-pricing-table-list' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'separator' => 'before',
            ]
        );

        $this->add_responsive_control(
            'item_list_margin',
            [
                'label' => esc_html__('Margin', 'dnetor'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors' => [
                    '{{WRAPPER}} .dnetor-pricing-table-list' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();
    }

    private function section_featured_style()
    {
        $this->start_controls_section(
            'section_featured_style',
            [
                'label' => esc_html__('Featured', 'dnetor'),
                'tab' => Controls_Manager::TAB_STYLE,
                'condition' => [
                    'enable_featured' => 'yes'
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'featured_typography',
                'selector' => '{{WRAPPER}} .dnetor-featured',
            ]
        );

        $this->add_control(
            'featured_color',
            [
                'label' => esc_html__('Color', 'dnetor'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .dnetor-featured' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'featured_bg_color',
            [
                'label' => esc_html__('Background Color', 'dnetor'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .dnetor-featured' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_responsive_control('featured_spacing_veritcal', [
            'label' => esc_html__('Spacing Veritcal', 'dnetor'),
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
                '{{WRAPPER}} .dnetor-layout-01 .dnetor-featured' => 'top: {{SIZE}}{{UNIT}}',
                '{{WRAPPER}} .dnetor-layout-02 .dnetor-featured' => 'bottom: {{SIZE}}{{UNIT}}',
            ],
        ]);

        $this->add_responsive_control('featured_spacing_horizontal', [
            'label' => esc_html__('Spacing Horizontal', 'dnetor'),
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
                '{{WRAPPER}} .dnetor-featured' => 'right: {{SIZE}}px;',
            ],
        ]);

        $this->end_controls_section();
    }

    private function section_icon_style()
    {
        $this->start_controls_section(
            'section_icon_style',
            [
                'label' => esc_html__('Icon', 'dnetor'),
                'tab' => Controls_Manager::TAB_STYLE,
                'condition'   => [
                    'type' => 'icon',
                ],
            ]
        );

        $this->start_controls_tabs('icon_tabs');

        $this->start_controls_tab('icon_normal_tab', [
            'label' => esc_html__('Normal', 'dnetor'),
        ]);

        $this->add_control(
            'icon_color',
            [
                'label' => esc_html__('Icon Color', 'dnetor'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .dnetor-pricing-table-icon' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'icon_bg_color',
            [
                'label' => esc_html__('Background Color', 'dnetor'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .dnetor-pricing-table-icon' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab('icon_hover_tab', [
            'label' => esc_html__('Hover', 'dnetor'),
        ]);

        $this->add_control(
            'icon_hover_color',
            [
                'label' => esc_html__('Icon Hover Color', 'dnetor'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .dnetor-pricing-table:hover .dnetor-pricing-table-icon' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'icon_bg_hover_color',
            [
                'label' => esc_html__('Background Hover Color', 'dnetor'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .dnetor-pricing-table:hover .dnetor-pricing-table-icon' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->add_responsive_control(
            'pricing_icon_size',
            [
                'label' => esc_html__('Icon Size', 'dnetor'),
                'type' => Controls_Manager::SLIDER,
                'range' => [
                    'px' => [
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .dnetor-pricing-table-icon' => 'font-size: {{SIZE}}{{UNIT}};',
                ],
                'separator' => 'before',
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name' => 'icon_border',
                'label' => esc_html__('Border', 'dnetor'),
                'selector' => '{{WRAPPER}} .dnetor-pricing-table-icon',
            ]
        );

        $this->add_responsive_control(
            'icon_border_radius',
            [
                'label' => esc_html__('Border Radius', 'dnetor'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors' => [
                    '{{WRAPPER}} .dnetor-pricing-table-icon' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'icon_padding',
            [
                'label' => esc_html__('Padding', 'dnetor'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors' => [
                    '{{WRAPPER}} .dnetor-pricing-table-icon' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'icon_margin',
            [
                'label' => esc_html__('Margin', 'dnetor'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors' => [
                    '{{WRAPPER}} .dnetor-pricing-table-icon' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();
    }

    private function section_image_style()
    {
        $this->start_controls_section(
            'section_image_style',
            [
                'label' => esc_html__('Image', 'dnetor'),
                'tab' => Controls_Manager::TAB_STYLE,
                'condition' => [
                    'type' => 'image',
                ],
            ]
        );

        $this->add_responsive_control(
            'image_border_radius',
            [
                'label' => esc_html__('Border Radius', 'dnetor'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors' => [
                    '{{WRAPPER}} .dnetor-pricing-table-image' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    '{{WRAPPER}} .dnetor-pricing-table-image img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'image_padding',
            [
                'label' => esc_html__('Padding', 'dnetor'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors' => [
                    '{{WRAPPER}} .dnetor-pricing-table-image' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'image_margin',
            [
                'label' => esc_html__('Margin', 'dnetor'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors' => [
                    '{{WRAPPER}} .dnetor-pricing-table-image' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();
    }

    private function button_section_style()
    {
        register_button_style($this);
    }

    public function render_pricing_table_type($element)
    {
        $settings = $element->get_settings_for_display();
        if (!empty($settings['pricing_icon']['value']) && $settings['type'] == 'icon') : ?>
            <div class="dnetor-pricing-table-icon dnetor-icons">
                <?php Icons_Manager::render_icon($settings['pricing_icon'], ['aria-hidden' => 'true']); ?>
            </div>
        <?php endif; ?>
        <?php if (!empty($settings['image']['url']) && $settings['type'] == 'image') : ?>
            <div class="dnetor-pricing-table-image">
                <?php Group_Control_Image_Size::print_attachment_image_html($settings, 'thumbnail', 'image'); ?>
            </div>
        <?php endif; ?>
        <?php }

    public function render_pricing_table_featured($element)
    {
        $settings = $element->get_settings_for_display();
        if ($settings['enable_featured'] === 'yes' && !empty($settings['featured_text'])) : ?>
            <span class="dnetor-featured">
                <?php echo esc_html($settings['featured_text']); ?>
            </span>
        <?php endif; ?>
        <?php }

    public function render_pricing_table_title($element)
    {
        $settings = $element->get_settings_for_display();
        if (!empty($settings['title'])) : ?>
            <h2 class="dnetor-pricing-table-title">
                <?php echo esc_html($settings['title']); ?>
            </h2>
        <?php endif; ?>

        <?php if (!empty($settings['sub_title'])) : ?>
            <p class="dnetor-pricing-table-subtitle">
                <?php echo esc_html($settings['sub_title']); ?>
            </p>
        <?php endif; ?>
    <?php }

    public function render_pricing_table_price($element)
    {
        $settings = $element->get_settings_for_display(); ?>
        <div class="dnetor-pricing-table-price">
            <?php if ($settings['position'] == 'left' && !empty($settings['currency'])) : ?>
                <span class="dnetor-price-currency"><?php echo esc_html($settings['currency']) ?></span>
            <?php endif; ?>
            <?php if ($settings['price'] !== '') : ?>
                <span class="dnetor-price-number"><?php echo esc_html($settings['price']) ?></span>
            <?php endif; ?>
            <?php if ($settings['position'] == 'right' && !empty($settings['currency'])) : ?>
                <span class="dnetor-price-currency"><?php echo esc_html($settings['currency']) ?></span>
            <?php endif; ?>

            <?php if (!empty($settings['price_period'])) : ?>
                <span class="dnetor-price-period"><?php echo '/' . esc_html($settings['price_period']); ?></span>
            <?php endif; ?>
        </div>
        <?php if (!empty($settings['price_description'])) : ?>
            <div class="dnetor-pricing-price-description">
                <span><?php echo esc_html($settings['price_description']); ?></span>
            </div>
        <?php endif; ?>
    <?php
    }

    public function render_pricing_table_items($element)
    { ?>
        <ul class="dnetor-pricing-table-list dnetor-icons">
            <?php $settings = $element->get_settings_for_display();
            foreach ($settings['items'] as $i =>  $item) :
                $item_key = $element->get_repeater_setting_key('item_class', 'pricing_table', $i);
                $items_class = array(
                    'dnetor-pricing-table-item',
                    'elementor-repeater-item-' . $item['_id'],
                );
                $element->add_render_attribute($item_key, 'class', $items_class);
            ?>
                <li <?php $element->print_render_attribute_string($item_key); ?>>
                    <?php if (!empty($item['item_icon']) && !empty($item['item_icon']['value'])) : ?>
                        <span class="dnetor-icon">
                            <?php Icons_Manager::render_icon($item['item_icon'], ['aria-hidden' => 'true']); ?>
                        </span>
                    <?php endif; ?>
                    <?php if (!empty($item['item_text'])) : ?>
                        <span class="dnetor-text">
                            <?php echo esc_html($item['item_text']); ?>
                        </span>
                    <?php endif; ?>
                </li>
            <?php
            endforeach;
            ?>
        </ul>
    <?php }

    public function render_pricing_checkout_description($element)
    { ?>
        <?php
        $settings = $element->get_settings_for_display();
        if (!empty($settings['checkout_description'])) : ?>
            <div class="dnetor-pricing-checkout-description">
                <span><?php echo esc_html($settings['checkout_description']); ?></span>
            </div>
        <?php endif; ?>
<?php }

    public function render_pricing_table_button($element)
    {
        $settings = $element->get_settings_for_display();
        register_tpl_button($element, $settings);
    }

    protected function render()
    {
        $settings = $this->get_settings_for_display();
        $this->get_render_template('pricing-table', $settings);
    }
}
