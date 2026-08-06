<?php
if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

use Elementor\Controls_Manager;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Repeater;

/**
 * Register Grid Section
 *
 */
function register_grid_section($element,$condition = '')
{
    $element->start_controls_section(
        'section_grid',
        [
            'label'     => esc_html__('Grid Options', 'dnetor'),
            'tab'       => Controls_Manager::TAB_CONTENT,
            'condition' => $condition,
        ]
    );

    $element->add_responsive_control(
        'grid_content_alignment',
        [
            'label' => esc_html__('Alignment', 'dnetor'),
            'type' => Controls_Manager::CHOOSE,
            'options' => dnetor_get_alignment(),
            'selectors' => [
                '{{WRAPPER}} .elementor-grid-item' => 'justify-items: {{VALUE}};display:grid;',
            ],
        ]
    );

    $element->add_responsive_control(
        'grid_content_position',
        [
            'label'     => esc_html__('Vertical', 'dnetor'),
            'type'      => Controls_Manager::CHOOSE,
            'options'   => dnetor_get_vertical(),
            'selectors' => [
                '{{WRAPPER}} .elementor-grid-item' => 'align-items: {{VALUE}}; display:grid;',
            ],
        ]
    );

    $element->add_responsive_control('grid_columns', [
        'label'          => esc_html__('Columns', 'dnetor'),
        'type'           => Controls_Manager::NUMBER,
        'min'            => 1,
        'max'            => 12,
        'step'           => 1,
        'default'        => 3,
        'prefix_class'   => 'elementor-grid%s-',
    ]);

    $element->add_responsive_control('grid_column_gutter', [
        'label'     => esc_html__('Column Spacing', 'dnetor'),
        'type'      => Controls_Manager::NUMBER,
        'min'       => 0,
        'max'       => 200,
        'step'      => 1,
        'default'   => 30,
        'selectors' => [
            '{{WRAPPER}}' => '--grid-column-gap: {{VALUE}}px;',
        ],
    ]);

    $element->add_responsive_control('grid_row_gutter', [
        'label'     => esc_html__('Row Spacing', 'dnetor'),
        'type'      => Controls_Manager::NUMBER,
        'min'       => 0,
        'max'       => 200,
        'step'      => 1,
        'default'   => 30,
        'selectors' => [
            '{{WRAPPER}}' => '--grid-row-gap: {{VALUE}}px;',
        ],
    ]);

    $element->end_controls_section();
}

/**
 * Register Grid Style Spacing Section
 *
 */
function register_grid_spacing_section($element,$condition = '')
{
    $element->start_controls_section(
        'section_grid',
        [
            'label'     => esc_html__('Grid Options', 'dnetor'),
            'tab'       => Controls_Manager::TAB_CONTENT,
            'condition' => $condition,
        ]
    );

    $element->add_responsive_control('grid_columns', [
        'label'          => esc_html__('Columns', 'dnetor'),
        'type'           => Controls_Manager::NUMBER,
        'min'            => 1,
        'max'            => 12,
        'step'           => 1,
        'default'        => 3,
        'prefix_class'   => 'elementor-grid%s-',
    ]);

    $element->add_responsive_control('grid_column_gutter', [
        'label'     => esc_html__('Column Spacing', 'dnetor'),
        'type'      => Controls_Manager::NUMBER,
        'min'       => 0,
        'max'       => 200,
        'step'      => 1,
        'default'   => 30,
        'selectors' => [
            '{{WRAPPER}}' => '--grid-column-gap: {{VALUE}}px;',
        ],
    ]);

    $element->add_responsive_control('grid_row_gutter', [
        'label'     => esc_html__('Row Spacing', 'dnetor'),
        'type'      => Controls_Manager::NUMBER,
        'min'       => 0,
        'max'       => 200,
        'step'      => 1,
        'default'   => 30,
        'selectors' => [
            '{{WRAPPER}}' => '--grid-row-gap: {{VALUE}}px;',
        ],
    ]);

    $element->end_controls_section();
}

/**
 * Register Grid Style Section
 *
 */
function register_grid_style_section($element,$condition = '')
{
    $element->start_controls_section(
        'section_grid_style',
        [
            'label'     => esc_html__('Grid', 'dnetor'),
            'tab'       => Controls_Manager::TAB_STYLE,
            'condition' => $condition,
        ]
    );

    $element->start_controls_tabs('grid_tabs');
    $element->start_controls_tab('grid_tab_normal', [
        'label' => esc_html__('Normal', 'dnetor')
    ]);

    $element->add_group_control(
        Group_Control_Box_Shadow::get_type(),
        [
            'name' => 'grid_box_shadow',
            'selector' => '{{WRAPPER}} .elementor-grid-item',
        ]
    );

    $element->add_control(
        'grid_background',
        [
            'label' => esc_html__('Background Color', 'dnetor'),
            'type' => Controls_Manager::COLOR,
            'selectors' => [
                '{{WRAPPER}} .elementor-grid-item' => 'background-color: {{VALUE}};',
            ]
        ]
    );

    $element->add_group_control(
        Group_Control_Border::get_type(),
        [
            'name'     => 'grid_border',
            'label'    => esc_html__('Border', 'dnetor'),
            'selector' => '{{WRAPPER}} .elementor-grid-item',
        ]
    );

    $element->end_controls_tab();

    $element->start_controls_tab('grid_tab_hover', [
        'label' => esc_html__('Hover', 'dnetor')
    ]);

    $element->add_group_control(
        Group_Control_Box_Shadow::get_type(),
        [
            'name' => 'grid_box_shadow_hover',
            'selector' => '{{WRAPPER}}  .elementor-grid-item:hover',
        ]
    );

    $element->add_control(
        'grid_background_hover',
        [
            'label' => esc_html__('Background Color', 'dnetor'),
            'type' => Controls_Manager::COLOR,
            'selectors' => [
                '{{WRAPPER}} .elementor-grid-item:hover' => 'background-color: {{VALUE}};',
            ]
        ]
    );

    $element->add_group_control(
        Group_Control_Border::get_type(),
        [
            'name'     => 'grid_border_hover',
            'label'    => esc_html__('Border', 'dnetor'),
            'selector' => '{{WRAPPER}} .elementor-grid-item:hover',
        ]
    );

    $element->add_control(
        'grid_hover_transition',
        [
            'label' => esc_html__('Transition Duration', 'dnetor'),
            'type' => Controls_Manager::SLIDER,
            'separator' => 'before',
            'default' => [
                'size' => 0.3,
            ],
            'range' => [
                'px' => [
                    'max' => 3,
                    'step' => 0.1,
                ],
            ],
            'selectors' => [
                '{{WRAPPER}} .elementor-grid-item' => 'transition: background {{SIZE}}s, border {{SIZE}}s, border-radius {{SIZE}}s, box-shadow {{SIZE}}s',
            ],
        ]
    );

    $element->end_controls_tab();

    $element->end_controls_tabs();

    $element->add_responsive_control(
        'grid_border_radius',
        [
            'label'      => esc_html__('Border Radius', 'dnetor'),
            'type'       => Controls_Manager::DIMENSIONS,
            'size_units' => ['px', '%'],
            'selectors'  => [
                '{{WRAPPER}} .elementor-grid-item' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'
            ],
            'separator' => 'before',
        ]
    );

    $element->add_responsive_control('grid_content_padding', [
        'label'      => esc_html__('Padding', 'dnetor'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em', 'rem'],
        'selectors'  => [
            '{{WRAPPER}} .elementor-grid-item' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
    ]);

    $element->end_controls_section();
}
