<?php

namespace Dnetor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Image_Size;
use Elementor\Utils;

/**
 * DnetorFlipBox
 *
 * @package DEVNEX
 */

class FlipBox extends DnetorWidgetBase
{
    function get_name()
    {
        return 'dnetor-flip-box';
    }

    function get_title()
    {
        return esc_html__('Flip Box', 'dnetor');
    }

    function get_icon()
    {
        return 'dnetor-badge eicon-flip-box';
    }

    public function get_keywords()
    {
        return ['dnetor', 'flip-box'];
    }

    public function get_style_depends()
    {
        return [DEVNEX_PLUGIN_PREFIX. 'flip-box'];
    }

    public function get_script_depends()
    {
        return [DEVNEX_PLUGIN_PREFIX . 'flip-box'];
    }

    protected function register_controls()
    {
        $this->section_front();
        $this->section_back();
        $this->section_option();

        $this->section_wrapper_style();
        $this->section_front_style();
        $this->section_back_style();
    }

    private function section_front()
    {
        $this->start_controls_section('flip_box_front', [
            'label' => esc_html__('Front', 'dnetor'),
            'tab' => Controls_Manager::TAB_CONTENT,
        ]);

        $this->add_control(
            'flip_box_graphic',
            [
                'label' => esc_html__('Graphic Element', 'dnetor'),
                'type' => Controls_Manager::CHOOSE,
                'label_block' => false,
                'options' => [
                    'none' => [
                        'title' => esc_html__('None', 'dnetor'),
                        'icon' => 'eicon-ban',
                    ],
                    'image' => [
                        'title' => esc_html__('Image', 'dnetor'),
                        'icon' => 'eicon-image-bold',
                    ],
                    'icon' => [
                        'title' => esc_html__('Icon', 'dnetor'),
                        'icon' => 'eicon-star',
                    ],
                ],
                'default' => 'icon',
            ]
        );

        $this->add_control(
            'image_front',
            [
                'label' => esc_html__('Choose Image', 'dnetor'),
                'type' => Controls_Manager::MEDIA,
                'default' => [
                    'url' => Utils::get_placeholder_image_src(),
                ],
                'dynamic' => [
                    'active' => true,
                ],
                'condition' => [
                    'flip_box_graphic' => 'image',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Image_Size::get_type(),
            [
                'name' => 'image_front_size',
                'default' => 'full',
                'condition' => [
                    'flip_box_graphic' => 'image',
                ],
            ]
        );

        $this->add_control(
            'icon_front',
            [
                'label' => esc_html__('Icon', 'dnetor'),
                'type' => Controls_Manager::ICONS,
                'fa4compatibility' => 'icon',
                'default' => [
                    'value' => 'fas fa-snowflake',
                    'library' => 'fa-solid',
                ],
                'condition' => [
                    'flip_box_graphic' => 'icon',
                ],
            ]
        );

        $this->add_control(
            'view_front',
            [
                'label' => esc_html__('View', 'dnetor'),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    '' => esc_html__('Default', 'dnetor'),
                    'stacked' => esc_html__('Stacked', 'dnetor'),
                    'framed' => esc_html__('Framed', 'dnetor'),
                ],
                'default' => '',
                'condition' => [
                    'flip_box_graphic' => 'icon',
                ],
            ]
        );

        $this->add_control(
            'shape_front',
            [
                'label' => esc_html__('Shape', 'dnetor'),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    'circle' => esc_html__('Circle', 'dnetor'),
                    'square' => esc_html__('Square', 'dnetor'),
                ],
                'default' => 'circle',
                'condition' => [
                    'view_front!' => '',
                    'flip_box_graphic' => 'icon',
                ],
            ]
        );

        $this->add_control(
            'title_front',
            [
                'label' => esc_html__('Title & Description', 'dnetor'),
                'type' => Controls_Manager::TEXT,
                'default' => esc_html__('Front title', 'dnetor'),
                'placeholder' => esc_html__('Enter your title', 'dnetor'),
                'dynamic' => [
                    'active' => true,
                ],
                'label_block' => true,
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'description_front',
            [
                'label' => esc_html__('Description', 'dnetor'),
                'type' => Controls_Manager::TEXTAREA,
                'default' => esc_html__('This is front description.', 'dnetor'),
                'placeholder' => esc_html__('Enter your description', 'dnetor'),
                'separator' => 'none',
                'dynamic' => [
                    'active' => true,
                ],
                'rows' => 10,
                'show_label' => false,
            ]
        );

        $this->add_control(
            'title_tag_front',
            [
                'label' => esc_html__('Title HTML Tag', 'dnetor'),
                'type' => Controls_Manager::SELECT,
                'options' => dnetor_get_heading_tags(),
                'default' => 'h2',
            ]
        );

        $this->end_controls_section();
    }

    private function section_back()
    {
        $this->start_controls_section('flip_box_back', [
            'label' => esc_html__('Back', 'dnetor'),
            'tab' => Controls_Manager::TAB_CONTENT,
        ]);

        $this->add_control(
            'flip_box_graphic_back',
            [
                'label' => esc_html__('Graphic Element', 'dnetor'),
                'type' => Controls_Manager::CHOOSE,
                'label_block' => false,
                'options' => [
                    'none' => [
                        'title' => esc_html__('None', 'dnetor'),
                        'icon' => 'eicon-ban',
                    ],
                    'image' => [
                        'title' => esc_html__('Image', 'dnetor'),
                        'icon' => 'eicon-image-bold',
                    ],
                    'icon' => [
                        'title' => esc_html__('Icon', 'dnetor'),
                        'icon' => 'eicon-star',
                    ],
                ],
                'default' => 'icon',
            ]
        );

        $this->add_control(
            'image_back',
            [
                'label' => esc_html__('Choose Image', 'dnetor'),
                'type' => Controls_Manager::MEDIA,
                'default' => [
                    'url' => Utils::get_placeholder_image_src(),
                ],
                'dynamic' => [
                    'active' => true,
                ],
                'condition' => [
                    'flip_box_graphic_back' => 'image',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Image_Size::get_type(),
            [
                'name' => 'image_back_size',
                'default' => 'full',
                'condition' => [
                    'flip_box_graphic_back' => 'image',
                ],
            ]
        );

        $this->add_control(
            'icon_back',
            [
                'label' => esc_html__('Icon', 'dnetor'),
                'type' => Controls_Manager::ICONS,
                'fa4compatibility' => 'icon',
                'default' => [
                    'value' => 'fas fa-snowflake',
                    'library' => 'fa-solid',
                ],
                'condition' => [
                    'flip_box_graphic_back' => 'icon',
                ],
            ]
        );

        $this->add_control(
            'view_back',
            [
                'label' => esc_html__('View', 'dnetor'),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    '' => esc_html__('Default', 'dnetor'),
                    'stacked' => esc_html__('Stacked', 'dnetor'),
                    'framed' => esc_html__('Framed', 'dnetor'),
                ],
                'default' => '',
                'condition' => [
                    'flip_box_graphic_back' => 'icon',
                ],
            ]
        );

        $this->add_control(
            'shape_back',
            [
                'label' => esc_html__('Shape', 'dnetor'),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    'circle' => esc_html__('Circle', 'dnetor'),
                    'square' => esc_html__('Square', 'dnetor'),
                ],
                'default' => 'circle',
                'condition' => [
                    'view_back!' => '',
                    'flip_box_graphic_back' => 'icon',
                ],
            ]
        );

        $this->add_control(
            'title_back',
            [
                'label' => esc_html__('Title & Description', 'dnetor'),
                'type' => Controls_Manager::TEXT,
                'default' => esc_html__('Back title', 'dnetor'),
                'placeholder' => esc_html__('Enter your title', 'dnetor'),
                'dynamic' => [
                    'active' => true,
                ],
                'label_block' => true,
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'description_back',
            [
                'label' => esc_html__('Description', 'dnetor'),
                'type' => Controls_Manager::TEXTAREA,
                'default' => esc_html__('This is front description.', 'dnetor'),
                'placeholder' => esc_html__('Enter your description', 'dnetor'),
                'separator' => 'none',
                'dynamic' => [
                    'active' => true,
                ],
                'rows' => 10,
                'show_label' => false,
            ]
        );

        $this->add_control(
            'title_tag_back',
            [
                'label' => esc_html__('Title HTML Tag', 'dnetor'),
                'type' => Controls_Manager::SELECT,
                'options' => dnetor_get_heading_tags(),
                'default' => 'h2',
            ]
        );

        $this->add_control(
            'link',
            [
                'label' => esc_html__('Link', 'dnetor'),
                'type' => Controls_Manager::URL,
                'label_block' => true,
                'default' => [
                    'url' => '#',
                    'is_external' => '',
                ],
                'placeholder' => esc_html__('https://your-link.com', 'dnetor'),
            ]
        );

        $this->end_controls_section();
    }

    private function section_option()
    {
        $this->start_controls_section('flip_box_option', [
            'label' => esc_html__('Options', 'dnetor'),
            'tab' => Controls_Manager::TAB_CONTENT,
        ]);

        $this->add_control(
            'flip_effect',
            [
                'label' => esc_html__('Flip Effect', 'dnetor'),
                'type' => Controls_Manager::SELECT,
                'default' => 'flip',
                'options' => [
                    'flip' => esc_html__('Flip', 'dnetor'),
                    'slide' => esc_html__('Slide', 'dnetor'),
                    'push' => esc_html__('Push', 'dnetor'),
                    'zoom-in' => esc_html__('Zoom In', 'dnetor'),
                    'zoom-out' => esc_html__('Zoom Out', 'dnetor'),
                    'fade' => esc_html__('Fade', 'dnetor'),
                ],
            ]
        );

        $this->add_control(
            'flip_direction',
            [
                'label' => esc_html__('Flip Direction', 'dnetor'),
                'type' => Controls_Manager::SELECT,
                'default' => 'up',
                'options' => [
                    'left' => esc_html__('Left', 'dnetor'),
                    'right' => esc_html__('Right', 'dnetor'),
                    'up' => esc_html__('Up', 'dnetor'),
                    'down' => esc_html__('Down', 'dnetor'),
                ],
                'condition' => [
                    'flip_effect!' => [
                        'fade',
                        'zoom-in',
                        'zoom-out',
                    ],
                ],
            ]
        );

        $this->add_control(
            'flip_box_3d',
            [
                'label' => esc_html__('3D Depth', 'dnetor'),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => esc_html__('Show', 'dnetor'),
                'label_off' => esc_html__('Hide', 'dnetor'),
                'return_value' => 'yes',
                'default' => '',
                'condition' => [
                    'flip_effect' => 'flip',
                ],
            ]
        );

        $this->end_controls_section();
    }

    private function section_wrapper_style()
    {
        $this->start_controls_section('wrapper_style', [
            'label' => esc_html__('Wrapper', 'dnetor'),
            'tab' => Controls_Manager::TAB_STYLE,
        ]);

        $this->add_responsive_control(
            'height',
            [
                'label' => esc_html__('Height', 'dnetor'),
                'type' => Controls_Manager::SLIDER,
                'range' => [
                    'px' => [
                        'min' => 100,
                        'max' => 1000,
                    ],
                    'vh' => [
                        'min' => 10,
                        'max' => 100,
                    ],
                ],
                'size_units' => ['px', 'vh'],
                'selectors' => [
                    '{{WRAPPER}} .dnetor-flip-box' => 'height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'border_radius',
            [
                'label' => esc_html__('Border Radius', 'dnetor'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px', '%'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 200,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .dnetor-flip-box-front' => 'border-radius: {{SIZE}}{{UNIT}}',
                    '{{WRAPPER}} .dnetor-flip-box-back'  => 'border-radius: {{SIZE}}{{UNIT}}',
                ],
            ]
        );

        $this->end_controls_section();
    }

    private function section_front_style()
    {
        $this->start_controls_section('front_style', [
            'label' => esc_html__('Front', 'dnetor'),
            'tab' => Controls_Manager::TAB_STYLE,
        ]);

        $this->add_control(
            'alignment_front',
            [
                'label' => esc_html__('Alignment', 'dnetor'),
                'type' => Controls_Manager::CHOOSE,
                'label_block' => false,
                'options' => [
                    'justify-content-start' => [
                        'title' => esc_html__('Left', 'dnetor'),
                        'icon' => 'eicon-text-align-left',
                    ],
                    'justify-content-center' => [
                        'title' => esc_html__('Center', 'dnetor'),
                        'icon' => 'eicon-text-align-center',
                    ],
                    'justify-content-end' => [
                        'title' => esc_html__('Right', 'dnetor'),
                        'icon' => 'eicon-text-align-right',
                    ],
                ],
                'default' => 'justify-content-center',
            ]
        );

        $this->add_control(
            'vertical_position_front',
            [
                'label' => esc_html__('Vertical Position', 'dnetor'),
                'type' => Controls_Manager::CHOOSE,
                'label_block' => false,
                'options' => [
                    'top' => [
                        'title' => esc_html__('Top', 'dnetor'),
                        'icon' => 'eicon-v-align-top',
                    ],
                    'middle' => [
                        'title' => esc_html__('Middle', 'dnetor'),
                        'icon' => 'eicon-v-align-middle',
                    ],
                    'bottom' => [
                        'title' => esc_html__('Bottom', 'dnetor'),
                        'icon' => 'eicon-v-align-bottom',
                    ],
                ],
                'selectors_dictionary' => [
                    'top' => 'flex-start',
                    'middle' => 'center',
                    'bottom' => 'flex-end',
                ],
                'default' => 'middle',
                'selectors' => [
                    '{{WRAPPER}} .dnetor-flip-box-front .dnetor-flip-content' => '-ms-flex-item-align:{{VALUE}};-ms-grid-row-align:{{VALUE}};align-self:{{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Background::get_type(),
            [
                'name' => 'background_front',
                'types' => ['classic', 'gradient'],
                'selector' => '{{WRAPPER}} .dnetor-flip-box-front',
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name' => 'border_front',
                'selector' => '{{WRAPPER}} .dnetor-flip-box-front',
            ]
        );

        $this->add_responsive_control(
            'padding_front',
            [
                'label' => esc_html__('Padding', 'dnetor'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors' => [
                    '{{WRAPPER}} .dnetor-flip-box-front' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'heading_image_style',
            [
                'type' => Controls_Manager::HEADING,
                'label' => esc_html__('Image', 'dnetor'),
                'condition' => [
                    'flip_box_graphic' => 'image',
                ],
                'separator' => 'before',
            ]
        );

        $this->add_responsive_control(
            'image_spacing',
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
                    '{{WRAPPER}} .dnetor-flip-box-front .dnetor-flip-box-image' => 'margin-bottom: {{SIZE}}{{UNIT}};',
                ],
                'condition' => [
                    'flip_box_graphic' => 'image',
                ],
            ]
        );

        $this->add_control(
            'image_width',
            [
                'label' => esc_html__('Size', 'dnetor') . ' (%)',
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['%'],
                'default' => [
                    'unit' => '%',
                ],
                'range' => [
                    '%' => [
                        'min' => 5,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .dnetor-flip-box-front .dnetor-flip-box-image' => 'width: {{SIZE}}{{UNIT}}',
                ],
                'condition' => [
                    'flip_box_graphic' => 'image',
                ],
            ]
        );

        $this->add_control(
            'image_opacity',
            [
                'label' => esc_html__('Opacity', 'dnetor'),
                'type' => Controls_Manager::SLIDER,
                'default' => [
                    'size' => 1,
                ],
                'range' => [
                    'px' => [
                        'max' => 1,
                        'min' => 0.10,
                        'step' => 0.01,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .dnetor-flip-box-front .dnetor-flip-box-image img' => 'opacity: {{SIZE}};',
                ],
                'condition' => [
                    'flip_box_graphic' => 'image',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name' => 'image_border',
                'selector' => '{{WRAPPER}} .dnetor-flip-box-front .dnetor-flip-box-image',
                'condition' => [
                    'flip_box_graphic' => 'image',
                ],
            ]
        );

        $this->add_control(
            'image_border_radius',
            [
                'label' => esc_html__('Border Radius', 'dnetor'),
                'type' => Controls_Manager::SLIDER,
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 200,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .dnetor-flip-box-front .dnetor-flip-box-image' => 'border-radius: {{SIZE}}{{UNIT}}',
                ],
                'condition' => [
                    'flip_box_graphic' => 'image',
                ],
            ]
        );

        $this->add_control(
            'heading_icon_style',
            [
                'type' => Controls_Manager::HEADING,
                'label' => esc_html__('Icon', 'dnetor'),
                'condition' => [
                    'flip_box_graphic' => 'icon',
                ],
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'icon_color',
            [
                'label' => esc_html__('Color', 'dnetor'),
                'type' => Controls_Manager::COLOR,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} .dnetor-flip-box-front .dnetor-flip-box-icon svg g' => 'stroke: {{VALUE}}',
                    '{{WRAPPER}} .dnetor-flip-box-front .dnetor-flip-box-icon .elementor-icon' => 'color: {{VALUE}}',
                ],
                'condition' => [
                    'flip_box_graphic' => 'icon',
                ],
            ]
        );

        $this->add_control(
            'icon_bg_color',
            [
                'label' => esc_html__('Background Color', 'dnetor'),
                'type' => Controls_Manager::COLOR,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} .dnetor-flip-box-front .dnetor-flip-box-icon .elementor-icon' => 'background-color: {{VALUE}}',
                ],
                'condition' => [
                    'view_front' => 'stacked',
                    'flip_box_graphic' => 'icon',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name' => 'icon_border',
                'selector' => '{{WRAPPER}} .dnetor-flip-box-front .dnetor-flip-box-icon .elementor-icon',
                'condition' => [
                    'view_front!' => '',
                    'flip_box_graphic' => 'icon',
                ],
            ]
        );

        $this->add_responsive_control(
            'icon_spacing',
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
                    '{{WRAPPER}} .dnetor-flip-box-front .dnetor-flip-box-icon .elementor-icon' => 'margin-bottom: {{SIZE}}{{UNIT}};',
                ],
                'condition' => [
                    'flip_box_graphic' => 'icon',
                ],
            ]
        );

        $this->add_responsive_control(
            'icon_size',
            [
                'label' => esc_html__('Icon Size', 'dnetor'),
                'type' => Controls_Manager::SLIDER,
                'range' => [
                    'px' => [
                        'min' => 6,
                        'max' => 300,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .dnetor-flip-box-front .dnetor-flip-box-icon .elementor-icon' => 'font-size: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .dnetor-flip-box-front .dnetor-flip-box-icon svg' => 'width: {{SIZE}}{{UNIT}};',
                ],
                'condition' => [
                    'flip_box_graphic' => 'icon',
                ],
            ]
        );

        $this->add_control(
            'icon_rotate',
            [
                'label' => esc_html__('Icon Rotate', 'dnetor'),
                'type' => Controls_Manager::SLIDER,
                'default' => [
                    'size' => 0,
                    'unit' => 'deg',
                ],
                'selectors' => [
                    '{{WRAPPER}} .dnetor-flip-box-front .dnetor-flip-box-icon i' => 'transform: rotate({{SIZE}}{{UNIT}});',
                    '{{WRAPPER}} .dnetor-flip-box-front .dnetor-flip-box-icon svg' => 'transform: rotate({{SIZE}}{{UNIT}});',
                ],
                'condition' => [
                    'flip_box_graphic' => 'icon',
                ],
            ]
        );

        $this->add_control(
            'icon_border_radius',
            [
                'label' => esc_html__('Border Radius', 'dnetor'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors' => [
                    '{{WRAPPER}} .dnetor-flip-box-front .dnetor-flip-box-icon .elementor-icon' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'condition' => [
                    'view_front!' => '',
                    'flip_box_graphic' => 'icon',
                ],
            ]
        );

        $this->add_responsive_control(
            'icon_padding',
            [
                'label' => esc_html__('Icon Padding', 'dnetor'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors' => [
                    '{{WRAPPER}} .dnetor-flip-box-front .dnetor-flip-box-icon .elementor-icon' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'condition' => [
                    'flip_box_graphic' => 'icon',
                ],
            ]
        );


        $this->add_control(
            'heading_title_style_front',
            [
                'type' => Controls_Manager::HEADING,
                'label' => esc_html__('Title', 'dnetor'),
                'separator' => 'before',
                'condition' => [
                    'title_front!' => '',
                ],
            ]
        );


        $this->add_control(
            'title_color_front',
            [
                'label' => esc_html__('Text Color', 'dnetor'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .dnetor-flip-box-front .dnetor-flip-box-title' => 'color: {{VALUE}}',

                ],
                'condition' => [
                    'title_front!' => '',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'title_typography_front',
                'selector' => '{{WRAPPER}} .dnetor-flip-box-front .dnetor-flip-box-title',
                'condition' => [
                    'title_front!' => '',
                ],
            ]
        );

        $this->add_control(
            'heading_description_style_front',
            [
                'type' => Controls_Manager::HEADING,
                'label' => esc_html__('Description', 'dnetor'),
                'separator' => 'before',
                'condition' => [
                    'description_front!' => '',
                ],
            ]
        );

        $this->add_responsive_control(
            'title_description_front',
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
                    '{{WRAPPER}} .dnetor-flip-box-front .dnetor-flip-box-description' => 'margin-top: {{SIZE}}{{UNIT}};',
                ],
                'condition' => [
                    'description_front!' => '',
                    'title_front!' => '',
                ],
            ]
        );

        $this->add_control(
            'description_color_front',
            [
                'label' => esc_html__('Text Color', 'dnetor'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .dnetor-flip-box-front .dnetor-flip-box-description' => 'color: {{VALUE}}',

                ],
                'condition' => [
                    'description_front!' => '',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'description_typography_front',
                'selector' => '{{WRAPPER}} .dnetor-flip-box-front .dnetor-flip-box-description',
                'condition' => [
                    'description_front!' => '',
                ],
            ]
        );

        $this->end_controls_section();
    }

    private function section_back_style()
    {
        $this->start_controls_section('flip_box_back_style', [
            'label' => esc_html__('Back', 'dnetor'),
            'tab' => Controls_Manager::TAB_STYLE,
        ]);

        $this->add_control(
            'alignment_back',
            [
                'label' => esc_html__('Alignment', 'dnetor'),
                'type' => Controls_Manager::CHOOSE,
                'label_block' => false,
                'options' => [
                    'justify-content-start' => [
                        'title' => esc_html__('Left', 'dnetor'),
                        'icon' => 'eicon-text-align-left',
                    ],
                    'justify-content-center' => [
                        'title' => esc_html__('Center', 'dnetor'),
                        'icon' => 'eicon-text-align-center',
                    ],
                    'justify-content-end' => [
                        'title' => esc_html__('Right', 'dnetor'),
                        'icon' => 'eicon-text-align-right',
                    ],
                ],
                'default' => 'justify-content-center',
            ]
        );

        $this->add_control(
            'vertical_position_back',
            [
                'label' => esc_html__('Vertical Position', 'dnetor'),
                'type' => Controls_Manager::CHOOSE,
                'label_block' => false,
                'options' => [
                    'top' => [
                        'title' => esc_html__('Top', 'dnetor'),
                        'icon' => 'eicon-v-align-top',
                    ],
                    'middle' => [
                        'title' => esc_html__('Middle', 'dnetor'),
                        'icon' => 'eicon-v-align-middle',
                    ],
                    'bottom' => [
                        'title' => esc_html__('Bottom', 'dnetor'),
                        'icon' => 'eicon-v-align-bottom',
                    ],
                ],
                'selectors_dictionary' => [
                    'top' => 'flex-start',
                    'middle' => 'center',
                    'bottom' => 'flex-end',
                ],
                'default' => 'middle',
                'selectors' => [
                    '{{WRAPPER}} .dnetor-flip-box-back .dnetor-flip-content' => '-ms-flex-item-align:{{VALUE}};-ms-grid-row-align:{{VALUE}};align-self:{{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Background::get_type(),
            [
                'name' => 'background_back',
                'types' => ['classic', 'gradient'],
                'selector' => '{{WRAPPER}} .dnetor-flip-box-back',
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name' => 'border_back',
                'selector' => '{{WRAPPER}} .dnetor-flip-box-back',
            ]
        );

        $this->add_responsive_control(
            'padding_back',
            [
                'label' => esc_html__('Padding', 'dnetor'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors' => [
                    '{{WRAPPER}} .dnetor-flip-box-back' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'heading_image_style_back',
            [
                'type' => Controls_Manager::HEADING,
                'label' => esc_html__('Image', 'dnetor'),
                'condition' => [
                    'flip_box_graphic_back' => 'image',
                ],
                'separator' => 'before',
            ]
        );

        $this->add_responsive_control(
            'image_spacing_back',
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
                    '{{WRAPPER}} .dnetor-flip-box-back .dnetor-flip-box-image' => 'margin-bottom: {{SIZE}}{{UNIT}};',
                ],
                'condition' => [
                    'flip_box_graphic_back' => 'image',
                ],
            ]
        );

        $this->add_control(
            'image_width_back',
            [
                'label' => esc_html__('Size', 'dnetor') . ' (%)',
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['%'],
                'default' => [
                    'unit' => '%',
                ],
                'range' => [
                    '%' => [
                        'min' => 5,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .dnetor-flip-box-back .dnetor-flip-box-image' => 'width: {{SIZE}}{{UNIT}}',
                ],
                'condition' => [
                    'flip_box_graphic_back' => 'image',
                ],
            ]
        );

        $this->add_control(
            'image_opacity_back',
            [
                'label' => esc_html__('Opacity', 'dnetor'),
                'type' => Controls_Manager::SLIDER,
                'default' => [
                    'size' => 1,
                ],
                'range' => [
                    'px' => [
                        'max' => 1,
                        'min' => 0.10,
                        'step' => 0.01,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .dnetor-flip-box-back .dnetor-flip-box-image img' => 'opacity: {{SIZE}};',
                ],
                'condition' => [
                    'flip_box_graphic_back' => 'image',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name' => 'image_border_back',
                'selector' => '{{WRAPPER}} .dnetor-flip-box-back .dnetor-flip-box-image',
                'condition' => [
                    'flip_box_graphic_back' => 'image',
                ],
            ]
        );

        $this->add_control(
            'image_border_radius_back',
            [
                'label' => esc_html__('Border Radius', 'dnetor'),
                'type' => Controls_Manager::SLIDER,
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 200,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .dnetor-flip-box-back .dnetor-flip-box-image' => 'border-radius: {{SIZE}}{{UNIT}}',
                ],
                'condition' => [
                    'flip_box_graphic_back' => 'image',
                ],
            ]
        );

        $this->add_control(
            'heading_icon_style_back',
            [
                'type' => Controls_Manager::HEADING,
                'label' => esc_html__('Icon', 'dnetor'),
                'condition' => [
                    'flip_box_graphic_back' => 'icon',
                ],
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'icon_color_back',
            [
                'label' => esc_html__('Color', 'dnetor'),
                'type' => Controls_Manager::COLOR,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} .dnetor-flip-box-back .dnetor-flip-box-icon svg g' => 'stroke: {{VALUE}}',
                    '{{WRAPPER}} .dnetor-flip-box-back .dnetor-flip-box-icon .elementor-icon' => 'color: {{VALUE}}',
                ],
                'condition' => [
                    'flip_box_graphic_back' => 'icon',
                ],
            ]
        );

        $this->add_control(
            'icon_bg_color_back',
            [
                'label' => esc_html__('Background Color', 'dnetor'),
                'type' => Controls_Manager::COLOR,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} .dnetor-flip-box-back .dnetor-flip-box-icon .elementor-icon' => 'background-color: {{VALUE}}',
                ],
                'condition' => [
                    'view_back' => 'stacked',
                    'flip_box_graphic_back' => 'icon',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name' => 'icon_border_back',
                'selector' => '{{WRAPPER}} .dnetor-flip-box-back .dnetor-flip-box-icon .elementor-icon',
                'condition' => [
                    'view_back!' => '',
                    'flip_box_graphic_back' => 'icon',
                ],
            ]
        );

        $this->add_responsive_control(
            'icon_spacing_back',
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
                    '{{WRAPPER}} .dnetor-flip-box-back .dnetor-flip-box-icon .elementor-icon' => 'margin-bottom: {{SIZE}}{{UNIT}};',
                ],
                'condition' => [
                    'flip_box_graphic_back' => 'icon',
                ],
            ]
        );

        $this->add_responsive_control(
            'icon_size_back',
            [
                'label' => esc_html__('Icon Size', 'dnetor'),
                'type' => Controls_Manager::SLIDER,
                'range' => [
                    'px' => [
                        'min' => 6,
                        'max' => 300,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .dnetor-flip-box-back .dnetor-flip-box-icon .elementor-icon' => 'font-size: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .dnetor-flip-box-back .dnetor-flip-box-icon svg' => 'width: {{SIZE}}{{UNIT}};',
                ],
                'condition' => [
                    'flip_box_graphic_back' => 'icon',
                ],
            ]
        );

        $this->add_control(
            'icon_rotate_back',
            [
                'label' => esc_html__('Icon Rotate', 'dnetor'),
                'type' => Controls_Manager::SLIDER,
                'default' => [
                    'size' => 0,
                    'unit' => 'deg',
                ],
                'selectors' => [
                    '{{WRAPPER}} .dnetor-flip-box-back .dnetor-flip-box-icon i' => 'transform: rotate({{SIZE}}{{UNIT}});',
                    '{{WRAPPER}} .dnetor-flip-box-back .dnetor-flip-box-icon svg' => 'transform: rotate({{SIZE}}{{UNIT}});',
                ],
                'condition' => [
                    'flip_box_graphic_back' => 'icon',
                ],
            ]
        );

        $this->add_control(
            'icon_border_radius_back',
            [
                'label' => esc_html__('Border Radius', 'dnetor'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors' => [
                    '{{WRAPPER}} .dnetor-flip-box-back .dnetor-flip-box-icon .elementor-icon' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'condition' => [
                    'view_back!' => '',
                    'flip_box_graphic_back' => 'icon',
                ],
            ]
        );

        $this->add_responsive_control(
            'icon_padding_back',
            [
                'label' => esc_html__('Icon Padding', 'dnetor'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors' => [
                    '{{WRAPPER}} .dnetor-flip-box-back .dnetor-flip-box-icon .elementor-icon' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'condition' => [
                    'flip_box_graphic_back' => 'icon',
                ],
            ]
        );

        $this->add_control(
            'heading_title_style_back',
            [
                'type' => Controls_Manager::HEADING,
                'label' => esc_html__('Title', 'dnetor'),
                'separator' => 'before',
                'condition' => [
                    'title_back!' => '',
                ],
            ]
        );


        $this->add_control(
            'title_color_back',
            [
                'label' => esc_html__('Text Color', 'dnetor'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .dnetor-flip-box-back .dnetor-flip-box-title' => 'color: {{VALUE}}',

                ],
                'condition' => [
                    'title_back!' => '',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'title_typography_back',
                'selector' => '{{WRAPPER}} .dnetor-flip-box-back .dnetor-flip-box-title',
                'condition' => [
                    'title_back!' => '',
                ],
            ]
        );

        $this->add_control(
            'heading_description_style_back',
            [
                'type' => Controls_Manager::HEADING,
                'label' => esc_html__('Description', 'dnetor'),
                'separator' => 'before',
                'condition' => [
                    'description_back!' => '',
                ],
            ]
        );

        $this->add_responsive_control(
            'title_description_back',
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
                    '{{WRAPPER}} .dnetor-flip-box-back .dnetor-flip-box-description' => 'margin-top: {{SIZE}}{{UNIT}};',
                ],
                'condition' => [
                    'description_back!' => '',
                    'title_back!' => '',
                ],
            ]
        );

        $this->add_control(
            'description_color_back',
            [
                'label' => esc_html__('Text Color', 'dnetor'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .dnetor-flip-box-back  .dnetor-flip-box-description' => 'color: {{VALUE}}',

                ],
                'condition' => [
                    'description_back!' => '',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'description_typography_back',
                'selector' => '{{WRAPPER}} .dnetor-flip-box-back  .dnetor-flip-box-description',
                'condition' => [
                    'description_back!' => '',
                ],
            ]
        );

        $this->end_controls_section();
    }

    protected function render()
    {
        $settings = $this->get_settings_for_display();
        $this->get_render_template('flip-box', $settings);
    }

    protected function content_template()
    {
        $this->get_view_template('flip-box');
    }
}
