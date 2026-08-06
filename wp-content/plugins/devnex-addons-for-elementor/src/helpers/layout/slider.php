<?php
if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

use Elementor\Controls_Manager;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;

/**
 * Swiper control section
 *
 */
function register_slider_control_section($element, $condition = '', $options = [])
{
    $element->start_controls_section(
        'section_slider',
        [
            'label' => esc_html__('Silder Options', 'dnetor'),
            'condition' => $condition,
        ]
    );

    $element->add_control(
        "effect",
        [
            'label' => esc_html__('Effect', 'dnetor'),
            'type' => Controls_Manager::SELECT,
            'default' => 'default',
            'options' => [
                'default' => esc_html__('Default', 'dnetor'),
                'fade' => esc_html__('Fade', 'dnetor'),
                'cube' => esc_html__('Cube', 'dnetor'),
                'coverflow' => esc_html__('Coverflow', 'dnetor'),
                'cards' => esc_html__('Cards', 'dnetor'),
                'creative' => esc_html__('Creative', 'dnetor'),
            ],
        ]
    );

    $element->add_control(
        "coverflow_stretch",
        [
            'label' => esc_html__('Coverflow Stretch', 'dnetor'),
            'type' => Controls_Manager::NUMBER,
            'default' => 150,
            'condition' => [
                'effect' => 'coverflow',
            ]
        ]
    );
    $element->add_control(
        "coverflow_depth",
        [
            'label' => esc_html__('Coverflow Depth', 'dnetor'),
            'type' => Controls_Manager::NUMBER,
            'default' => 150,
            'condition' => [
                'effect' => 'coverflow',
            ]
        ]
    );

    $element->add_control(
        "creative_type",
        [
            'label' => esc_html__('Creative Type', 'dnetor'),
            'type' => Controls_Manager::SELECT,
            'default' => '1',
            'options' => [
                '1' => esc_html__('Type 01', 'dnetor'),
                '2' => esc_html__('Type 02', 'dnetor'),
                '3' => esc_html__('Type 03', 'dnetor'),
                '4' => esc_html__('Type 04', 'dnetor'),
                '5' => esc_html__('Type 05', 'dnetor'),
                '6' => esc_html__('Type 06', 'dnetor'),
            ],
            'condition' => [
                'effect' => 'creative'
            ]
        ]
    );

    $element->add_responsive_control(
        'pagination',
        [
            'label'   => esc_html__('Pagination', 'dnetor'),
            'type'    => Controls_Manager::SELECT,
            'options' => [
                "false" => esc_html__('Hide', 'dnetor'),
                "true"  => esc_html__('Show', 'dnetor'),

            ],
            'default' => "false",
        ]
    );

    $element->add_responsive_control(
        'navigation',
        [
            'label'   => esc_html__('Navigation', 'dnetor'),
            'type'    => Controls_Manager::SELECT,
            'options' => [
                "false" => esc_html__('Hide', 'dnetor'),
                "true"  => esc_html__('Show', 'dnetor'),
            ],
            'default' => "false",
        ]
    );

    $element->add_responsive_control(
        'scrollbar',
        [
            'label' => esc_html__('Scrollbar', 'dnetor'),
            'type'    => Controls_Manager::SELECT,
            'options' => [
                "false" => esc_html__('Hide', 'dnetor'),
                "true"  => esc_html__('Show', 'dnetor'),
            ],
            'default' => "false",
        ]
    );

    $element->add_responsive_control('slide_per_view', [
        'label'   => esc_html__('Slides Per View', 'dnetor'),
        'type'    => Controls_Manager::NUMBER,
        'min'     => 1,
        'max'     => 12,
        'step'    => 1,
        'default' => !empty($options['slider_per_view']) ? $options['slider_per_view'] : 3,
        'conditions' => [
            'relation' => 'and',
            'terms' => [
                [
                    'name' => 'effect',
                    'operator' => '!=',
                    'value' => 'cards'
                ],
                [
                    'name' => 'effect',
                    'operator' => '!=',
                    'value' => 'fade'
                ],
                [
                    'name' => 'effect',
                    'operator' => '!=',
                    'value' => 'cube'
                ],
                [
                    'name' => 'effect',
                    'operator' => '!=',
                    'value' => 'creative'
                ],
            ]
        ]
    ]);

    $element->add_responsive_control(
        'space_between',
        [
            'label' => esc_html__('Space Between', 'dnetor'),
            'type' => Controls_Manager::NUMBER,
            'default' => '30',
            'conditions' => [
                'relation' => 'and',
                'terms' => [
                    [
                        'name' => 'effect',
                        'operator' => '!=',
                        'value' => 'cards'
                    ],
                    [
                        'name' => 'effect',
                        'operator' => '!=',
                        'value' => 'fade'
                    ],
                    [
                        'name' => 'effect',
                        'operator' => '!=',
                        'value' => 'cube'
                    ],
                    [
                        'name' => 'effect',
                        'operator' => '!=',
                        'value' => 'creative'
                    ],
                ]
            ]
        ]
    );

    $element->add_control(
        "centered_slides",
        [
            'label' => esc_html__('Centered', 'dnetor'),
            'type' => Controls_Manager::SWITCHER,
            'label_on' => esc_html__('Yes', 'dnetor'),
            'label_off' => esc_html__('No', 'dnetor'),
            'return_value' => 'true',
            'conditions' => [
                'terms' => [
                    [
                        'name' => 'slide_per_view',
                        'operator' => '>',
                        'value' => '1'
                    ],
                    [
                        'name' => 'effect',
                        'operator' => '!=',
                        'value' => 'coverflow'
                    ]
                ]
            ]
        ]
    );

    $element->add_control(
        "loop",
        [
            'label' => esc_html__('Loop', 'dnetor'),
            'type' => Controls_Manager::SWITCHER,
            'label_on' => esc_html__('Yes', 'dnetor'),
            'label_off' => esc_html__('No', 'dnetor'),
            'return_value' => 'true',
            'default' => 'true',
        ]
    );

    $element->add_control(
        "autoplay",
        [
            'label' => esc_html__('Autoplay', 'dnetor'),
            'type' => Controls_Manager::SWITCHER,
            'label_on' => esc_html__('Yes', 'dnetor'),
            'label_off' => esc_html__('No', 'dnetor'),
            'return_value' => 'true',
            'default' => '',
        ]
    );

    $element->add_control(
        "autoplay_delay",
        [
            'label' => esc_html__('Autoplay delay (ms)', 'dnetor'),
            'type' => Controls_Manager::NUMBER,
            'default' => 3000,
            'condition' => [
                'autoplay' => 'true',
            ]
        ]
    );

    $element->end_controls_section();
}

function register_style_slide_section($element, $condition = '')
{
    $element->start_controls_section(
        'section_style_slide',
        [
            'label' => esc_html__('Slide', 'dnetor'),
            'tab' => Controls_Manager::TAB_STYLE,
            'condition' => $condition,
        ]
    );

    $element->add_control(
        "highlight_center",
        [
            'label' => esc_html__('HighLight', 'dnetor'),
            'type' => Controls_Manager::SWITCHER,
            'label_on' => esc_html__('Yes', 'dnetor'),
            'label_off' => esc_html__('No', 'dnetor'),
            'return_value' => 'yes',
            'default' => '',
        ]
    );

    $element->add_responsive_control(
        'slide_align',
        [
            'label' => esc_html__('Text align', 'dnetor'),
            'type' => Controls_Manager::CHOOSE,
            'options' => dnetor_get_text_align(),
            'selectors' => [
                '{{WRAPPER}} .swiper-slide' => 'text-align: {{VALUE}}',
            ],
        ]
    );

    $element->add_control(
        'slide_background',
        [
            'label' => esc_html__('Background Color', 'dnetor'),
            'type' => Controls_Manager::COLOR,
            'selectors' => [
                '{{WRAPPER}} .swiper-container' => 'background-color: {{VALUE}};',
                '{{WRAPPER}} .swiper-slide' => 'background-color: {{VALUE}};',
            ],
        ]
    );

    $element->add_group_control(
        Group_Control_Box_Shadow::get_type(),
        [
            'name' => 'slide_box_shadow',
            'label' => esc_html__('Box Shadow', 'dnetor'),
            'selector' => '{{WRAPPER}} .swiper-slide',
        ]
    );

    $element->add_group_control(
        Group_Control_Border::get_type(),
        [
            'name' => 'slide_border',
            'label' => esc_html__('Border Type', 'dnetor'),
            'selector' => '{{WRAPPER}} .swiper-slide',
        ]
    );

    $element->add_control(
        'slide_border_radius',
        [
            'label' => esc_html__('Border Radius', 'dnetor'),
            'type' => Controls_Manager::DIMENSIONS,
            'size_units' => ['px', '%'],
            'selectors' => [
                '{{WRAPPER}} .swiper-slide' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                '{{WRAPPER}} .swiper-slide:after' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
            ],
            'separator' => 'before',
        ]
    );

    $element->add_control(
        'slide_padding',
        [
            'label' => esc_html__('Padding', 'dnetor'),
            'type' => Controls_Manager::DIMENSIONS,
            'size_units' => ['px', '%'],
            'selectors' => [
                '{{WRAPPER}} .swiper-slide' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
            ],
        ]
    );

    $element->add_control(
        'slide_margin',
        [
            'label' => esc_html__('Margin', 'dnetor'),
            'type' => Controls_Manager::DIMENSIONS,
            'size_units' => ['px', '%'],
            'selectors' => [
                '{{WRAPPER}} .swiper-slide' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
            ],
        ]
    );

    $element->end_controls_section();
}

function register_style_scrollbar_section($element)
{

    $element->start_controls_section(
        'scrollbar_style',
        [
            'label'     => esc_html__('Scrollbar', 'dnetor'),
            'tab'       => Controls_Manager::TAB_STYLE,
            'conditions' => [
                'relation' => 'or',
                'terms' => [
                    [
                        'name' => 'scrollbar',
                        'operator' => '=',
                        'value' => 'true'
                    ],
                    [
                        'name' => 'scrollbar_tablet',
                        'operator' => '=',
                        'value' => 'true'
                    ],
                    [
                        'name' => 'scrollbar_mobile',
                        'operator' => '=',
                        'value' => 'true'
                    ],
                ]
            ]
        ]
    );

    $element->add_control(
        'scrollbar_drag_color',
        [
            'label'     => esc_html__('Drag Color', 'dnetor'),
            'type'      => Controls_Manager::COLOR,
            'selectors' => [
                '{{WRAPPER}} .swiper-scrollbar-drag' => 'background-color: {{VALUE}}',
            ],
        ]
    );

    $element->add_control(
        'scrollbar_bg_color',
        [
            'label'     => esc_html__('Background Color', 'dnetor'),
            'type'      => Controls_Manager::COLOR,
            'selectors' => [
                '{{WRAPPER}} .swiper-scrollbar' => 'background-color: {{VALUE}}',
            ],
        ]
    );

    $element->add_responsive_control(
        'scrollbar_spacing',
        [
            'label' => esc_html__('Spacing', 'dnetor'),
            'type' => Controls_Manager::SLIDER,
            'size_units' => ['px', 'em'],
            'selectors' => [
                '{{WRAPPER}} .swiper-container .swiper-scrollbar' => 'margin-top: {{SIZE}}{{UNIT}};',
            ],

        ]
    );

    $element->add_responsive_control(
        'scrollbar_width',
        [
            'label' => esc_html__('Width', 'dnetor'),
            'type' => Controls_Manager::SLIDER,
            'size_units' => ['px', 'em', '%'],
            'range' => [
                'px' => [
                    'min' => 1,
                    'max' => 200,
                ],
            ],
            'selectors' => [
                '{{WRAPPER}} .swiper-scrollbar' => 'width: {{SIZE}}{{UNIT}};',
            ],

        ]
    );

    $element->add_responsive_control(
        'scrollbar_height',
        [
            'label' => esc_html__('Height', 'dnetor'),
            'type' => Controls_Manager::SLIDER,
            'size_units' => ['px', 'em', '%'],
            'range' => [
                'px' => [
                    'min' => 1,
                    'max' => 200,
                ],
            ],
            'selectors' => [
                '{{WRAPPER}} .swiper-scrollbar' => 'height: {{SIZE}}{{UNIT}};',
            ],

        ]
    );

    $element->end_controls_section();
}

function register_style_navigation_section($element)
{

    $element->start_controls_section(
        'navigation_arrows_style',
        [
            'label'     => esc_html__('Navigation', 'dnetor'),
            'tab'       => Controls_Manager::TAB_STYLE,
            'conditions' => [
                'relation' => 'or',
                'terms' => [
                    [
                        'name' => 'navigation',
                        'operator' => '=',
                        'value' => 'true'
                    ],
                    [
                        'name' => 'navigation_tablet',
                        'operator' => '=',
                        'value' => 'true'
                    ],
                    [
                        'name' => 'navigation_mobile',
                        'operator' => '=',
                        'value' => 'true'
                    ],
                ]
            ]
        ]
    );


    $element->add_control(
        "navigation_type",
        [
            'label' => esc_html__('Type', 'dnetor'),
            'type' => Controls_Manager::SELECT,
            'default' => 'type1',
            'options' => [
                'type1' => esc_html__('Type 1', 'dnetor'),
                'type2' => esc_html__('Type 2', 'dnetor'),
            ],
        ]
    );

    $element->add_control(
        'navigation_alignment',
        [
            'label' => esc_html__('Position Vertical', 'dnetor'),
            'type' => Controls_Manager::CHOOSE,
            'options' => [
                'top' => [
                    'title' => esc_html__('Top', 'dnetor'),
                    'icon' => 'eicon-v-align-top',
                ],
                'center' => [
                    'title' => esc_html__('Middle', 'dnetor'),
                    'icon' => 'eicon-v-align-middle',
                ],
                'bottom' => [
                    'title' => esc_html__('Bottom', 'dnetor'),
                    'icon' => 'eicon-v-align-bottom',
                ],
            ],
            'default' => 'center',
            'condition' => [
                'navigation_type' => 'type1'
            ]
        ]
    );

    $element->add_control(
        'navigation_alignment_type2',
        [
            'label' => esc_html__('Position Vertical', 'dnetor'),
            'type' => Controls_Manager::CHOOSE,
            'options' => [
                'top' => [
                    'title' => esc_html__('Top', 'dnetor'),
                    'icon' => 'eicon-v-align-top',
                ],
                'bottom' => [
                    'title' => esc_html__('Bottom', 'dnetor'),
                    'icon' => 'eicon-v-align-bottom',
                ],
            ],
            'default' => 'center',
            'condition' => [
                'navigation_type' => 'type2'
            ]
        ]
    );

    $element->add_control(
        "navigation_position",
        [
            'label' => esc_html__('Position Horizontal', 'dnetor'),
            'type' => Controls_Manager::SELECT,
            'default' => 'outside',
            'options' => [
                'outside' => esc_html__('Outside', 'dnetor'),
                'inside' => esc_html__('Inside', 'dnetor'),
            ],
            'condition' => [
                "navigation_type" => "type1"
            ]
        ]
    );

    $element->add_responsive_control(
        'navigation_position_type2',
        [
            'label' => esc_html__('Position Horizontal', 'dnetor'),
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
                '{{WRAPPER}} .dnetor-swiper-navigation-wrap' => 'justify-content: {{VALUE}}',
            ],
            'condition' => [
                'navigation_type' => 'type2'
            ]
        ]
    );

    $element->add_responsive_control(
        'navigation_spacing',
        [
            'label' => esc_html__('Spacing Horizontal', 'dnetor'),
            'type' => Controls_Manager::SLIDER,
            'size_units' => ['%', 'px'],
            'range' => [
                'px' => [
                    'min' => 1,
                    'max' => 500,
                ],
                '%' => [
                    'min' => 1,
                    'max' => 100,
                ],
            ],
            'selectors' => [
                '{{WRAPPER}} .swiper-container' => '--navigation-spacing: {{SIZE}}{{UNIT}};',
            ],
            'condition' => [
                "navigation_type" => "type1"
            ]
        ]
    );

    $element->add_responsive_control(
        'navigation_spacing_vertical',
        [
            'label' => esc_html__('Spacing Vertical', 'dnetor'),
            'type' => Controls_Manager::SLIDER,
            'size_units' => ['%', 'px'],
            'range' => [
                'px' => [
                    'min' => 1,
                    'max' => 500,
                ],
                '%' => [
                    'min' => 1,
                    'max' => 100,
                ],
            ],
            'selectors' => [
                '{{WRAPPER}} .swiper-container' => '--navigation-spacing-vertical: {{SIZE}}{{UNIT}};',
                '{{WRAPPER}} .swiper-container' => '--navigation-spacing-type2-vertical: {{SIZE}}{{UNIT}};',
            ],
        ]
    );

    $element->add_responsive_control(
        'navigation_spacing_horizontal',
        [
            'label' => esc_html__('Spacing', 'dnetor'),
            'type' => Controls_Manager::SLIDER,
            'size_units' => ['%', 'px'],
            'range' => [
                'px' => [
                    'min' => 1,
                    'max' => 500,
                ],
                '%' => [
                    'min' => 1,
                    'max' => 100,
                ],
            ],
            'selectors' => [
                '{{WRAPPER}} .dnetor-swiper-navigation-wrap' => 'gap: {{SIZE}}{{UNIT}};',
                '{{WRAPPER}} .custom-navigation' => 'gap: {{SIZE}}{{UNIT}};',
            ],
            'condition' => [
                "navigation_type" => "type2"
            ]
        ]
    );

    $element->add_responsive_control(
        'navigation_width',
        [
            'label' => esc_html__('Width', 'dnetor'),
            'type' => Controls_Manager::SLIDER,
            'size_units' => ['px'],
            'range' => [
                'px' => [
                    'min' => 1,
                    'max' => 200,
                ],
            ],
            'selectors' => [
                '{{WRAPPER}} .custom-navigation' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
            ],
            'condition' => [
                "navigation_type" => "type1"
            ]
        ]
    );

    $element->add_responsive_control(
        'navigation_icon_size',
        [
            'label' => esc_html__('Size', 'dnetor'),
            'type' => Controls_Manager::SLIDER,
            'size_units' => ['px'],
            'range' => [
                'px' => [
                    'min' => 1,
                    'max' => 200,
                ],
            ],
            'selectors' => [
                '{{WRAPPER}} .custom-navigation svg' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
                '{{WRAPPER}} .custom-navigation' => 'font-size: {{SIZE}}{{UNIT}};',
            ],
        ]
    );

    $element->start_controls_tabs(
        'icon_tabs'
    );

    $element->start_controls_tab(
        'nav_tax_prev',
        [
            'label' => esc_html__('Previuos', 'dnetor'),
        ]
    );

    $element->add_control(
        'navigation_previuos_text',
        [
            'label' => esc_html__('Text', 'dnetor'),
            'type' => Controls_Manager::TEXT,
            'label_block' => true,
            'default' => esc_html__('Prev', 'dnetor'),
            'condition' => [
                "navigation_type" => "type2"
            ]
        ]
    );

    $element->add_control(
        'navigation_previuos_icon',
        [
            'label' => esc_html__('Icon', 'dnetor'),
            'type' => Controls_Manager::ICONS,
            'label_block' => true,
            'default' => [
                'value' => 'fas fa-chevron-left',
                'library' => 'fa-solid',
            ],
        ]
    );


    $element->end_controls_tab();

    $element->start_controls_tab(
        'nav_tab_next',
        [
            'label' => esc_html__('Next', 'dnetor'),
        ]
    );

    $element->add_control(
        'navigation_next_text',
        [
            'label' => esc_html__('Text', 'dnetor'),
            'type' => Controls_Manager::TEXT,
            'label_block' => true,
            'default' => esc_html__('Next', 'dnetor'),
            'condition' => [
                'navigation_type' => 'type2'
            ]
        ]
    );

    $element->add_control(
        'navigation_next_icon',
        [
            'label' => esc_html__('Icon', 'dnetor'),
            'type' => Controls_Manager::ICONS,
            'label_block' => true,
            'default' => [
                'value' =>  'fas fa-chevron-right',
                'library' => 'fa-solid',
            ],
        ]
    );


    $element->end_controls_tab();

    $element->end_controls_tabs();

    $element->start_controls_tabs(
        'arrows_tabs'
    );

    $element->start_controls_tab(
        'arrows_normal_tab',
        [
            'label' => esc_html__('Normal', 'dnetor'),
        ]
    );
    $element->add_control(
        'arrow_color',
        [
            'label'     => esc_html__('Color', 'dnetor'),
            'type'      => Controls_Manager::COLOR,
            'selectors' => [
                '{{WRAPPER}} .custom-navigation' => 'color: {{VALUE}} !important',
                '{{WRAPPER}} .custom-navigation svg' => 'fill: {{VALUE}} !important',
            ],
        ]
    );
    $element->add_control(
        'arrow_background',
        [
            'label'    => esc_html__('Background Color', 'dnetor'),
            'type'      => Controls_Manager::COLOR,
            'types'    => ['classic', 'gradient'],
            'selectors' => [
                '{{WRAPPER}} .custom-navigation' => 'background-color: {{VALUE}} !important',
            ],
            'condition' => [
                "navigation_type!" => "type2"
            ]
        ]
    );
    $element->add_group_control(
        Group_Control_Border::get_type(),
        [
            'name'     => 'arrow_border',
            'label'    => esc_html__('Border', 'dnetor'),
            'selector' => '{{WRAPPER}} .custom-navigation',
            'condition' => [
                "navigation_type!" => "type2"
            ]
        ]
    );
    $element->end_controls_tab();

    $element->start_controls_tab(
        'slider_arrows_hover_tab',
        [
            'label' => esc_html__('Hover', 'dnetor'),
        ]
    );
    $element->add_control(
        'arrow_hover_color',
        [
            'label'     => esc_html__('Color', 'dnetor'),
            'type'      => Controls_Manager::COLOR,
            'selectors' => [
                '{{WRAPPER}} .custom-navigation:hover' => 'color: {{VALUE}} !important',
                '{{WRAPPER}} .custom-navigation:hover svg' => 'fill: {{VALUE}} !important',
                '{{WRAPPER}} .dnetor-swiper-navigation-wrap:hover .swiper-navigation-dot' => 'background-color: {{VALUE}} !important',
            ],
        ]
    );
    $element->add_control(
        'arrow_background_hover',
        [
            'label'    => esc_html__('Background Color', 'dnetor'),
            'type'      => Controls_Manager::COLOR,
            'types'    => ['classic', 'gradient'],
            'selectors' => [
                '{{WRAPPER}} .custom-navigation:hover' => 'background-color: {{VALUE}}'
            ],
            'condition' => [
                "navigation_type!" => "type2"
            ]
        ]
    );
    $element->add_group_control(
        Group_Control_Border::get_type(),
        [
            'name'     => 'arrow_border_hover',
            'label'    => esc_html__('Border', 'dnetor'),
            'selector' => '{{WRAPPER}} .custom-navigation:hover',
            'condition' => [
                "navigation_type!" => "type2"
            ]
        ]
    );

    $element->end_controls_tab();

    $element->end_controls_tabs();

    $element->end_controls_section();
}

function register_style_pagination_section($element)
{
    $element->start_controls_section(
        'pagination_style',
        [
            'label'      => esc_html__('Pagination', 'dnetor'),
            'tab'        => Controls_Manager::TAB_STYLE,
            'conditions' => [
                'relation' => 'or',
                'terms' => [
                    [
                        'name' => 'pagination',
                        'operator' => '=',
                        'value' => 'true'
                    ],
                    [
                        'name' => 'pagination_tablet',
                        'operator' => '=',
                        'value' => 'true'
                    ],
                    [
                        'name' => 'pagination_mobile',
                        'operator' => '=',
                        'value' => 'true'
                    ],
                ]
            ]
        ]
    );

    $element->add_control(
        "pagination_view",
        [
            'label' => esc_html__('View', 'dnetor'),
            'type' => Controls_Manager::SELECT,
            'default' => 'bullet',
            'options' => [
                'bullet' => esc_html__('Bullet', 'dnetor'),
                'number' => esc_html__('Number', 'dnetor'),
            ],
        ]
    );

    $element->add_control(
        "pagination_direction",
        [
            'label' => esc_html__('Direction', 'dnetor'),
            'type' => Controls_Manager::SELECT,
            'default' => 'horizontal',
            'options' => [
                'horizontal' => esc_html__('Horizontal', 'dnetor'),
                'vertical' => esc_html__('Vertical', 'dnetor'),
            ],
        ]
    );

    $element->add_control(
        "pagination_position",
        [
            'label' => esc_html__('Position', 'dnetor'),
            'type' => Controls_Manager::SELECT,
            'default' => 'outside',
            'options' => [
                'outside' => esc_html__('Outside', 'dnetor'),
                'inside' => esc_html__('Inside', 'dnetor'),
            ],
            'condition' => [
                'pagination_direction!' => 'vertical'
            ]
        ]
    );

    $element->add_responsive_control(
        'pagination_vertical_align',
        [
            'label' => esc_html__('Align', 'dnetor'),
            'type' => Controls_Manager::CHOOSE,
            'options' => dnetor_get_vertical(),
            'selectors_dictionary' => [
                'left' => 'flex-start',
                'center' => 'center',
                'right' => 'flex-end',
            ],
            'selectors' => [
                '{{WRAPPER}} .swiper-pagination' => 'justify-content: {{VALUE}} !important;',
            ],
            'default' => 'center',
            'condition' => [
                'pagination_direction' => 'vertical'
            ]
        ]
    );

    $element->add_responsive_control(
        'pagination_align',
        [
            'label' => esc_html__('Align', 'dnetor'),
            'type' => Controls_Manager::CHOOSE,
            'options' => dnetor_get_alignment(),
            'selectors' => [
                '{{WRAPPER}} .swiper-pagination' => 'justify-content: {{VALUE}} !important;',
            ],
            'default' => 'center',
            'condition' => [
                'pagination_direction!' => 'vertical'
            ]
        ]
    );

    $element->add_responsive_control(
        'pagination_text_align',
        [
            'label' => esc_html__('Text Align', 'dnetor'),
            'type' => Controls_Manager::CHOOSE,
            'options' => dnetor_get_text_align(),
            'selectors' => [
                '{{WRAPPER}} .swiper-pagination' => 'text-align: {{VALUE}} !important;',
            ],
            'default' => 'center',
            'condition' => [
                'pagination_view!' => 'bullet'
            ]
        ]
    );

    $element->add_responsive_control(
        'pagination_spacing_vertical',
        [
            'label' => esc_html__('Pagination Spacing', 'dnetor'),
            'type' => Controls_Manager::SLIDER,
            'size_units' => ['px', '%'],
            'range' => [
                'px' => [
                    'min' => 1,
                    'max' => 200,
                ],
            ],
            'selectors' => [
                '{{WRAPPER}} .swiper-container' => '--pagination-spacing: {{SIZE}}{{UNIT}};',
            ],
            'condition' => [
                'pagination_direction!' => 'vertical'
            ]
        ]
    );

    $element->add_responsive_control(
        'pagination_vertical_spacing',
        [
            'label' => esc_html__('Pagination Spacing', 'dnetor'),
            'type' => Controls_Manager::SLIDER,
            'size_units' => ['px', '%'],
            'range' => [
                'px' => [
                    'min' => 1,
                    'max' => 1000,
                ],
            ],
            'selectors' => [
                '{{WRAPPER}} .swiper-pagination' => 'left: {{SIZE}}{{UNIT}};',
            ],
            'condition' => [
                'pagination_direction' => 'vertical'
            ]
        ]
    );

    $element->add_responsive_control(
        'dot_spacing',
        [
            'label' => esc_html__('Dot Spacing', 'dnetor'),
            'type' => Controls_Manager::SLIDER,
            'size_units' => ['px', '%'],
            'range' => [
                'px' => [
                    'min' => 1,
                    'max' => 100,
                ],
            ],
            'selectors' => [
                '{{WRAPPER}} .dnetor-swiper-pagination-horizontal .swiper-pagination-bullet + .swiper-pagination-bullet' => 'margin-left: {{SIZE}}{{UNIT}} !important;',
                '{{WRAPPER}} .dnetor-swiper-pagination-vertical .swiper-pagination-bullet + .swiper-pagination-bullet' => 'margin-top: {{SIZE}}{{UNIT}} !important;',
            ],
        ]
    );

    $element->add_control('pagination_underline_show', [
        'label' => esc_html__('Underline', 'dnetor'),
        'type' => Controls_Manager::SWITCHER,
        'label_on' => esc_html__('Yes', 'dnetor'),
        'label_off' => esc_html__('No', 'dnetor'),
        'return_value' => 'yes',
        'condition' => [
            'pagination_view' => 'number'
        ]
    ]);

    $element->add_responsive_control(
        'pagination_underline_width',
        [
            'label' => esc_html__('Underline Width', 'dnetor'),
            'type' => Controls_Manager::SLIDER,
            'size_units' => ['px'],
            'range' => [
                'px' => [
                    'min' => 1,
                    'max' => 200,
                ],
            ],
            'selectors' => [
                '{{WRAPPER}} .swiper-pagination-bullet' => 'border-width: {{SIZE}}{{UNIT}} !important;',
            ],
            'condition' => [
                'pagination_underline_show' => 'yes'
            ]
        ]
    );

    $element->start_controls_tabs('dot_styles');

    $element->start_controls_tab('dot_normal', [
        'label' => esc_html__('Normal', 'dnetor'),
    ]);

    $element->add_responsive_control('bullet_width', [
        'label' => esc_html__('Width', 'dnetor'),
        'type' => Controls_Manager::SLIDER,
        'size_units' => ['px'],
        'range' => [
            'px' => [
                'min' => 1,
                'max' => 200,
            ],
        ],
        'selectors' => [
            '{{WRAPPER}} .swiper-pagination-bullet' => 'width: {{SIZE}}{{UNIT}} !important;',
        ],
    ]);

    $element->add_responsive_control('bullet_height', [
        'label' => esc_html__('Height', 'dnetor'),
        'type' => Controls_Manager::SLIDER,
        'size_units' => ['px'],
        'range' => [
            'px' => [
                'min' => 1,
                'max' => 100,
            ],
        ],
        'selectors' => [
            '{{WRAPPER}} .swiper-pagination-bullet' => 'height: {{SIZE}}{{UNIT}} !important;',
        ],
    ]);


    $element->add_control(
        'bullet_border_radius',
        [
            'label' => esc_html__('Border Radius', 'dnetor'),
            'type' => Controls_Manager::DIMENSIONS,
            'size_units' => ['px', '%'],
            'selectors' => [
                '{{WRAPPER}} .swiper-pagination-bullet' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
            ],
        ]
    );

    $element->add_control(
        'bullet_color',
        [
            'label'     => esc_html__('Color', 'dnetor'),
            'type'      => Controls_Manager::COLOR,
            'selectors' => [
                '{{WRAPPER}} .swiper-pagination-bullet' => 'background-color: {{VALUE}}; color: {{VALUE}}',
            ],
        ]
    );

    $element->add_control(
        'underline_border_color',
        [
            'label'     => esc_html__('Underline Color', 'dnetor'),
            'type'      => Controls_Manager::COLOR,
            'selectors' => [
                '{{WRAPPER}} .swiper-pagination-bullet' => 'border-color: {{VALUE}} !important',
            ],
            'condition' => [
                'pagination_underline_show' => 'yes'
            ]
        ]
    );


    $element->end_controls_tab();

    $element->start_controls_tab('dot_active', [
        'label' => esc_html__('Active', 'dnetor'),
    ]);

    $element->add_responsive_control('bullet_active_width', [
        'label' => esc_html__('Width', 'dnetor'),
        'type' => Controls_Manager::SLIDER,
        'size_units' => ['px'],
        'range' => [
            'px' => [
                'min' => 1,
                'max' => 200,
            ],
        ],
        'selectors' => [
            '{{WRAPPER}} .swiper-pagination-bullet-active' => 'width: {{SIZE}}{{UNIT}} !important;',
        ],
    ]);

    $element->add_responsive_control('bullet_active_height', [
        'label' => esc_html__('Height', 'dnetor'),
        'type' => Controls_Manager::SLIDER,
        'size_units' => ['px'],
        'range' => [
            'px' => [
                'min' => 1,
                'max' => 100,
            ],
        ],
        'selectors' => [
            '{{WRAPPER}} .swiper-pagination-bullet-active' => 'height: {{SIZE}}{{UNIT}} !important;',
        ],
    ]);

    $element->add_control(
        'bullet_active_border_radius',
        [
            'label' => esc_html__('Border Radius', 'dnetor'),
            'type' => Controls_Manager::DIMENSIONS,
            'size_units' => ['px', '%'],
            'selectors' => [
                '{{WRAPPER}} .swiper-pagination-bullet-active' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
            ],
        ]
    );

    $element->add_control(
        'bullet_active_color',
        [
            'label'     => esc_html__('Color', 'dnetor'),
            'type'      => Controls_Manager::COLOR,
            'selectors' => [
                '{{WRAPPER}} .swiper-pagination-bullet-active' => 'background-color: {{VALUE}}; color: {{VALUE}};',
            ],
        ]
    );

    $element->add_control(
        'underline_active_border_color',
        [
            'label'     => esc_html__('Underline Color', 'dnetor'),
            'type'      => Controls_Manager::COLOR,
            'selectors' => [
                '{{WRAPPER}} .swiper-pagination-bullet-active' => 'border-color: {{VALUE}} !important',
            ],
            'condition' => [
                'pagination_underline_show' => 'yes'
            ]
        ]
    );

    $element->end_controls_tab();
    $element->end_controls_tabs();

    $element->end_controls_section();
}


function get_slider_responsive_settings($settings)
{
    $pagination = $pagination_tablet = $pagination_mobile = $navigation = $navigation_tablet = $navigation_mobile = $slide_per_view = $slide_per_view_tablet = $slide_per_view_mobile = $space_between = $space_between_tablet = $space_between_mobile = $scrollbar = $scrollbar_tablet = $scrollbar_mobile = '';
    extract($settings);

    if (empty($slide_per_view)) {
        $slide_per_view = 1;
    }

    if (empty($space_between)) {
        $space_between = 0;
    }

    $pagination_tablet = $pagination_tablet == '' ? $pagination : $pagination_tablet;
    $pagination_mobile = $pagination_mobile == '' ? $pagination_tablet : $pagination_mobile;

    $navigation_tablet = $navigation_tablet == '' ? $navigation : $navigation_tablet;
    $navigation_mobile = $navigation_mobile == '' ? $navigation_tablet : $navigation_mobile;

    $slide_per_view_tablet = $slide_per_view_tablet == '' ?  $slide_per_view : $slide_per_view_tablet;
    $slide_per_view_mobile = $slide_per_view_mobile == '' ?  $slide_per_view_tablet : $slide_per_view_mobile;

    $space_between_tablet = $space_between_tablet == '' ? $space_between : $space_between_tablet;
    $space_between_mobile = $space_between_mobile == '' ? $space_between_tablet : $space_between_mobile;

    $scrollbar_tablet = $scrollbar_tablet == '' ? $scrollbar : $scrollbar_tablet;
    $scrollbar_mobile = $scrollbar_mobile == '' ? $scrollbar_tablet : $scrollbar_mobile;

    return [
        "scrollbar" => $scrollbar == "true",
        "scrollbar_tablet" => $scrollbar_tablet == "true",
        "scrollbar_mobile" => $scrollbar_mobile == "true",
        "pagination" => $pagination == "true",
        "pagination_tablet" => $pagination_tablet == "true",
        "pagination_mobile" => $pagination_mobile == "true",
        "navigation" => $navigation == "true",
        "navigation_tablet" => $navigation_tablet == "true",
        "navigation_mobile" => $navigation_mobile == "true",
        "slide_per_view" => intval($slide_per_view),
        "slide_per_view_tablet" => intval($slide_per_view_tablet),
        "slide_per_view_mobile" => intval($slide_per_view_mobile),
        "space_between" => intval($space_between),
        "space_between_tablet" => intval($space_between_tablet),
        "space_between_mobile" => intval($space_between_mobile),
    ];
}

/**
 * render swiper atributes
 */
function config_swiper_attributes($settings)
{
    $responsive_settings = get_slider_responsive_settings($settings);
    $result = [
        "centered_slides" => $settings['centered_slides'] ?? false,
        "loop" => $settings['loop'] ?? true,
        "autoplay" => false,
        "autoplay_delay" => 3000,
        "effect" => "",
        "coverflow_type" => "coverflow_type_1",
        "creative_type" => "1",
        "coverflow_stretch" => isset($settings['coverflow_stretch'])  ? $settings['coverflow_stretch'] : 150,
        "coverflow_depth" =>  isset($settings['coverflow_depth'])  ? $settings['coverflow_depth'] :  150,
        "pagination_view" => isset($settings['pagination_view']) && $settings['pagination_view'] == "number" ? "number" : "bullet",
    ];

    $result = array_merge($result, $responsive_settings);

    if (!empty($settings['effect']) && $settings['effect'] != 'default') {
        $result['effect'] = $settings['effect'];

        if ($settings['effect'] == 'coverflow') {
            $result['centered_slides'] = true;
        }
    }

    if (!empty($settings['autoplay'])) {
        $result['autoplay'] = true;
        $result['autoplay_delay'] = 3000;
        if (!empty($settings['autoplay_delay']) && $settings['autoplay_delay'] > 0) {
            $result['autoplay_delay'] = $settings['autoplay_delay'];
        }
    }

    if (!empty($settings['creative_type'])) {
        $result['creative_type'] = $settings['creative_type'];
    }

    return $result;
}


function render_swiper_class($settings, $current_class)
{
    if (!empty($settings['highlight_center']) && $settings['highlight_center'] == 'yes') {
        array_push($current_class, 'dnetor-swiper-highlight-center');
    }

    if (!empty($settings['navigation_alignment'])) {
        array_push($current_class, 'dnetor-swiper-navigation-alignment-' . $settings['navigation_alignment']);
    }

    if (!empty($settings['navigation_alignment_type2'])) {
        array_push($current_class, 'dnetor-swiper-navigation-alignment-' . $settings['navigation_alignment_type2']);
    }

    if (!empty($settings['navigation_type'])) {
        array_push($current_class, "dnetor-swiper-navigation-" . $settings['navigation_type']);
    } else {
        array_push($current_class, "dnetor-swiper-navigation-type1");
    }

    if (!empty($settings['navigation_position'])) {
        array_push($current_class, 'dnetor-swiper-navigation-' . $settings['navigation_position']);
    }

    if (!empty($settings['pagination_position'])) {
        array_push($current_class, 'dnetor-swiper-pagination-' . $settings['pagination_position']);
    }

    if (!empty($settings['pagination_direction'])) {
        array_push($current_class, 'dnetor-swiper-pagination-' . $settings['pagination_direction']);
    } else {
        array_push($current_class, 'dnetor-swiper-pagination-horizontal');
    }

    if (!empty($settings['pagination_view'])) {
        array_push($current_class, 'dnetor-swiper-pagination-' . $settings['pagination_view']);
    } else {
        array_push($current_class, 'dnetor-swiper-pagination-bullet');
    }

    if (!empty($settings['pagination_underline_show']) && $settings['pagination_underline_show'] == 'yes') {
        array_push($current_class, 'dnetor-swiper-pagination-underline');
    }

    $responsive = get_slider_responsive_settings($settings);

    if (empty($responsive['scrollbar'])) {
        array_push($current_class, 'dn-hide-scrollbar');
    }
    if (empty($responsive['scrollbar_tablet'])) {
        array_push($current_class, 'dn-hide-scrollbar-tablet');
    }
    if (empty($responsive['scrollbar_mobile'])) {
        array_push($current_class, 'dn-hide-scrollbar-mobile');
    }

    if (empty($responsive['pagination'])) {
        array_push($current_class, 'dn-hide-pagination');
    }
    if (empty($responsive['pagination_tablet'])) {
        array_push($current_class, 'dn-hide-pagination-tablet');
    }
    if (empty($responsive['pagination_mobile'])) {
        array_push($current_class, 'dn-hide-pagination-mobile');
    }

    if (empty($responsive['navigation'])) {
        array_push($current_class, 'dn-hide-navigation');
    }
    if (empty($responsive['navigation_tablet'])) {
        array_push($current_class, 'dn-hide-navigation-tablet');
    }
    if (empty($responsive['navigation_mobile'])) {
        array_push($current_class, 'dn-hide-navigation-mobile');
    }

    return $current_class;
}


function infinite_slider_control($element, $condition = [])
{
    $element->add_control('transition_type', [
        'label' => esc_html__('Transition Type', 'dnetor'),
        'type' => Controls_Manager::SELECT,
        'options' => [
            'right_to_left' => esc_html__('Right To Left', 'dnetor'),
            'left_to_right' => esc_html__('Left To Right', 'dnetor'),
        ],
        'default' => 'right_to_left',
        'condition' => $condition
    ]);

    $element->add_control(
        'transition_duration',
        [
            'label' => esc_html__('Duration(s)', 'dnetor'),
            'type'  => Controls_Manager::NUMBER,
            'min'   => 5,
            'max'   => 100,
            'step'  => 1,
            'selectors' => [
                '{{WRAPPER}} .slider-wrapper' => '--animation-duration: {{VALUE}};',
            ],
            'condition' => $condition
        ]
    );

    $element->add_control(
        'blur_effect',
        [
            'label' => esc_html__('Blur Effect', 'dnetor'),
            'type' => Controls_Manager::SWITCHER,
            'label_on' => esc_html__('Yes', 'dnetor'),
            'label_off' => esc_html__('No', 'dnetor'),
            'return_value' => 'true',
            'default' => '',
            'condition' => $condition
        ]
    );

    $element->add_control(
        'separator_icon',
        [
            'label' => esc_html__('Separator Icon', 'dnetor'),
            'type' => Controls_Manager::ICONS,
            'condition' => $condition
        ]
    );
}


function infinite_slider_style($element, $condition = [])
{
    $element->start_controls_section(
        'section_slider_style',
        [
            'label' => esc_html__('Slider', 'dnetor'),
            'tab'   => Controls_Manager::TAB_STYLE,
            'condition' => $condition
        ]
    );

    $element->add_responsive_control(
        'slide_blur_width',
        [
            'label' => esc_html__('Blur Effect Width', 'dnetor'),
            'type' => Controls_Manager::SLIDER,
            'range' => [
                'px' => [
                    'min' => 0,
                    'max' => 1000,
                ],
            ],
            'selectors' => [
                '{{WRAPPER}} .slider-wrapper:before' => 'width: {{SIZE}}{{UNIT}};',
                '{{WRAPPER}} .slider-wrapper:after' => 'width: {{SIZE}}{{UNIT}};'
            ],
            'condition' => [
                'blur_effect' => 'true'
            ]
        ]
    );

    $element->add_control(
        'blur_effect_color',
        [
            'label' => esc_html__('Blur Effect Color', 'dnetor'),
            'type' => Controls_Manager::COLOR,
            'selectors' => [
                '{{WRAPPER}} .slider-wrapper' => '--blur_effect_color: {{VALUE}};',
            ],
            'condition' => [
                'blur_effect' => 'true'
            ]
        ]
    );

    $element->add_responsive_control(
        'slide_item_spacing',
        [
            'label' => esc_html__('Spacing', 'dnetor'),
            'type' => Controls_Manager::SLIDER,
            'range' => [
                'px' => [
                    'min' => 0,
                    'max' => 500,
                ],
            ],
            'selectors' => [
                '{{WRAPPER}} .slider-item' => 'margin-right: {{SIZE}}{{UNIT}};'
            ],
        ]
    );

    $element->add_control(
        'slide_background',
        [
            'label' => esc_html__('Background Color', 'dnetor'),
            'type' => Controls_Manager::COLOR,
            'selectors' => [
                '{{WRAPPER}} .slider-item-wrap' => 'background-color: {{VALUE}};',
            ],
        ]
    );

    $element->add_group_control(
        Group_Control_Box_Shadow::get_type(),
        [
            'name'     => 'slide_item_border_shadow',
            'label'    => esc_html__('Box Shadow', 'dnetor'),
            'selector' => '{{WRAPPER}} .slider-item-wrap',
        ]
    );

    $element->add_group_control(
        Group_Control_Border::get_type(),
        [
            'name'      => 'slide_border',
            'label'     => esc_html__('Border', 'dnetor'),
            'selector'  => '{{WRAPPER}} .slider-item-wrap',
        ]
    );

    $element->add_responsive_control(
        'slide_border_radius',
        [
            'label'      => esc_html__('Border Radius', 'dnetor'),
            'type'       => Controls_Manager::DIMENSIONS,
            'size_units' => ['px', '%'],
            'selectors'  => [
                '{{WRAPPER}} .slider-item-wrap' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
            ],
            'separator' => 'before',
        ]
    );

    $element->add_control(
        'slide_padding',
        [
            'label' => esc_html__('Padding', 'dnetor'),
            'type' => Controls_Manager::DIMENSIONS,
            'size_units' => ['px', '%'],
            'selectors' => [
                '{{WRAPPER}} .slider-item-wrap' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
            ],
        ]
    );

    $element->add_control(
        'slide_margin',
        [
            'label' => esc_html__('Margin', 'dnetor'),
            'type' => Controls_Manager::DIMENSIONS,
            'size_units' => ['px', '%'],
            'selectors' => [
                '{{WRAPPER}} .slider-item' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
            ],
        ]
    );

    $element->end_controls_section();
}

function section_separator_icon_style($element, $condition = [])
{
    $element->start_controls_section(
        'section_separator_icon_style',
        [
            'label' => esc_html__('Separator Icon', 'dnetor'),
            'tab'   => Controls_Manager::TAB_STYLE,
            'condition' => [
                'separator_icon[value]!' => '',
            ]
        ]
    );

    $element->add_control(
        'icon_size',
        [
            'label' => esc_html__('Icon Size', 'dnetor'),
            'type' => Controls_Manager::SLIDER,
            'range' => [
                'px' => [
                    'max' => 100,
                ],
            ],
            'selectors' => [
                '{{WRAPPER}} .slider-separator-icon' => 'font-size: {{SIZE}}{{UNIT}};',
                '{{WRAPPER}} .slider-separator-icon svg' => 'width: {{SIZE}}{{UNIT}};',
            ],
            'condition' => [
                'separator_icon[value]!' => '',
            ]
        ]
    );

    $element->add_control(
        'icon_color',
        [
            'label'     => esc_html__('Icon Color', 'dnetor'),
            'type'      => Controls_Manager::COLOR,
            'selectors' => [
                '{{WRAPPER}} .slider-separator-icon' => 'color: {{VALUE}};',
                '{{WRAPPER}} .slider-separator-icon svg' => 'fill: {{VALUE}};',
            ],
            'condition' => [
                'separator_icon[value]!' => '',
            ]
        ]
    );

    $element->end_controls_section();
}

/**
 * render swiper atributes
 */
function config_advanced_swiper_testimonial()
{
    $result = [
        "pagination" => false,
        "pagination_mobile" => false,
        "pagination_tablet" => false,
        "navigation" => false,
        "navigation_mobile" => false,
        "navigation_tablet" => false,
        "centered_slides" => true,
        "scrollbar" => false,
        "loop" => true,
        "space_between" => 0,
        "slide_per_view" => 1,
        "autoplay" => false,
        "autoplay_delay" => 3000,
        "effect" => "",
    ];

    return $result;
}
