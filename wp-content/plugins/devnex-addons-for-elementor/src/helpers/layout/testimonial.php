<?php
if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

use Elementor\Controls_Manager;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Image_Size;
use Elementor\Repeater;
use Elementor\Utils;
use Elementor\Group_Control_Background;

function register_testimonial_content_style($element)
{
    $element->start_controls_section(
        'section_content_style',
        [
            'label' => esc_html__('Content', 'dnetor'),
            'tab' => Controls_Manager::TAB_STYLE,
        ]
    );

    $element->add_control(
        'client_say_text_color',
        [
            'label' => esc_html__('Text Color', 'dnetor'),
            'type' => Controls_Manager::COLOR,
            'default' => '',
            'selectors' => [
                '{{WRAPPER}} .dnetor-testimonial-client-say' => 'color: {{VALUE}};',
            ],
        ]
    );

    $element->add_group_control(
        Group_Control_Typography::get_type(),
        [
            'name' => 'client_say_typography',
            'selector' => '{{WRAPPER}} .dnetor-testimonial-client-say',
        ]
    );

    $element->add_responsive_control(
        'client_say_margin',
        [
            'label' => esc_html__('Margin', 'dnetor'),
            'type' => Controls_Manager::DIMENSIONS,
            'size_units' => ['px', '%', 'em'],
            'selectors' => [
                '{{WRAPPER}} .dnetor-testimonial-content' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
            ],
        ]
    );

    $element->add_responsive_control(
        'client_say_padding',
        [
            'label' => esc_html__('Padding', 'dnetor'),
            'type' => Controls_Manager::DIMENSIONS,
            'size_units' => ['px', '%', 'em'],
            'selectors' => [
                '{{WRAPPER}} .dnetor-testimonial-content' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
            ],
        ]
    );

    $element->end_controls_section();
}

function register_testimonial_image_style($element)
{
    $element->start_controls_section('section_style_image', [
        'label' => esc_html__('Avatar', 'dnetor'),
        'tab' => Controls_Manager::TAB_STYLE,
    ]);

    $element->add_control(
        'testimonial_image_background',
        [
            'label' => esc_html__('Background Color', 'dnetor'),
            'type' => Controls_Manager::COLOR,
            'selectors' => [
                '{{WRAPPER}} .dnetor-testimonial-avatar' => 'background-color: {{VALUE}};',
            ],
            'condition' => [
                "layout" => "layout-01"
            ]
        ]
    );

    $element->add_responsive_control('testimonial_image_width', [
        'label' => esc_html__('Width', 'dnetor'),
        'type' => Controls_Manager::SLIDER,
        'size_units' => ['px'],
        'range' => [
            'px' => [
                'min' => 1,
                'max' => 1000,
            ],
        ],
        'selectors' => [
            '{{WRAPPER}} .dnetor-testimonial-avatar img' => 'width: {{SIZE}}{{UNIT}};',
        ],
    ]);

    $element->add_responsive_control('testimonial_image_height', [
        'label' => esc_html__('Height', 'dnetor'),
        'type' => Controls_Manager::SLIDER,
        'size_units' => ['px'],
        'range' => [
            'px' => [
                'min' => 1,
                'max' => 1000,
            ],
        ],
        'selectors' => [
            '{{WRAPPER}} .dnetor-testimonial-avatar img' => 'height: {{SIZE}}{{UNIT}};',
        ],
    ]);

    $element->add_group_control(
        Group_Control_Border::get_type(),
        [
            'name' => 'image_border_type',
            'label' => esc_html__('Border Type', 'dnetor'),
            'selector' => '{{WRAPPER}} .dnetor-testimonial-avatar img',
            'separator' => 'before',
        ]
    );

    $element->add_responsive_control(
        'image_border_radius',
        [
            'label' => esc_html__('Border Radius', 'dnetor'),
            'type' => Controls_Manager::DIMENSIONS,
            'size_units' => ['px', '%', 'em'],
            'selectors' => [
                '{{WRAPPER}} .dnetor-testimonial-avatar img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
            ],
        ]
    );

    $element->add_responsive_control(
        'image_margin',
        [
            'label' => esc_html__('Margin', 'dnetor'),
            'type' => Controls_Manager::DIMENSIONS,
            'size_units' => ['px', 'em'],
            'selectors' => [
                '{{WRAPPER}} .dnetor-testimonial-avatar' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
            ],
        ]
    );

    $element->end_controls_section();
}


function register_testimonial_name_style($element)
{
    $element->start_controls_section(
        'section_style_name',
        [
            'label' => esc_html__('Name', 'dnetor'),
            'tab' => Controls_Manager::TAB_STYLE,
        ]
    );

    $element->add_control(
        'name_text_color',
        [
            'label' => esc_html__('Text Color', 'dnetor'),
            'type' => Controls_Manager::COLOR,
            'default' => '',
            'selectors' => [
                '{{WRAPPER}} .dnetor-testimonial-author-name' => 'color: {{VALUE}};',
            ],
        ]
    );

    $element->add_group_control(
        Group_Control_Typography::get_type(),
        [
            'name' => 'name_typography',
            'selector' => '{{WRAPPER}} .dnetor-testimonial-author-name',
        ]
    );

    $element->add_responsive_control(
        'name_margin',
        [
            'label' => esc_html__('Margin', 'dnetor'),
            'type' => Controls_Manager::DIMENSIONS,
            'size_units' => ['px', '%', 'em'],
            'selectors' => [
                '{{WRAPPER}} .dnetor-testimonial-author-name' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
            ],
        ]
    );

    $element->end_controls_section();
}

function register_testimonial_position_style($element)
{
    $element->start_controls_section('section_style_position', [
        'label' => esc_html__('Position', 'dnetor'),
        'tab' => Controls_Manager::TAB_STYLE,
    ]);

    $element->add_control(
        'job_text_color',
        [
            'label' => esc_html__('Text color', 'dnetor'),
            'type' => Controls_Manager::COLOR,
            'default' => '',
            'selectors' => [
                '{{WRAPPER}} .dnetor-testimonial-author-job' => 'color: {{VALUE}};',
            ],
        ]
    );

    $element->add_group_control(
        Group_Control_Typography::get_type(),
        [
            'name' => 'job_typography',
            'selector' => '{{WRAPPER}} .dnetor-testimonial-author-job',
        ]
    );

    $element->add_responsive_control(
        'job_margin',
        [
            'label' => esc_html__('Margin', 'dnetor'),
            'type' => Controls_Manager::DIMENSIONS,
            'size_units' => ['px', '%', 'em'],
            'selectors' => [
                '{{WRAPPER}} .dnetor-testimonial-author-job' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
            ],
        ]
    );

    $element->end_controls_section();
}

function register_testimonial_rating_style($element)
{
    $element->start_controls_section('section_style_rating', [
        'label' => esc_html__('Rating', 'dnetor'),
        'tab' => Controls_Manager::TAB_STYLE,
    ]);

    $element->add_control(
        'rating_color',
        [
            'label' => esc_html__('Rating Color', 'dnetor'),
            'type' => Controls_Manager::COLOR,
            'default' => '',
            'selectors' => [
                '{{WRAPPER}} .dnetor-testimonial-rating' => 'color: {{VALUE}};',
            ]
        ]
    );

    $element->add_control(
        'rating_size',
        [
            'label' => esc_html__('Rating Size', 'dnetor'),
            'type' => Controls_Manager::SLIDER,
            'size_units' => ['px'],
            'range' => [
                'px' => [
                    'min' => 1,
                    'max' => 100,
                ],
            ],
            'selectors' => [
                '{{WRAPPER}} .dnetor-testimonial-rating' => 'font-size: {{SIZE}}{{UNIT}} !important;',
            ]
        ]
    );

    $element->add_responsive_control(
        'rating_margin',
        [
            'label' => esc_html__('Margin', 'dnetor'),
            'type' => Controls_Manager::DIMENSIONS,
            'size_units' => ['px', '%'],
            'selectors' => [
                '{{WRAPPER}} .dnetor-testimonial-rating' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
            ],
        ]
    );

    $element->end_controls_section();
}

function register_testimonial_quote_style($element, $condition = '')
{
    $element->start_controls_section('section_style_quote', [
        'label' => esc_html__('Quote', 'dnetor'),
        'tab' => Controls_Manager::TAB_STYLE,
        'condition' => $condition,
    ]);

    $element->add_responsive_control('testimonial_quote_width', [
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
            '{{WRAPPER}} .dnetor-testimonial-quote img' => 'width: {{SIZE}}{{UNIT}};',
        ],
    ]);

    $element->add_responsive_control('testimonial_quote_height', [
        'label' => esc_html__('Height', 'dnetor'),
        'type' => Controls_Manager::SLIDER,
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
            '{{WRAPPER}} .dnetor-testimonial-quote img' => 'height: {{SIZE}}{{UNIT}};',
        ],
    ]);

    $element->add_responsive_control(
        'testimonial_quote_radius',
        [
            'label' => esc_html__('Border Radius', 'dnetor'),
            'type' => Controls_Manager::DIMENSIONS,
            'size_units' => ['px', '%'],
            'selectors' => [
                '{{WRAPPER}} .dnetor-testimonial-quote img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
            ],
        ]
    );

    $element->add_responsive_control(
        'testimonial_quote_margin',
        [
            'label' => esc_html__('Margin', 'dnetor'),
            'type' => Controls_Manager::DIMENSIONS,
            'size_units' => ['px', '%'],
            'selectors' => [
                '{{WRAPPER}} .dnetor-testimonial-quote' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
            ],
        ]
    );

    $element->end_controls_section();
}
