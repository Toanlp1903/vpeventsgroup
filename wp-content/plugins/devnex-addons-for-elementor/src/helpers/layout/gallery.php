<?php
if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

use Elementor\Controls_Manager;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Image_Size;
use Elementor\Group_Control_Text_Shadow;

function register_gallery_content($element)
{
    $element->start_controls_section(
        'section_content',
        [
            'label' => esc_html__('Content', 'dnetor')
        ]
    );

    $element->add_control(
        'gallery',
        [
            'label' => esc_html__('Add Images', 'dnetor'),
            'type' => Controls_Manager::GALLERY,
            'show_label' => false,
            'dynamic' => [
                'active' => true,
            ],
        ]
    );

    $element->add_group_control(
        Group_Control_Image_Size::get_type(),
        [
            'name' => 'thumbnail',
            'default'   => 'full',
            'separator' => 'none',
        ]
    );

    $element->add_control(
        'gallery_lightbox',
        [
            'label' => esc_html__('Lightbox', 'dnetor'),
            'type' => Controls_Manager::SELECT,
            'default' => 'yes',
            'options' => [
                'yes' => esc_html__('Yes', 'dnetor'),
                'no' => esc_html__('No', 'dnetor'),
            ],
        ]
    );

    $element->add_control(
        'hover_effect',
        [
            'label'   => esc_html__('Hover Effect', 'dnetor'),
            'type'    => Controls_Manager::SELECT,
            'default' => '',
            'options' => dnetor_get_image_effect(),
        ]
    );

    $element->add_responsive_control(
        'gallery_columns',
        [
            'label'           => esc_html__('Columns', 'dnetor'),
            'type'            => Controls_Manager::SELECT,
            'default' => '4',
            'tablet_default'  => '3',
            'mobile_default'  => '2',
            'options'         => [
                ''   => esc_html__('Auto', 'dnetor'),
                '1'  => esc_html__('1', 'dnetor'),
                '2'  => esc_html__('2', 'dnetor'),
                '3'  => esc_html__('3', 'dnetor'),
                '4'  => esc_html__('4', 'dnetor'),
                '5'  => esc_html__('5', 'dnetor'),
                '6'  => esc_html__('6', 'dnetor'),
                '12' => esc_html__('12', 'dnetor'),
            ],
        ]
    );

    $element->add_responsive_control('gallery_column_gutter', [
        'label'     => esc_html__('Column Spacing', 'dnetor'),
        'type'      => Controls_Manager::NUMBER,
        'min'       => 0,
        'max'       => 200,
        'step'      => 1,
        'default'   => 10,
        'selectors'  => [
            '{{WRAPPER}} .dnetor-gallery-item' => 'padding-left: calc({{SIZE}}px/2);padding-right: calc({{SIZE}}px/2);',
            '{{WRAPPER}} .row'              => 'margin-left: calc(-{{SIZE}}px/2);margin-right: calc(-{{SIZE}}px/2);',
        ],
    ]);

    $element->add_responsive_control('gallery_row_gutter', [
        'label'     => esc_html__('Row Spacing', 'dnetor'),
        'type'      => Controls_Manager::NUMBER,
        'min'       => 0,
        'max'       => 200,
        'step'      => 1,
        'default'   => 10,
        'selectors'  => [
            '{{WRAPPER}} .dnetor-gallery-item' => 'padding-top: calc({{SIZE}}px/2);padding-bottom: calc({{SIZE}}px/2);',
            '{{WRAPPER}} .row'              => 'margin-top: calc(-{{SIZE}}px/2);margin-bottom: calc(-{{SIZE}}px/2);',
        ],
    ]);

    $element->add_control(
        'view',
        [
            'label'   => esc_html__('View', 'dnetor'),
            'type'    => Controls_Manager::HIDDEN,
            'default' => 'traditional',
        ]
    );

    $element->end_controls_section();
}

function register_gallery_grid_content($element)
{
    $element->start_controls_section(
        'section_content',
        [
            'label' => esc_html__('Content', 'dnetor')
        ]
    );

    $element->add_control(
        'gallery',
        [
            'label' => esc_html__('Add Images', 'dnetor'),
            'type' => Controls_Manager::GALLERY,
            'show_label' => false,
            'dynamic' => [
                'active' => true,
            ],
        ]
    );

    $element->add_group_control(
        Group_Control_Image_Size::get_type(),
        [
            'name' => 'thumbnail',
            'separator' => 'none',
        ]
    );

    $element->add_control(
        'gallery_lightbox',
        [
            'label' => esc_html__('Lightbox', 'dnetor'),
            'type' => Controls_Manager::SELECT,
            'default' => 'yes',
            'options' => [
                'yes' => esc_html__('Yes', 'dnetor'),
                'no' => esc_html__('No', 'dnetor'),
            ],
        ]
    );

    $element->add_control(
        'hover_effect',
        [
            'label'   => esc_html__('Hover Effect', 'dnetor'),
            'type'    => Controls_Manager::SELECT,
            'default' => '',
            'options' => dnetor_get_image_effect(),
        ]
    );

    $element->add_responsive_control('gallery_columns', [
        'label'          => esc_html__('Columns', 'dnetor'),
        'type'           => Controls_Manager::NUMBER,
        'min'            => 1,
        'max'            => 12,
        'step'           => 1,
        'default'        => 4,
        'prefix_class'   => 'elementor-grid%s-',
        'separator' => 'before',
    ]);

    $element->add_responsive_control('gallery_column_gutter', [
        'label'     => esc_html__('Column Spacing', 'dnetor'),
        'type'      => Controls_Manager::NUMBER,
        'min'       => 0,
        'max'       => 200,
        'step'      => 1,
        'default'   => 10,
        'selectors' => [
            '{{WRAPPER}}' => '--grid-column-gap: {{VALUE}}px;',
        ],
    ]);

    $element->add_responsive_control('gallery_row_gutter', [
        'label'     => esc_html__('Row Spacing', 'dnetor'),
        'type'      => Controls_Manager::NUMBER,
        'min'       => 0,
        'max'       => 200,
        'step'      => 1,
        'default'   => 10,
        'selectors' => [
            '{{WRAPPER}}' => '--grid-row-gap: {{VALUE}}px;',
        ],
    ]);

    $element->add_control(
        'view',
        [
            'label'   => esc_html__('View', 'dnetor'),
            'type'    => Controls_Manager::HIDDEN,
            'default' => 'traditional',
        ]
    );

    $element->end_controls_section();
}

function register_gallery_image_style($element)
{

    $element->start_controls_section(
        'section_image_style',
        [
            'label' => esc_html__('Image', 'dnetor'),
            'tab' => Controls_Manager::TAB_STYLE,
        ]
    );

    $element->add_group_control(
        Group_Control_Border::get_type(),
        [
            'name' => 'image_border',
            'selector' => '{{WRAPPER}} .image;{{WRAPPER}} .dnetor-gallery-item img;{{WRAPPER}} .dnetor-image',
            'separator' => 'before',
        ]
    );

    $element->add_responsive_control(
        'image_border_radius',
        [
            'label' => esc_html__('Border Radius', 'dnetor'),
            'type' => Controls_Manager::DIMENSIONS,
            'size_units' => ['px', '%', 'em', 'rem'],
            'selectors' => [
                '{{WRAPPER}} .dnetor-gallery-item .image' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                '{{WRAPPER}} .dnetor-gallery-item img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                '{{WRAPPER}} .dnetor-gallery-item .dnetor-image' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
            ],
        ]
    );

    $element->end_controls_section();
}

function register_gallery_caption_style($element)
{
    $element->start_controls_section(
        'section_caption_style',
        [
            'label' => esc_html__('Caption', 'dnetor'),
            'tab' => Controls_Manager::TAB_STYLE,
        ]
    );

    $element->add_control(
        'display_caption',
        [
            'label' => esc_html__('Display', 'dnetor'),
            'type' => Controls_Manager::SELECT,
            'default' => 'hide',
            'options' => [
                'show' => esc_html__('Show', 'dnetor'),
                'hide' => esc_html__('Hide', 'dnetor'),
            ],
        ]
    );

    $element->add_responsive_control(
        'caption_align',
        [
            'label' => esc_html__('Alignment', 'dnetor'),
            'type' => Controls_Manager::CHOOSE,
            'options' => dnetor_get_text_align(),
            'selectors' => [
                '{{WRAPPER}} .dnetor-gallery-caption' => 'text-align: {{VALUE}};',
            ],
            'condition' => [
                'display_caption' => 'show',
            ],
        ]
    );

    $element->add_control(
        'caption_color',
        [
            'label' => esc_html__('Text Color', 'dnetor'),
            'type' => Controls_Manager::COLOR,
            'selectors' => [
                '{{WRAPPER}} .dnetor-gallery-caption' => 'color: {{VALUE}};',
            ],
            'condition' => [
                'display_caption' => 'show',
            ],
        ]
    );

    $element->add_group_control(
        Group_Control_Typography::get_type(),
        [
            'name' => 'caption_typography',
            'selector' => '{{WRAPPER}} .dnetor-gallery-caption',
            'condition' => [
                'display_caption' => 'show',
            ],
        ]
    );

    $element->add_group_control(
        Group_Control_Text_Shadow::get_type(),
        [
            'name' => 'caption_shadow',
            'selector' => '{{WRAPPER}} .dnetor-gallery-caption',
            'condition' => [
                'display_caption' => 'show',
            ],
        ]
    );

    $element->add_responsive_control('caption_spacing', [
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
            '{{WRAPPER}} .dnetor-gallery-caption' => 'margin-top : {{SIZE}}{{UNIT}}',
        ],
        'condition' => [
            'display_caption' => 'show',
        ],
    ]);

    $element->end_controls_section();
}
